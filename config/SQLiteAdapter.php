<?php

/**
 * SQLiteAdapter - Adaptador PDO para SQLite que simula a interface SQLite3
 * 
 * Esta classe fornece uma interface compatível com SQLite3 usando PDO como backend,
 * permitindo que o código funcione quando a extensão SQLite3 não está disponível.
 */
class SQLiteAdapter
{
    private $pdo;
    
    public function __construct($database)
    {
        try {
            $this->pdo = new PDO('sqlite:' . $database);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            throw new Exception('SQLite connection failed: ' . $e->getMessage());
        }
    }
    
    public function exec($query)
    {
        try {
            return $this->pdo->exec($query);
        } catch (PDOException $e) {
            throw new Exception('SQLite exec failed: ' . $e->getMessage());
        }
    }
    
    public function query($query)
    {
        try {
            $stmt = $this->pdo->query($query);
            return new SQLiteResultAdapter($stmt);
        } catch (PDOException $e) {
            throw new Exception('SQLite query failed: ' . $e->getMessage());
        }
    }
    
    public function prepare($query)
    {
        try {
            $stmt = $this->pdo->prepare($query);
            return new SQLiteStatementAdapter($stmt);
        } catch (PDOException $e) {
            throw new Exception('SQLite prepare failed: ' . $e->getMessage());
        }
    }
    
    public function lastInsertRowID()
    {
        return $this->pdo->lastInsertId();
    }
    
    public function changes()
    {
        return $this->pdo->query('SELECT changes()')->fetchColumn();
    }
    
    public function close()
    {
        $this->pdo = null;
    }
    
    public function enableExceptions($enable = true)
    {
        // PDO já está configurado para usar exceções no construtor
        return true;
    }
}

/**
 * Adaptador para PDOStatement que simula SQLite3Result
 */
class SQLiteResultAdapter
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

/**
 * Adaptador para PDOStatement que simula SQLite3Stmt
 */
class SQLiteStatementAdapter
{
    private $stmt;
    
    public function __construct($stmt)
    {
        $this->stmt = $stmt;
    }
    
    public function bindValue($parameter, $value, $type = null)
    {
        try {
            // Mapear tipos SQLite3 para PDO
            $pdoType = PDO::PARAM_STR;
            if ($type === SQLITE3_INTEGER) {
                $pdoType = PDO::PARAM_INT;
            } elseif ($type === SQLITE3_FLOAT) {
                $pdoType = PDO::PARAM_STR; // PDO não tem tipo float específico
            } elseif ($type === SQLITE3_BLOB) {
                $pdoType = PDO::PARAM_LOB;
            } elseif ($type === SQLITE3_NULL) {
                $pdoType = PDO::PARAM_NULL;
            }
            
            return $this->stmt->bindValue($parameter, $value, $pdoType);
        } catch (PDOException $e) {
            throw new Exception('SQLite bindValue failed: ' . $e->getMessage());
        }
    }
    
    public function bindParam($parameter, &$variable, $type = null)
    {
        try {
            $pdoType = PDO::PARAM_STR;
            if ($type === SQLITE3_INTEGER) {
                $pdoType = PDO::PARAM_INT;
            } elseif ($type === SQLITE3_FLOAT) {
                $pdoType = PDO::PARAM_STR;
            } elseif ($type === SQLITE3_BLOB) {
                $pdoType = PDO::PARAM_LOB;
            } elseif ($type === SQLITE3_NULL) {
                $pdoType = PDO::PARAM_NULL;
            }
            
            return $this->stmt->bindParam($parameter, $variable, $pdoType);
        } catch (PDOException $e) {
            throw new Exception('SQLite bindParam failed: ' . $e->getMessage());
        }
    }
    
    public function execute()
    {
        try {
            $this->stmt->execute();
            return new SQLiteResultAdapter($this->stmt);
        } catch (PDOException $e) {
            throw new Exception('SQLite execute failed: ' . $e->getMessage());
        }
    }
    
    public function reset()
    {
        $this->stmt->closeCursor();
        return true;
    }
    
    public function clear()
    {
        return true;
    }
    
    public function close()
    {
        $this->stmt = null;
        return true;
    }
}

// Definir constantes SQLite3 se não existirem
if (!defined('SQLITE3_INTEGER')) {
    define('SQLITE3_INTEGER', 1);
}
if (!defined('SQLITE3_FLOAT')) {
    define('SQLITE3_FLOAT', 2);
}
if (!defined('SQLITE3_TEXT')) {
    define('SQLITE3_TEXT', 3);
}
if (!defined('SQLITE3_BLOB')) {
    define('SQLITE3_BLOB', 4);
}
if (!defined('SQLITE3_NULL')) {
    define('SQLITE3_NULL', 5);
}
if (!defined('SQLITE3_ASSOC')) {
    define('SQLITE3_ASSOC', 1);
}
if (!defined('SQLITE3_NUM')) {
    define('SQLITE3_NUM', 2);
}
if (!defined('SQLITE3_BOTH')) {
    define('SQLITE3_BOTH', 3);
}