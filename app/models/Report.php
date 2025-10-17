<?php

class Report extends Model
{
    protected $table = 'relatorios';
    
    public function __construct()
    {
        parent::__construct();
        $this->createTableIfNotExists();
    }

    protected function createTableIfNotExists()
    {
        $sql = "CREATE TABLE IF NOT EXISTS {$this->table} (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            nome TEXT NOT NULL,
            tipo TEXT NOT NULL,
            descricao TEXT,
            parametros TEXT,
            formato TEXT DEFAULT 'pdf',
            usuario_id INTEGER NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (usuario_id) REFERENCES usuarios (id) ON DELETE CASCADE
        )";

        $this->db->exec($sql);
        
        // Create execucoes table for report execution history
        $executionsSql = "CREATE TABLE IF NOT EXISTS relatorio_execucoes (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            relatorio_id INTEGER NOT NULL,
            status TEXT NOT NULL DEFAULT 'pendente',
            arquivo_gerado TEXT,
            tempo_execucao INTEGER,
            erro TEXT,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (relatorio_id) REFERENCES relatorios (id) ON DELETE CASCADE
        )";

        $this->db->exec($executionsSql);
    }

    public function create($data)
    {
        $sql = "INSERT INTO {$this->table} (nome, tipo, descricao, parametros, formato, usuario_id) 
                VALUES (?, ?, ?, ?, ?, ?)";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(1, $data['nome'], SQLITE3_TEXT);
        $stmt->bindValue(2, $data['tipo'], SQLITE3_TEXT);
        $stmt->bindValue(3, $data['descricao'] ?? '', SQLITE3_TEXT);
        $stmt->bindValue(4, json_encode($data['parametros'] ?? []), SQLITE3_TEXT);
        $stmt->bindValue(5, $data['formato'] ?? 'pdf', SQLITE3_TEXT);
        $stmt->bindValue(6, $data['usuario_id'], SQLITE3_INTEGER);
        
        if ($stmt->execute()) {
            return $this->db->lastInsertRowID();
        }
        
        return false;
    }

    public function getAllByUser($userId, $limit = 20, $offset = 0)
    {
        $sql = "SELECT * FROM {$this->table} 
                WHERE usuario_id = ? 
                ORDER BY created_at DESC 
                LIMIT ? OFFSET ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(1, $userId, SQLITE3_INTEGER);
        $stmt->bindValue(2, $limit, SQLITE3_INTEGER);
        $stmt->bindValue(3, $offset, SQLITE3_INTEGER);
        
        $result = $stmt->execute();
        $reports = [];
        
        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            $row['parametros'] = json_decode($row['parametros'], true);
            $reports[] = $row;
        }
        
        return $reports;
    }

    public function getByType($type, $userId)
    {
        $sql = "SELECT * FROM {$this->table} 
                WHERE tipo = ? AND usuario_id = ? 
                ORDER BY created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(1, $type, SQLITE3_TEXT);
        $stmt->bindValue(2, $userId, SQLITE3_INTEGER);
        
        $result = $stmt->execute();
        $reports = [];
        
        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            $row['parametros'] = json_decode($row['parametros'], true);
            $reports[] = $row;
        }
        
        return $reports;
    }

    public function update($id, $data)
    {
        $sql = "UPDATE {$this->table} SET 
                nome = ?, descricao = ?, parametros = ?, formato = ?, updated_at = CURRENT_TIMESTAMP 
                WHERE id = ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(1, $data['nome'], SQLITE3_TEXT);
        $stmt->bindValue(2, $data['descricao'] ?? '', SQLITE3_TEXT);
        $stmt->bindValue(3, json_encode($data['parametros'] ?? []), SQLITE3_TEXT);
        $stmt->bindValue(4, $data['formato'] ?? 'pdf', SQLITE3_TEXT);
        $stmt->bindValue(5, $id, SQLITE3_INTEGER);
        
        return $stmt->execute();
    }

    public function delete($id, $userId)
    {
        // Delete execution history first
        $this->db->exec("DELETE FROM relatorio_execucoes WHERE relatorio_id = {$id}");
        
        // Delete report
        $sql = "DELETE FROM {$this->table} WHERE id = ? AND usuario_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(1, $id, SQLITE3_INTEGER);
        $stmt->bindValue(2, $userId, SQLITE3_INTEGER);
        
        return $stmt->execute();
    }

    public function logExecution($reportId, $status = 'pendente', $filePath = null, $executionTime = null, $error = null)
    {
        $sql = "INSERT INTO relatorio_execucoes (relatorio_id, status, arquivo_gerado, tempo_execucao, erro) 
                VALUES (?, ?, ?, ?, ?)";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(1, $reportId, SQLITE3_INTEGER);
        $stmt->bindValue(2, $status, SQLITE3_TEXT);
        $stmt->bindValue(3, $filePath, SQLITE3_TEXT);
        $stmt->bindValue(4, $executionTime, SQLITE3_INTEGER);
        $stmt->bindValue(5, $error, SQLITE3_TEXT);
        
        if ($stmt->execute()) {
            return $this->db->lastInsertRowID();
        }
        
        return false;
    }

    public function updateExecution($executionId, $status, $filePath = null, $executionTime = null, $error = null)
    {
        $sql = "UPDATE relatorio_execucoes SET status = ?, arquivo_gerado = ?, tempo_execucao = ?, erro = ? WHERE id = ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(1, $status, SQLITE3_TEXT);
        $stmt->bindValue(2, $filePath, SQLITE3_TEXT);
        $stmt->bindValue(3, $executionTime, SQLITE3_INTEGER);
        $stmt->bindValue(4, $error, SQLITE3_TEXT);
        $stmt->bindValue(5, $executionId, SQLITE3_INTEGER);
        
        return $stmt->execute();
    }

    public function getExecutionHistory($reportId, $limit = 10)
    {
        $sql = "SELECT * FROM relatorio_execucoes 
                WHERE relatorio_id = ? 
                ORDER BY created_at DESC 
                LIMIT ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(1, $reportId, SQLITE3_INTEGER);
        $stmt->bindValue(2, $limit, SQLITE3_INTEGER);
        
        $result = $stmt->execute();
        $executions = [];
        
        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            $executions[] = $row;
        }
        
        return $executions;
    }

    public function getRecentExecutions($userId, $limit = 10)
    {
        $sql = "SELECT re.*, r.nome as relatorio_nome, r.tipo as relatorio_tipo
                FROM relatorio_execucoes re
                JOIN relatorios r ON re.relatorio_id = r.id
                WHERE r.usuario_id = ?
                ORDER BY re.created_at DESC
                LIMIT ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(1, $userId, SQLITE3_INTEGER);
        $stmt->bindValue(2, $limit, SQLITE3_INTEGER);
        
        $result = $stmt->execute();
        $executions = [];
        
        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            $executions[] = $row;
        }
        
        return $executions;
    }

    public function getStats($userId)
    {
        $stats = [];
        
        // Total reports
        $stats['total_reports'] = $this->db->querySingle(
            "SELECT COUNT(*) FROM {$this->table} WHERE usuario_id = ?", 
            [$userId]
        );
        
        // Reports by type
        $result = $this->db->query(
            "SELECT tipo, COUNT(*) as count FROM {$this->table} WHERE usuario_id = ? GROUP BY tipo", 
            [$userId]
        );
        
        $stats['by_type'] = [];
        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            $stats['by_type'][$row['tipo']] = $row['count'];
        }
        
        // Executions stats
        $stats['total_executions'] = $this->db->querySingle(
            "SELECT COUNT(*) FROM relatorio_execucoes re 
             JOIN relatorios r ON re.relatorio_id = r.id 
             WHERE r.usuario_id = ?", 
            [$userId]
        );
        
        $stats['successful_executions'] = $this->db->querySingle(
            "SELECT COUNT(*) FROM relatorio_execucoes re 
             JOIN relatorios r ON re.relatorio_id = r.id 
             WHERE r.usuario_id = ? AND re.status = 'concluido'", 
            [$userId]
        );
        
        $stats['failed_executions'] = $this->db->querySingle(
            "SELECT COUNT(*) FROM relatorio_execucoes re 
             JOIN relatorios r ON re.relatorio_id = r.id 
             WHERE r.usuario_id = ? AND re.status = 'erro'", 
            [$userId]
        );
        
        return $stats;
    }

    public function getAvailableTypes()
    {
        return [
            'clients' => 'Relatório de Clientes',
            'appointments' => 'Relatório de Agendamentos',
            'evaluations' => 'Relatório de Avaliações',
            'financial' => 'Relatório Financeiro',
            'attendance' => 'Relatório de Frequência',
            'performance' => 'Relatório de Performance',
            'custom' => 'Relatório Personalizado'
        ];
    }

    public function getAvailableFormats()
    {
        return [
            'pdf' => 'PDF',
            'csv' => 'CSV',
            'xlsx' => 'Excel',
            'html' => 'HTML'
        ];
    }

    // Predefined report templates
    public function getTemplate($type)
    {
        $templates = [
            'clients' => [
                'nome' => 'Relatório de Clientes',
                'descricao' => 'Lista de clientes com informações básicas',
                'parametros' => [
                    'start_date' => date('Y-m-01'),
                    'end_date' => date('Y-m-d'),
                    'status' => '',
                    'fields' => ['nome', 'email', 'telefone', 'data_nascimento', 'sexo']
                ]
            ],
            'appointments' => [
                'nome' => 'Relatório de Agendamentos',
                'descricao' => 'Lista de agendamentos com status e detalhes',
                'parametros' => [
                    'start_date' => date('Y-m-01'),
                    'end_date' => date('Y-m-d'),
                    'status' => '',
                    'client_id' => '',
                    'fields' => ['cliente_nome', 'data_agendamento', 'horario', 'tipo', 'status']
                ]
            ],
            'evaluations' => [
                'nome' => 'Relatório de Avaliações',
                'descricao' => 'Lista de avaliações físicas realizadas',
                'parametros' => [
                    'start_date' => date('Y-m-01'),
                    'end_date' => date('Y-m-d'),
                    'type' => '',
                    'client_id' => '',
                    'fields' => ['cliente_nome', 'data_avaliacao', 'peso', 'altura', 'imc', 'tipo_avaliacao']
                ]
            ]
        ];

        return $templates[$type] ?? null;
    }

    public function duplicate($id, $userId, $newName = null)
    {
        $original = $this->getById($id, $userId);
        if (!$original) {
            return false;
        }

        $data = [
            'nome' => $newName ?? ($original['nome'] . ' (Cópia)'),
            'tipo' => $original['tipo'],
            'descricao' => $original['descricao'],
            'parametros' => json_decode($original['parametros'], true),
            'formato' => $original['formato'],
            'usuario_id' => $userId
        ];

        return $this->create($data);
    }

    public function getById($id, $userId = null)
    {
        $sql = "SELECT * FROM {$this->table} WHERE id = ?";
        $params = [$id];
        
        if ($userId !== null) {
            $sql .= " AND usuario_id = ?";
            $params[] = $userId;
        }
        
        $stmt = $this->db->prepare($sql);
        foreach ($params as $index => $value) {
            $stmt->bindValue($index + 1, $value);
        }
        
        $result = $stmt->execute();
        $row = $result->fetchArray(SQLITE3_ASSOC);
        
        if ($row) {
            $row['parametros'] = json_decode($row['parametros'], true);
        }
        
        return $row;
    }

    public function search($query, $userId, $limit = 20, $offset = 0)
    {
        $sql = "SELECT * FROM {$this->table} 
                WHERE usuario_id = ? AND (
                    nome LIKE ? OR 
                    descricao LIKE ? OR 
                    tipo LIKE ?
                )
                ORDER BY created_at DESC 
                LIMIT ? OFFSET ?";
        
        $searchTerm = "%{$query}%";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(1, $userId, SQLITE3_INTEGER);
        $stmt->bindValue(2, $searchTerm, SQLITE3_TEXT);
        $stmt->bindValue(3, $searchTerm, SQLITE3_TEXT);
        $stmt->bindValue(4, $searchTerm, SQLITE3_TEXT);
        $stmt->bindValue(5, $limit, SQLITE3_INTEGER);
        $stmt->bindValue(6, $offset, SQLITE3_INTEGER);
        
        $result = $stmt->execute();
        $reports = [];
        
        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            $row['parametros'] = json_decode($row['parametros'], true);
            $reports[] = $row;
        }
        
        return $reports;
    }

    public function getTotalCount($userId, $query = null)
    {
        if ($query) {
            $sql = "SELECT COUNT(*) FROM {$this->table} 
                    WHERE usuario_id = ? AND (
                        nome LIKE ? OR 
                        descricao LIKE ? OR 
                        tipo LIKE ?
                    )";
            
            $searchTerm = "%{$query}%";
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(1, $userId, SQLITE3_INTEGER);
            $stmt->bindValue(2, $searchTerm, SQLITE3_TEXT);
            $stmt->bindValue(3, $searchTerm, SQLITE3_TEXT);
            $stmt->bindValue(4, $searchTerm, SQLITE3_TEXT);
            $result = $stmt->execute();
            $row = $result->fetchArray(SQLITE3_NUM);
            return $row[0] ?? 0;
        } else {
            $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM {$this->table} WHERE usuario_id = ?");
            $stmt->bindValue(1, $userId, SQLITE3_INTEGER);
            $result = $stmt->execute();
            $row = $result->fetchArray(SQLITE3_ASSOC);
            return $row['total'] ?? 0;
        }
    }
}