<?php

abstract class Model
{
    protected static $db;
    protected static $table;
    protected $attributes = [];
    protected $fillable = [];
    protected $hidden = [];

    public function __construct($attributes = [])
    {
        $this->attributes = $attributes;
        if (!static::$db) {
            static::$db = Database::getInstance();
            static::$db->exec('PRAGMA foreign_keys = ON');
        }
    }

    public static function setDatabase($database)
    {
        static::$db = $database;
    }

    protected static function initDb()
    {
        if (!static::$db) {
            static::$db = Database::getInstance();
            static::$db->exec('PRAGMA foreign_keys = ON');
        }
    }

    public function __get($key)
    {
        return isset($this->attributes[$key]) ? $this->attributes[$key] : null;
    }

    public function __set($key, $value)
    {
        if (in_array($key, $this->fillable) || empty($this->fillable)) {
            $this->attributes[$key] = $value;
        }
    }

    public function toArray()
    {
        $data = $this->attributes;
        foreach ($this->hidden as $key) {
            unset($data[$key]);
        }
        return $data;
    }

    public static function all()
    {
        static::initDb();
        $query = "SELECT * FROM " . static::$table;
        return static::executeQuery($query);
    }

    public static function find($id)
    {
        static::initDb();
        $query = "SELECT * FROM " . static::$table . " WHERE id = :id";
        $stmt = static::$db->prepare($query);
        $stmt->bindValue(':id', $id, SQLITE3_INTEGER);
        $result = $stmt->execute();
        $data = $result->fetchArray(SQLITE3_ASSOC);
        
        return $data ? new static($data) : null;
    }

    public static function where($column, $value, $operator = '=')
    {
        static::initDb();
        $query = "SELECT * FROM " . static::$table . " WHERE {$column} {$operator} :value";
        $stmt = static::$db->prepare($query);
        $stmt->bindValue(':value', $value);
        return static::executeQuery($query, [':value' => $value]);
    }

    public static function whereUserId($userId, $additionalWhere = [])
    {
        static::initDb();
        $query = "SELECT * FROM " . static::$table . " WHERE usuario_id = :usuario_id";
        $params = [':usuario_id' => $userId];

        foreach ($additionalWhere as $column => $value) {
            $query .= " AND {$column} = :param_{$column}";
            $params[":param_{$column}"] = $value;
        }

        return static::executeQuery($query, $params);
    }

    public function save()
    {
        if (isset($this->attributes['id']) && $this->attributes['id']) {
            return $this->update();
        } else {
            return $this->insert();
        }
    }

    protected function insert()
    {
        $fillableData = [];
        foreach ($this->fillable as $field) {
            if (isset($this->attributes[$field])) {
                $fillableData[$field] = $this->attributes[$field];
            }
        }

        $columns = array_keys($fillableData);
        $placeholders = array_map(function($col) { return ':' . $col; }, $columns);

        $query = "INSERT INTO " . static::$table . " (" . implode(', ', $columns) . ") VALUES (" . implode(', ', $placeholders) . ")";
        
        $stmt = static::$db->prepare($query);
        foreach ($fillableData as $key => $value) {
            $stmt->bindValue(':' . $key, $value);
        }

        if ($stmt->execute()) {
            $this->attributes['id'] = static::$db->lastInsertRowID();
            return true;
        }
        return false;
    }

    protected function update()
    {
        $fillableData = [];
        foreach ($this->fillable as $field) {
            if (isset($this->attributes[$field]) && $field !== 'id') {
                $fillableData[$field] = $this->attributes[$field];
            }
        }

        $setPairs = array_map(function($col) { return $col . ' = :' . $col; }, array_keys($fillableData));
        $query = "UPDATE " . static::$table . " SET " . implode(', ', $setPairs) . " WHERE id = :id";

        $stmt = static::$db->prepare($query);
        $stmt->bindValue(':id', $this->attributes['id'], SQLITE3_INTEGER);
        foreach ($fillableData as $key => $value) {
            $stmt->bindValue(':' . $key, $value);
        }

        return $stmt->execute();
    }

    public function delete()
    {
        if (!isset($this->attributes['id'])) {
            return false;
        }

        $query = "DELETE FROM " . static::$table . " WHERE id = :id";
        $stmt = static::$db->prepare($query);
        $stmt->bindValue(':id', $this->attributes['id'], SQLITE3_INTEGER);
        
        return $stmt->execute();
    }

    public static function destroy($id)
    {
        static::initDb();
        $query = "DELETE FROM " . static::$table . " WHERE id = :id";
        $stmt = static::$db->prepare($query);
        $stmt->bindValue(':id', $id, SQLITE3_INTEGER);
        
        return $stmt->execute();
    }

    protected static function executeQuery($query, $params = [])
    {
        static::initDb();
        $stmt = static::$db->prepare($query);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }

        $result = $stmt->execute();
        $data = [];
        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            $data[] = new static($row);
        }

        return $data;
    }

    public static function paginate($page = 1, $perPage = 10, $userId = null)
    {
        static::initDb();
        $offset = ($page - 1) * $perPage;
        
        $whereClause = $userId ? "WHERE usuario_id = :usuario_id" : "";
        $query = "SELECT * FROM " . static::$table . " {$whereClause} LIMIT :limit OFFSET :offset";
        
        $stmt = static::$db->prepare($query);
        if ($userId) {
            $stmt->bindValue(':usuario_id', $userId, SQLITE3_INTEGER);
        }
        $stmt->bindValue(':limit', $perPage, SQLITE3_INTEGER);
        $stmt->bindValue(':offset', $offset, SQLITE3_INTEGER);

        $result = $stmt->execute();
        $data = [];
        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            $data[] = new static($row);
        }

        // Get total count
        $countQuery = "SELECT COUNT(*) as total FROM " . static::$table . " {$whereClause}";
        $countStmt = static::$db->prepare($countQuery);
        if ($userId) {
            $countStmt->bindValue(':usuario_id', $userId, SQLITE3_INTEGER);
        }
        $countResult = $countStmt->execute();
        $total = $countResult->fetchArray(SQLITE3_ASSOC)['total'];

        return [
            'data' => $data,
            'total' => $total,
            'current_page' => $page,
            'per_page' => $perPage,
            'total_pages' => ceil($total / $perPage)
        ];
    }
}