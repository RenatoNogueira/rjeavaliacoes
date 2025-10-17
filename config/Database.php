<?php

/**
 * Database.php
 *
 * Classe de conexão com suporte a SQLite e MySQL.
 *
 * - Lê configuração de "database_config.php"
 * - Suporta SQLite nativo, SQLite via PDO e MySQL via PDO
 * - Mantém compatibilidade com o código existente
 */

class Database
{
    private static $instance = null;
    private $connection;
    private $usingPDO = false;

    private function __construct()
    {
        // Carrega configurações
        $config = require __DIR__ . '/database_config.php';
        $primary = $config['primary'];
        $driver = strtolower($primary['driver']);

        switch ($driver) {
            case 'sqlite':
                $this->connectSQLite($primary);
                break;

            case 'mysql':
                $this->connectMySQL($primary);
                break;

            default:
                die("Driver de banco de dados não suportado: {$driver}");
        }
    }

    /**
     * Cria conexão SQLite (nativo ou via PDO)
     */
    private function connectSQLite(array $config)
    {
        $dbPath = $config['database'];

        // Tenta usar extensão nativa SQLite3 primeiro
        if (class_exists('SQLite3')) {
            try {
                $this->connection = new SQLite3($dbPath);
                $this->connection->enableExceptions(true);

                // Configurações de performance e integridade
                $this->connection->exec('PRAGMA journal_mode = WAL;');
                $this->connection->exec('PRAGMA secure_delete = ON;');
                $this->connection->exec('PRAGMA foreign_keys = ON;');
                $this->usingPDO = false;
                return;
            } catch (Exception $e) {
                // Falhou -> tenta via PDO
            }
        }

        // Fallback para PDO (usando adaptador)
        try {
            require_once __DIR__ . '/SQLiteAdapter.php';
            $this->connection = new SQLiteAdapter($dbPath);

            $this->connection->exec('PRAGMA journal_mode = WAL;');
            $this->connection->exec('PRAGMA secure_delete = ON;');
            $this->connection->exec('PRAGMA foreign_keys = ON;');

            $this->usingPDO = true;
        } catch (Exception $e) {
            die('Falha ao conectar ao SQLite (nativo e PDO): ' . $e->getMessage());
        }
    }

    /**
     * Cria conexão MySQL via PDO (usando MySQLAdapter)
     */
    private function connectMySQL(array $config)
    {
        try {
            require_once __DIR__ . '/MySQLAdapter.php';
            $this->connection = new MySQLAdapter($config);
            $this->usingPDO = true;
        } catch (Exception $e) {
            die('Falha ao conectar ao MySQL: ' . $e->getMessage());
        }
    }

    /**
     * Singleton - retorna instância única
     */
    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance->connection;
    }

    /**
     * Alias para compatibilidade
     */
    public static function getConnection()
    {
        return self::getInstance();
    }

    private function __clone() {}

    public function __wakeup()
    {
        throw new Exception("Cannot unserialize singleton");
    }
}
