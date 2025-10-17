<?php

/**
 * DatabaseManager - Gerenciador de Múltiplas Conexões de Banco
 *
 * Gerencia conexões simultâneas entre SQLite (principal) e MySQL (secundário)
 * com sincronização automática de dados.
 */

switch ($config['driver']) {
    case 'sqlite':
        require_once __DIR__ . '/SQLiteAdapter.php';
        $this->connection = new SQLiteAdapter($config['database']);
        break;

    case 'mysql':
        require_once __DIR__ . '/MySQLAdapter.php';
        $this->connection = new MySQLAdapter($config);
        break;

    default:
        throw new Exception("Driver de banco não suportado: {$config['driver']}");
}


class DatabaseManager
{
    private static $instance = null;
    private $primaryConnection = null;  // SQLite
    private $secondaryConnection = null; // MySQL
    private $config = [];
    private $syncEnabled = false;
    private $syncQueue = [];
    private $logger = null;

    private function __construct()
    {
        $this->config = require __DIR__ . '/database_config.php';
        $this->initializeConnections();
        $this->initializeLogger();
        $this->syncEnabled = $this->config['sync']['enabled'] ?? false;
    }

    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new DatabaseManager();
        }
        return self::$instance;
    }

    /**
     * Inicializar conexões de banco de dados
     */
    private function initializeConnections()
    {
        // Conexão principal (SQLite)
        $this->initializePrimaryConnection();

        // Conexão secundária (MySQL)
        if (isset($this->config['secondary']) && $this->config['sync']['enabled']) {
            $this->initializeSecondaryConnection();
        }
    }

    /**
     * Inicializar conexão SQLite
     */
    private function initializePrimaryConnection()
    {
        try {
            $config = $this->config['primary'];

            if (class_exists('SQLite3')) {
                $this->primaryConnection = new SQLite3($config['database']);
                $this->primaryConnection->enableExceptions(true);

                // Configurar SQLite
                foreach ($config['options'] as $option => $value) {
                    $this->primaryConnection->exec("PRAGMA {$option} = {$value};");
                }
            } else {
                // Fallback para PDO
                require_once __DIR__ . '/SQLiteAdapter.php';
                $this->primaryConnection = new SQLiteAdapter($config['database']);

                foreach ($config['options'] as $option => $value) {
                    $this->primaryConnection->exec("PRAGMA {$option} = {$value};");
                }
            }

            $this->log('info', 'Conexão SQLite estabelecida com sucesso');
        } catch (Exception $e) {
            $this->log('error', 'Erro ao conectar SQLite: ' . $e->getMessage());
            throw new Exception('Falha na conexão SQLite: ' . $e->getMessage());
        }
    }

    /**
     * Inicializar conexão MySQL
     */
    private function initializeSecondaryConnection()
    {
        try {
            $config = $this->config['secondary'];
            $dsn = "mysql:host={$config['host']};port={$config['port']};dbname={$config['database']};charset={$config['charset']}";

            $this->secondaryConnection = new PDO(
                $dsn,
                $config['username'],
                $config['password'],
                $config['options']
            );

            $this->log('info', 'Conexão MySQL estabelecida com sucesso');
        } catch (PDOException $e) {
            $this->log('warning', 'Erro ao conectar MySQL (sincronização desabilitada): ' . $e->getMessage());
            $this->syncEnabled = false;
        }
    }

    /**
     * Inicializar sistema de log
     */
    private function initializeLogger()
    {
        if ($this->config['sync']['logging']['enabled']) {
            $logDir = dirname($this->config['sync']['logging']['file']);
            if (!is_dir($logDir)) {
                mkdir($logDir, 0755, true);
            }
        }
    }

    /**
     * Obter conexão principal (SQLite)
     */
    public function getPrimaryConnection()
    {
        return $this->primaryConnection;
    }

    /**
     * Obter conexão secundária (MySQL)
     */
    public function getSecondaryConnection()
    {
        return $this->secondaryConnection;
    }

    /**
     * Executar query no banco principal
     */
    public function query($sql, $params = [])
    {
        return $this->executeQuery($this->primaryConnection, $sql, $params);
    }

    /**
     * Executar query com sincronização automática
     */
    public function syncQuery($table, $operation, $sql, $params = [], $recordData = [])
    {
        // Executar no banco principal primeiro
        $result = $this->executeQuery($this->primaryConnection, $sql, $params);

        // Se sincronização estiver habilitada, adicionar à queue
        if ($this->syncEnabled && $this->shouldSync($table)) {
            $this->addToSyncQueue($table, $operation, $recordData);
        }

        return $result;
    }

    /**
     * Executar query em uma conexão específica
     */
    private function executeQuery($connection, $sql, $params = [])
    {
        try {
            if ($connection instanceof SQLite3) {
                return $this->executeSQLiteQuery($connection, $sql, $params);
            } elseif ($connection instanceof PDO) {
                return $this->executePDOQuery($connection, $sql, $params);
            } elseif ($connection instanceof SQLiteAdapter) {
                return $this->executeSQLiteAdapterQuery($connection, $sql, $params);
            }
        } catch (Exception $e) {
            $this->log('error', "Erro ao executar query: {$e->getMessage()}, SQL: {$sql}");
            throw $e;
        }
    }

    /**
     * Executar query SQLite3
     */
    private function executeSQLiteQuery($connection, $sql, $params = [])
    {
        if (empty($params)) {
            return $connection->query($sql);
        }

        $stmt = $connection->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        return $stmt->execute();
    }

    /**
     * Executar query PDO
     */
    private function executePDOQuery($connection, $sql, $params = [])
    {
        if (empty($params)) {
            return $connection->query($sql);
        }

        $stmt = $connection->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    /**
     * Executar query SQLiteAdapter
     */
    private function executeSQLiteAdapterQuery($connection, $sql, $params = [])
    {
        if (empty($params)) {
            return $connection->query($sql);
        }

        $stmt = $connection->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        return $stmt->execute();
    }

    /**
     * Adicionar operação à queue de sincronização
     */
    private function addToSyncQueue($table, $operation, $recordData)
    {
        $this->syncQueue[] = [
            'table' => $table,
            'operation' => $operation, // insert, update, delete
            'data' => $recordData,
            'timestamp' => time(),
            'attempts' => 0
        ];

        // Processar queue em tempo real se configurado
        if ($this->config['sync']['mode'] === 'realtime') {
            $this->processSyncQueue();
        }
    }

    /**
     * Processar queue de sincronização
     */
    public function processSyncQueue()
    {
        if (!$this->syncEnabled || empty($this->syncQueue) || !$this->secondaryConnection) {
            return;
        }

        $processed = 0;
        $batchSize = $this->config['sync']['batch_size'];

        while ($processed < $batchSize && !empty($this->syncQueue)) {
            $item = array_shift($this->syncQueue);

            try {
                $this->syncRecord($item);
                $processed++;
                $this->log('debug', "Registro sincronizado: {$item['table']} - {$item['operation']}");
            } catch (Exception $e) {
                $item['attempts']++;
                $maxAttempts = $this->config['sync']['retry_attempts'];

                if ($item['attempts'] < $maxAttempts) {
                    // Recolocar na queue para nova tentativa
                    array_unshift($this->syncQueue, $item);
                    $this->log('warning', "Erro na sincronização (tentativa {$item['attempts']}/{$maxAttempts}): {$e->getMessage()}");
                    sleep($this->config['sync']['retry_delay']);
                } else {
                    $this->log('error', "Falha definitiva na sincronização após {$maxAttempts} tentativas: {$e->getMessage()}");
                }
            }
        }
    }

    /**
     * Sincronizar um registro específico
     */
    private function syncRecord($item)
    {
        $table = $item['table'];
        $operation = $item['operation'];
        $data = $item['data'];

        // Verificar se tabela deve ser sincronizada
        if (!$this->shouldSync($table)) {
            return;
        }

        $tableConfig = $this->config['sync']['sync_tables'][$table];
        $fieldsToSync = $tableConfig['fields_to_sync'];

        // Filtrar dados para sincronizar apenas campos configurados
        $syncData = array_intersect_key($data, array_flip($fieldsToSync));

        switch ($operation) {
            case 'insert':
                $this->insertToMySQL($table, $syncData);
                break;
            case 'update':
                $this->updateToMySQL($table, $syncData);
                break;
            case 'delete':
                $this->deleteFromMySQL($table, $data['id']);
                break;
        }
    }

    /**
     * Inserir registro no MySQL
     */
    private function insertToMySQL($table, $data)
    {
        $columns = array_keys($data);
        $placeholders = array_map(function ($col) {
            return ":$col";
        }, $columns);

        $sql = "INSERT INTO {$table} (" . implode(', ', $columns) . ") VALUES (" . implode(', ', $placeholders) . ")";

        $stmt = $this->secondaryConnection->prepare($sql);
        $stmt->execute($data);
    }

    /**
     * Atualizar registro no MySQL
     */
    private function updateToMySQL($table, $data)
    {
        if (!isset($data['id'])) {
            throw new Exception("ID não encontrado para update na tabela {$table}");
        }

        $id = $data['id'];
        unset($data['id']);

        $setPairs = array_map(function ($col) {
            return "{$col} = :{$col}";
        }, array_keys($data));
        $sql = "UPDATE {$table} SET " . implode(', ', $setPairs) . " WHERE id = :id";

        $data['id'] = $id;
        $stmt = $this->secondaryConnection->prepare($sql);
        $stmt->execute($data);
    }

    /**
     * Deletar registro do MySQL
     */
    private function deleteFromMySQL($table, $id)
    {
        $sql = "DELETE FROM {$table} WHERE id = :id";
        $stmt = $this->secondaryConnection->prepare($sql);
        $stmt->execute(['id' => $id]);
    }

    /**
     * Verificar se tabela deve ser sincronizada
     */
    private function shouldSync($table)
    {
        return isset($this->config['sync']['sync_tables'][$table]) &&
            $this->config['sync']['sync_tables'][$table]['enabled'];
    }

    /**
     * Criar estrutura de tabelas no MySQL
     */
    public function createMySQLSchema()
    {
        if (!$this->secondaryConnection) {
            throw new Exception('Conexão MySQL não disponível');
        }

        // SQL para criar tabelas MySQL baseadas na estrutura SQLite
        $schemas = $this->getMySQLSchemas();

        foreach ($schemas as $table => $sql) {
            try {
                $this->secondaryConnection->exec($sql);
                $this->log('info', "Tabela {$table} criada no MySQL");
            } catch (PDOException $e) {
                if ($e->getCode() !== '42S01') { // Table already exists
                    $this->log('error', "Erro ao criar tabela {$table}: {$e->getMessage()}");
                    throw $e;
                }
            }
        }
    }

    /**
     * Obter esquemas MySQL
     */
    private function getMySQLSchemas()
    {
        return [
            'usuarios' => "
                CREATE TABLE IF NOT EXISTS usuarios (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    nome VARCHAR(255) NOT NULL,
                    email VARCHAR(255) UNIQUE NOT NULL,
                    senha VARCHAR(255) NOT NULL,
                    telefone VARCHAR(20),
                    foto VARCHAR(500),
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ",
            'clientes' => "
                CREATE TABLE IF NOT EXISTS clientes (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    nome VARCHAR(255) NOT NULL,
                    email VARCHAR(255),
                    telefone VARCHAR(20),
                    data_nascimento DATE,
                    sexo ENUM('masculino', 'feminino', 'outro'),
                    foto VARCHAR(500),
                    altura DECIMAL(5,2),
                    peso_inicial DECIMAL(5,2),
                    objetivo TEXT,
                    observacoes TEXT,
                    observacoes_medicas TEXT,
                    endereco TEXT,
                    cidade VARCHAR(255),
                    cep VARCHAR(10),
                    profissao VARCHAR(255),
                    estado_civil VARCHAR(50),
                    usuario_id INT NOT NULL,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ",
            'avaliacoes' => "
                CREATE TABLE IF NOT EXISTS avaliacoes (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    cliente_id INT NOT NULL,
                    data_avaliacao DATE NOT NULL,
                    peso DECIMAL(5,2),
                    altura DECIMAL(5,2),
                    imc DECIMAL(5,2),
                    percentual_gordura DECIMAL(5,2),
                    massa_muscular DECIMAL(5,2),
                    taxa_metabolica DECIMAL(8,2),
                    idade_metabolica INT,
                    gordura_visceral DECIMAL(5,2),
                    foto_frontal VARCHAR(500),
                    foto_lateral VARCHAR(500),
                    foto_posterior VARCHAR(500),
                    observacoes TEXT,
                    usuario_id INT NOT NULL,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE CASCADE,
                    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ",
            'agendamentos' => "
                CREATE TABLE IF NOT EXISTS agendamentos (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    cliente_id INT NOT NULL,
                    data_agendamento DATETIME NOT NULL,
                    tipo VARCHAR(100) NOT NULL,
                    status ENUM('agendado', 'confirmado', 'realizado', 'cancelado') DEFAULT 'agendado',
                    observacoes TEXT,
                    data_realizacao DATETIME,
                    usuario_id INT NOT NULL,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE CASCADE,
                    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ",
            'treinos' => "
                CREATE TABLE IF NOT EXISTS treinos (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    cliente_id INT NOT NULL,
                    objetivo VARCHAR(255) NOT NULL,
                    treino TEXT NOT NULL,
                    duracao INT NOT NULL,
                    dias_semana INT NOT NULL,
                    data_inicio DATE NOT NULL,
                    data_fim DATE,
                    observacoes TEXT,
                    avaliacao_id INT,
                    usuario_id INT NOT NULL,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE CASCADE,
                    FOREIGN KEY (avaliacao_id) REFERENCES avaliacoes(id) ON DELETE SET NULL,
                    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ",
            'exercicios' => "
                CREATE TABLE IF NOT EXISTS exercicios (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    nome VARCHAR(255) NOT NULL,
                    categoria VARCHAR(100),
                    nivel ENUM('iniciante', 'intermediario', 'avancado'),
                    equipamento VARCHAR(255),
                    musculos_trabalhados TEXT,
                    descricao TEXT,
                    instrucoes TEXT,
                    url_video VARCHAR(500),
                    usuario_id INT,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ",
            'treino_exercicios' => "
                CREATE TABLE IF NOT EXISTS treino_exercicios (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    treino_id INT NOT NULL,
                    exercicio_id INT NOT NULL,
                    series INT,
                    repeticoes VARCHAR(50),
                    peso DECIMAL(6,2),
                    tempo_descanso INT,
                    observacoes TEXT,
                    ordem INT,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    FOREIGN KEY (treino_id) REFERENCES treinos(id) ON DELETE CASCADE,
                    FOREIGN KEY (exercicio_id) REFERENCES exercicios(id) ON DELETE CASCADE
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            "
        ];
    }

    /**
     * Sincronização completa (migração inicial)
     */
    public function fullSync()
    {
        if (!$this->secondaryConnection) {
            throw new Exception('Conexão MySQL não disponível');
        }

        $this->log('info', 'Iniciando sincronização completa SQLite -> MySQL');

        // Criar esquema no MySQL se necessário
        $this->createMySQLSchema();

        // Sincronizar dados por ordem de prioridade
        $tables = $this->config['sync']['sync_tables'];
        uasort($tables, function ($a, $b) {
            return $a['priority'] <=> $b['priority'];
        });

        foreach ($tables as $tableName => $tableConfig) {
            if ($tableConfig['enabled']) {
                $this->syncTable($tableName, $tableConfig);
            }
        }

        $this->log('info', 'Sincronização completa finalizada');
    }

    /**
     * Sincronizar uma tabela específica
     */
    private function syncTable($tableName, $tableConfig)
    {
        $this->log('info', "Sincronizando tabela: {$tableName}");

        // Buscar dados do SQLite
        $result = $this->primaryConnection->query("SELECT * FROM {$tableName}");

        $syncCount = 0;
        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            // Filtrar campos para sincronizar
            $syncData = array_intersect_key($row, array_flip($tableConfig['fields_to_sync']));

            try {
                // Verificar se registro já existe no MySQL
                $existsStmt = $this->secondaryConnection->prepare("SELECT id FROM {$tableName} WHERE id = :id");
                $existsStmt->execute(['id' => $row['id']]);

                if ($existsStmt->fetch()) {
                    // Atualizar registro existente
                    $this->updateToMySQL($tableName, $syncData);
                } else {
                    // Inserir novo registro (com ID específico)
                    $syncData['id'] = $row['id'];
                    $this->insertToMySQL($tableName, $syncData);
                }

                $syncCount++;
            } catch (Exception $e) {
                $this->log('error', "Erro ao sincronizar registro {$row['id']} da tabela {$tableName}: {$e->getMessage()}");
            }
        }

        $this->log('info', "Tabela {$tableName} sincronizada: {$syncCount} registros");
    }

    /**
     * Sistema de log
     */
    private function log($level, $message)
    {
        if (!$this->config['sync']['logging']['enabled']) {
            return;
        }

        $logLevel = $this->config['sync']['logging']['level'];
        $levels = ['debug' => 0, 'info' => 1, 'warning' => 2, 'error' => 3];

        if ($levels[$level] < $levels[$logLevel]) {
            return;
        }

        $timestamp = date('Y-m-d H:i:s');
        $logEntry = "[{$timestamp}] [{$level}] {$message}" . PHP_EOL;

        file_put_contents($this->config['sync']['logging']['file'], $logEntry, FILE_APPEND | LOCK_EX);
    }

    /**
     * Obter estatísticas de sincronização
     */
    public function getSyncStats()
    {
        return [
            'primary_connection' => $this->primaryConnection ? 'connected' : 'disconnected',
            'secondary_connection' => $this->secondaryConnection ? 'connected' : 'disconnected',
            'sync_enabled' => $this->syncEnabled,
            'sync_queue_size' => count($this->syncQueue),
            'config_mode' => $this->config['sync']['mode'],
            'config_direction' => $this->config['sync']['direction']
        ];
    }

    private function __clone() {}

    public function __wakeup()
    {
        throw new Exception("Cannot unserialize singleton");
    }
}
