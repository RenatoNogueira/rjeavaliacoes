<?php

class Exercise extends Model
{
    protected static $table = 'exercicios';

    /**
     * Buscar exercícios por categoria
     */
    public static function findByCategory($categoria)
    {
        if (!static::$db) {
            static::$db = Database::getInstance();
        }
        
        $query = "SELECT * FROM " . static::$table . " WHERE categoria = :categoria ORDER BY nome";
        return self::executeQuery($query, [':categoria' => $categoria]);
    }

    /**
     * Buscar exercícios por nível de dificuldade
     */
    public static function findByLevel($nivel)
    {
        $query = "SELECT * FROM " . static::$table . " WHERE nivel = :nivel ORDER BY nome";
        return self::executeQuery($query, [':nivel' => $nivel]);
    }

    /**
     * Buscar exercícios por equipamento
     */
    public static function findByEquipment($equipamento)
    {
        $query = "SELECT * FROM " . static::$table . " WHERE equipamento = :equipamento ORDER BY nome";
        return self::executeQuery($query, [':equipamento' => $equipamento]);
    }

    /**
     * Buscar exercícios por músculo primário (SQLite)
     */
    public static function findByPrimaryMuscle($musculo)
    {
        $query = "SELECT * FROM " . static::$table . " WHERE musculos_primarios LIKE :musculo ORDER BY nome";
        return self::executeQuery($query, [':musculo' => '%"' . $musculo . '"%']);
    }

    /**
     * Buscar exercícios por nome (busca parcial)
     */
    public static function searchByName($nome)
    {
        $query = "SELECT * FROM " . static::$table . " WHERE nome LIKE :nome ORDER BY nome";
        return self::executeQuery($query, [':nome' => '%' . $nome . '%']);
    }

    /**
     * Obter todas as categorias únicas
     */
    public static function getCategories()
    {
        if (!static::$db) {
            static::$db = Database::getInstance();
        }
        
        $query = "SELECT DISTINCT categoria FROM " . static::$table . " WHERE categoria IS NOT NULL ORDER BY categoria";
        return self::executeQuery($query);
    }

    /**
     * Obter todos os níveis únicos
     */
    public static function getLevels()
    {
        $query = "SELECT DISTINCT nivel FROM " . static::$table . " WHERE nivel IS NOT NULL ORDER BY nivel";
        return self::executeQuery($query);
    }

    /**
     * Obter todos os equipamentos únicos
     */
    public static function getEquipments()
    {
        $query = "SELECT DISTINCT equipamento FROM " . static::$table . " WHERE equipamento IS NOT NULL ORDER BY equipamento";
        return self::executeQuery($query);
    }

    /**
     * Obter exercícios aleatórios (SQLite usa RANDOM())
     */
    public static function getRandomExercises($limit = 10)
    {
        if (!static::$db) {
            static::$db = Database::getInstance();
        }
        
        $query = "SELECT * FROM " . static::$table . " ORDER BY RANDOM() LIMIT :limit";
        return self::executeQuery($query, [':limit' => $limit]);
    }

    /**
     * Converter JSON strings para arrays
     */
    public function getMusculos_primarios()
    {
        return json_decode($this->musculos_primarios ?? '[]', true);
    }

    public function getMusculos_secundarios()
    {
        return json_decode($this->musculos_secundarios ?? '[]', true);
    }

    public function getInstrucoes()
    {
        return json_decode($this->instrucoes ?? '[]', true);
    }

    public function getImagens()
    {
        return json_decode($this->imagens ?? '[]', true);
    }

    /**
     * Busca avançada com múltiplos filtros
     */
    public static function advancedSearch($filters = [])
    {
        if (!static::$db) {
            static::$db = Database::getInstance();
        }
        
        $conditions = [];
        $params = [];

        if (!empty($filters['categoria'])) {
            $conditions[] = "categoria = :categoria";
            $params[':categoria'] = $filters['categoria'];
        }

        if (!empty($filters['nivel'])) {
            $conditions[] = "nivel = :nivel";
            $params[':nivel'] = $filters['nivel'];
        }

        if (!empty($filters['equipamento'])) {
            $conditions[] = "equipamento = :equipamento";
            $params[':equipamento'] = $filters['equipamento'];
        }

        if (!empty($filters['musculo'])) {
            $conditions[] = "(musculos_primarios LIKE :musculo1 OR musculos_secundarios LIKE :musculo2)";
            $params[':musculo1'] = '%"' . $filters['musculo'] . '"%';
            $params[':musculo2'] = '%"' . $filters['musculo'] . '"%';
        }

        if (!empty($filters['nome'])) {
            $conditions[] = "nome LIKE :nome";
            $params[':nome'] = '%' . $filters['nome'] . '%';
        }

        $whereClause = !empty($conditions) ? 'WHERE ' . implode(' AND ', $conditions) : '';
        $query = "SELECT * FROM " . static::$table . " $whereClause ORDER BY nome";

        return self::executeQuery($query, $params);
    }

    /**
     * Obter estatísticas dos exercícios
     */
    public static function getStats()
    {
        if (!static::$db) {
            static::$db = Database::getInstance();
        }
        
        $query = "
            SELECT 
                COUNT(*) as total_exercicios,
                COUNT(DISTINCT categoria) as total_categorias,
                COUNT(DISTINCT nivel) as total_niveis,
                COUNT(DISTINCT equipamento) as total_equipamentos
            FROM " . static::$table;
        
        $result = static::$db->query($query);
        $data = $result->fetchArray(SQLITE3_ASSOC);
        
        return $data ? (object) $data : null;
    }
}