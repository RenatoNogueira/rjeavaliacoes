<?php

class WorkoutExercise extends Model
{
    protected static $table = 'treino_exercicios';

    /**
     * Buscar exercícios de um treino específico
     */
    public static function findByWorkout($workoutId)
    {
        $query = "
            SELECT te.*, e.nome, e.categoria, e.nivel, e.equipamento, 
                   e.musculos_primarios, e.musculos_secundarios, 
                   e.instrucoes, e.imagens
            FROM " . static::$table . " te
            INNER JOIN exercicios e ON te.exercicio_id = e.id
            WHERE te.treino_id = :workout_id
            ORDER BY te.ordem ASC
        ";
        return self::executeQuery($query, [':workout_id' => $workoutId]);
    }

    /**
     * Adicionar exercício ao treino
     */
    public static function addToWorkout($workoutId, $exerciseId, $data = [])
    {
        // Obter a próxima ordem
        $nextOrder = self::getNextOrder($workoutId);
        
        $query = "
            INSERT INTO " . static::$table . " 
            (treino_id, exercicio_id, ordem, series, repeticoes, peso, descanso, observacoes)
            VALUES (:treino_id, :exercicio_id, :ordem, :series, :repeticoes, :peso, :descanso, :observacoes)
        ";
        
        $params = [
            ':treino_id' => $workoutId,
            ':exercicio_id' => $exerciseId,
            ':ordem' => $data['ordem'] ?? $nextOrder,
            ':series' => $data['series'] ?? null,
            ':repeticoes' => $data['repeticoes'] ?? null,
            ':peso' => $data['peso'] ?? null,
            ':descanso' => $data['descanso'] ?? null,
            ':observacoes' => $data['observacoes'] ?? null
        ];
        
        return self::executeQuery($query, $params);
    }

    /**
     * Atualizar exercício do treino
     */
    public static function updateWorkoutExercise($id, $data)
    {
        $fields = [];
        $params = [];
        
        if (isset($data['series'])) {
            $fields[] = "series = :series";
            $params[':series'] = $data['series'];
        }
        if (isset($data['repeticoes'])) {
            $fields[] = "repeticoes = :repeticoes";
            $params[':repeticoes'] = $data['repeticoes'];
        }
        if (isset($data['peso'])) {
            $fields[] = "peso = :peso";
            $params[':peso'] = $data['peso'];
        }
        if (isset($data['descanso'])) {
            $fields[] = "descanso = :descanso";
            $params[':descanso'] = $data['descanso'];
        }
        if (isset($data['observacoes'])) {
            $fields[] = "observacoes = :observacoes";
            $params[':observacoes'] = $data['observacoes'];
        }
        if (isset($data['ordem'])) {
            $fields[] = "ordem = :ordem";
            $params[':ordem'] = $data['ordem'];
        }
        
        if (empty($fields)) {
            return false;
        }
        
        $fields[] = "updated_at = CURRENT_TIMESTAMP";
        $params[':id'] = $id;
        
        $query = "UPDATE " . static::$table . " SET " . implode(', ', $fields) . " WHERE id = :id";
        return self::executeQuery($query, $params);
    }

    /**
     * Remover exercício do treino
     */
    public static function removeFromWorkout($workoutId, $exerciseId)
    {
        $query = "DELETE FROM " . static::$table . " WHERE treino_id = :treino_id AND exercicio_id = :exercicio_id";
        return self::executeQuery($query, [':treino_id' => $workoutId, ':exercicio_id' => $exerciseId]);
    }

    /**
     * Reordenar exercícios do treino
     */
    public static function reorderExercises($workoutId, $exerciseOrders)
    {
        $db = Database::getInstance()->getConnection();
        
        try {
            $db->beginTransaction();
            
            foreach ($exerciseOrders as $exerciseId => $order) {
                $query = "UPDATE " . static::$table . " SET ordem = ? WHERE treino_id = ? AND exercicio_id = ?";
                $stmt = $db->prepare($query);
                $stmt->execute([$order, $workoutId, $exerciseId]);
            }
            
            $db->commit();
            return true;
        } catch (Exception $e) {
            $db->rollback();
            return false;
        }
    }

