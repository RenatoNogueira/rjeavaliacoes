<?php

/**
 * MySQLAdapter - Adaptador PDO para MySQL
 *
 * Este adaptador fornece uma interface compatível com SQLiteAdapter,
 * permitindo alternar entre SQLite e MySQL de forma transparente.
 */
class MySQLAdapter
{
    private $pdo;

    public function __construct($config)
    {
        try {
            $dsn = sprintf(
                "mysql:host=%s;port=%d;dbname=%s;charset=%s",
                $config['host'],
                $config['port'] ?? 3306,
                $config['database'],
                $config['charset'] ?? 'utf8mb4'
            );

            $this->pdo = new PDO(
                $dsn,
                $config['username'],
                $config['password'],
                $config['options'] ?? []
            );
        } catch (PDOException $e) {
            throw new Exception('MySQL connection failed: ' . $e->getMessage());
        }
    }

    public function exec($query)
    {
        try {
            return $this->pdo->exec($query);
        } catch (PDOException $e) {
            throw new Exception('MySQL exec failed: ' . $e->getMessage());
        }
    }

    public function query($query)
    {
        try {
            $stmt = $this->pdo->query($query);
            return new MySQLResultAdapter($stmt);
        } catch (PDOException $e) {
            throw new Exception('MySQL query failed: ' . $e->getMessage());
        }
    }

    public function prepare($query)
    {
        try {
            $stmt = $this->pdo->prepare($query);
            return new MySQLStatementAdapter($stmt);
        } catch (PDOException $e) {
            throw new Exception('MySQL prepare failed: ' . $e->getMessage());
        }
    }

    public function lastInsertRowID()
    {
        return $this->pdo->lastInsertId();
    }

    public function changes()
    {
        // MySQL não possui equivalente direto
        return $this->pdo->query('SELECT ROW_COUNT()')->fetchColumn();
    }

    public function close()
    {
        $this->pdo = null;
    }
}

class MySQLResultAdapter
{
    private $stmt;
    private $results;
    private $position = 0;

    public function __construct($stmt)
    {
        $this->stmt = $stmt;
        $this->results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function fetchArray($mode = SQLITE3_BOTH)
    {
        if ($this->position >= count($this->results)) {
            return false;
        }

        $row = $this->results[$this->position];
        $this->position++;

        switch ($mode) {
            case SQLITE3_ASSOC:
                return $row;
            case SQLITE3_NUM:
                return array_values($row);
            case SQLITE3_BOTH:
            default:
                $numeric = array_values($row);
                return array_merge($row, $numeric);
        }
    }

    public function reset()
    {
        $this->position = 0;
        return true;
    }

    public function finalize()
    {
        $this->stmt = null;
        $this->results = null;
        return true;
    }
}

class MySQLStatementAdapter
{
    private $stmt;

    public function __construct($stmt)
    {
        $this->stmt = $stmt;
    }

    public function bindValue($parameter, $value, $type = null)
    {
        try {
            return $this->stmt->bindValue($parameter, $value, $type ?? PDO::PARAM_STR);
        } catch (PDOException $e) {
            throw new Exception('MySQL bindValue failed: ' . $e->getMessage());
        }
    }

    public function execute()
    {
        try {
            $this->stmt->execute();
            return new MySQLResultAdapter($this->stmt);
        } catch (PDOException $e) {
            throw new Exception('MySQL execute failed: ' . $e->getMessage());
        }
    }

    public function reset()
    {
        $this->stmt->closeCursor();
        return true;
    }

    public function close()
    {
        $this->stmt = null;
        return true;
    }
}