    /**
     * Obter próxima ordem disponível para o treino
     */
    private static function getNextOrder($workoutId)
    {
        if (!static::$db) {
            static::$db = Database::getInstance();
        }
        
        $query = "SELECT COALESCE(MAX(ordem), 0) + 1 as next_order FROM " . static::$table . " WHERE treino_id = :treino_id";
        $stmt = static::$db->prepare($query);
        $stmt->bindValue(':treino_id', $workoutId, SQLITE3_INTEGER);
        $result = $stmt->execute();
        $row = $result->fetchArray(SQLITE3_ASSOC);
        
        return $row ? $row['next_order'] : 1;
    }

    /**
     * Duplicar exercícios de um treino para outro
     */
    public static function copyFromWorkout($sourceWorkoutId, $targetWorkoutId)
    {
        $query = "
            INSERT INTO " . static::$table . " 
            (treino_id, exercicio_id, ordem, series, repeticoes, peso, descanso, observacoes)
            SELECT :target, exercicio_id, ordem, series, repeticoes, peso, descanso, observacoes
            FROM " . static::$table . "
            WHERE treino_id = :source
            ORDER BY ordem
        ";
        
        return self::executeQuery($query, [':target' => $targetWorkoutId, ':source' => $sourceWorkoutId]);
    }

    /**
     * Obter estatísticas dos exercícios do treino
     */
    public static function getWorkoutStats($workoutId)
    {
        $query = "
            SELECT 
                COUNT(*) as total_exercicios,
                COUNT(DISTINCT e.categoria) as categorias_utilizadas,
                GROUP_CONCAT(DISTINCT e.categoria ORDER BY e.categoria) as categorias,
                COUNT(DISTINCT e.equipamento) as equipamentos_utilizados
            FROM " . static::$table . " te
            INNER JOIN exercicios e ON te.exercicio_id = e.id
            WHERE te.treino_id = :treino_id
        ";
        
        $result = self::executeQuery($query, [':treino_id' => $workoutId]);
        return $result[0] ?? null;
    }

    /**
     * Buscar exercícios por categoria no treino
     */
    public static function findByCategory($workoutId, $category)
    {
        $query = "
            SELECT te.*, e.nome, e.categoria, e.nivel, e.equipamento
            FROM " . static::$table . " te
            INNER JOIN exercicios e ON te.exercicio_id = e.id
            WHERE te.treino_id = :treino_id AND e.categoria = :categoria
            ORDER BY te.ordem ASC
        ";
        return self::executeQuery($query, [':treino_id' => $workoutId, ':categoria' => $category]);
    }

    /**
     * Gerar treino automático baseado em critérios
     */
    public static function generateAutoWorkout($workoutId, $criteria = [])
    {
        $categoria = $criteria['categoria'] ?? 'forca';
        $nivel = $criteria['nivel'] ?? 'iniciante';
        $numExercicios = $criteria['num_exercicios'] ?? 8;
        
        // Buscar exercícios aleatórios baseados nos critérios (SQLite)
        $query = "
            SELECT id FROM exercicios 
            WHERE categoria = :categoria AND nivel = :nivel
            ORDER BY RANDOM() 
            LIMIT :limit
        ";
        
        $exercises = self::executeQuery($query, [':categoria' => $categoria, ':nivel' => $nivel, ':limit' => $numExercicios]);
        
        if (empty($exercises)) {
            return false;
        }
        
        $ordem = 1;
        foreach ($exercises as $exercise) {
            self::addToWorkout($workoutId, $exercise->id, [
                'ordem' => $ordem,
                'series' => $nivel === 'iniciante' ? 3 : 4,
                'repeticoes' => $categoria === 'forca' ? '8-12' : '12-15',
                'descanso' => $categoria === 'forca' ? '90s' : '60s'
            ]);
            $ordem++;
        }
        
        return true;
    }
}