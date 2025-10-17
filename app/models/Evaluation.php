<?php

class Evaluation extends Model
{
    protected static $table = 'avaliacoes';
    
    protected $fillable = [
        'cliente_id', 'data_avaliacao', 'peso', 'altura', 'imc', 'percentual_gordura',
        'massa_magra', 'massa_gorda', 'circunferencia_abdominal', 'circunferencia_quadril', 'rcq',
        'pressao_arterial', 'frequencia_cardiaca', 'flexibilidade', 'resistencia', 'forca',
        'foto_frontal', 'foto_lateral', 'foto_posterior', 'observacoes', 'anamnese_completa',
        'parq', 'aha', 'perimetro_braco', 'perimetro_antebraco', 'perimetro_coxa',
        'perimetro_panturrilha', 'massa_muscular', 'treino_sugerido', 'usuario_id'
    ];

    public function client()
    {
        return Client::find($this->cliente_id);
    }

    public function user()
    {
        return User::find($this->usuario_id);
    }

    public function calculateIMC()
    {
        if ($this->peso && $this->altura) {
            $alturaMetros = $this->altura / 100;
            return $this->peso / ($alturaMetros * $alturaMetros);
        }
        return null;
    }

    public function classifyIMC()
    {
        $imc = $this->imc ?: $this->calculateIMC();
        if (!$imc) return 'N/A';

        if ($imc < 18.5) return 'Abaixo do peso';
        if ($imc < 25) return 'Peso normal';
        if ($imc < 30) return 'Sobrepeso';
        if ($imc < 35) return 'Obesidade Grau I';
        if ($imc < 40) return 'Obesidade Grau II';
        return 'Obesidade Grau III';
    }

    public function calculateRCQ()
    {
        if ($this->circunferencia_abdominal && $this->circunferencia_quadril) {
            return $this->circunferencia_abdominal / $this->circunferencia_quadril;
        }
        return null;
    }

    public function classifyRCQ($sexo = null)
    {
        $rcq = $this->rcq ?: $this->calculateRCQ();
        if (!$rcq || !$sexo) return 'N/A';

        if ($sexo === 'masculino') {
            return $rcq >= 0.95 ? 'Risco aumentado' : 'Risco normal';
        } else {
            return $rcq >= 0.80 ? 'Risco aumentado' : 'Risco normal';
        }
    }

    public function getHealthAlerts($clientSex = null)
    {
        $alerts = [];
        $imcClass = $this->classifyIMC();
        $rcqClass = $this->classifyRCQ($clientSex);

        // IMC Alerts
        switch ($imcClass) {
            case 'Obesidade Grau III':
                $alerts[] = [
                    'type' => 'danger',
                    'message' => 'Obesidade Grau III: Risco extremamente elevado de complicações de saúde. Consulte um médico urgentemente.'
                ];
                break;
            case 'Obesidade Grau II':
                $alerts[] = [
                    'type' => 'danger',
                    'message' => 'Obesidade Grau II: Risco muito elevado. Recomenda-se intervenção médica e acompanhamento nutricional.'
                ];
                break;
            case 'Obesidade Grau I':
                $alerts[] = [
                    'type' => 'warning',
                    'message' => 'Obesidade Grau I: Risco elevado. Sugere-se plano de perda de peso com profissional.'
                ];
                break;
            case 'Sobrepeso':
                $alerts[] = [
                    'type' => 'warning',
                    'message' => 'Sobrepeso: Risco aumentado. Atenção à dieta e pratique exercícios regularmente.'
                ];
                break;
            case 'Abaixo do peso':
                $alerts[] = [
                    'type' => 'warning',
                    'message' => 'Abaixo do peso: Pode indicar desnutrição ou outros problemas. Consulte um especialista.'
                ];
                break;
        }

        // RCQ Alerts
        if ($rcqClass === 'Risco aumentado') {
            $alerts[] = [
                'type' => 'danger',
                'message' => 'Risco cardiovascular aumentado (RCQ elevado). Importante avaliar com profissional de saúde.'
            ];
        }

        return $alerts;
    }

    public function getFrontalPhoto()
    {
        return $this->foto_frontal ? imageUrl($this->foto_frontal) : null;
    }

    public function getLateralPhoto()
    {
        return $this->foto_lateral ? imageUrl($this->foto_lateral) : null;
    }

    public function getPosteriorPhoto()
    {
        return $this->foto_posterior ? imageUrl($this->foto_posterior) : null;
    }

    public static function getClientHistory($clientId, $limit = null)
    {
        $query = "SELECT * FROM " . static::$table . " WHERE cliente_id = :cliente_id ORDER BY data_avaliacao DESC";
        if ($limit) {
            $query .= " LIMIT :limit";
        }

        $stmt = static::$db->prepare($query);
        $stmt->bindValue(':cliente_id', $clientId, SQLITE3_INTEGER);
        if ($limit) {
            $stmt->bindValue(':limit', $limit, SQLITE3_INTEGER);
        }

        $result = $stmt->execute();
        $data = [];
        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            $data[] = new static($row);
        }

        return $data;
    }

    public static function getEvolutionData($clientId, $field = 'peso')
    {
        $evaluations = static::getClientHistory($clientId);
        $labels = [];
        $data = [];

        foreach (array_reverse($evaluations) as $evaluation) {
            $labels[] = date('d/m/Y', strtotime($evaluation->data_avaliacao));
            $data[] = (float) $evaluation->$field;
        }

        return [
            'labels' => $labels,
            'data' => $data
        ];
    }

    public static function getWithFilters($filters = [], $limit = 20, $offset = 0)
    {
        $userId = $filters['usuario_id'] ?? $_SESSION['user_id'] ?? null;
        
        $where = ['e.usuario_id = :usuario_id'];
        $params = [':usuario_id' => $userId];
        
        // Se não tem usuário ID, retorna vazio
        if (!$userId) {
            return [];
        }
        
        if (!empty($filters['cliente_id'])) {
            $where[] = 'e.cliente_id = :cliente_id';
            $params[':cliente_id'] = $filters['cliente_id'];
        }
        
        if (!empty($filters['data_inicio'])) {
            $where[] = 'DATE(e.data_avaliacao) >= :data_inicio';
            $params[':data_inicio'] = $filters['data_inicio'];
        }
        
        if (!empty($filters['data_fim'])) {
            $where[] = 'DATE(e.data_avaliacao) <= :data_fim';
            $params[':data_fim'] = $filters['data_fim'];
        }
        
        if (!empty($filters['search'])) {
            $where[] = 'c.nome LIKE :search';
            $params[':search'] = '%' . $filters['search'] . '%';
        }
        
        $query = "SELECT e.*, c.nome as cliente_nome, c.sexo as cliente_sexo, c.foto as cliente_foto 
                  FROM " . static::$table . " e 
                  LEFT JOIN clientes c ON e.cliente_id = c.id 
                  WHERE " . implode(' AND ', $where) . "
                  ORDER BY e.data_avaliacao DESC 
                  LIMIT :limit OFFSET :offset";
        
        $params[':limit'] = $limit;
        $params[':offset'] = $offset;
        
        $stmt = static::$db->prepare($query);
        foreach ($params as $key => $value) {
            if ($key === ':limit' || $key === ':offset' || $key === ':usuario_id' || $key === ':cliente_id') {
                $stmt->bindValue($key, $value, SQLITE3_INTEGER);
            } else {
                $stmt->bindValue($key, $value, SQLITE3_TEXT);
            }
        }
        
        $result = $stmt->execute();
        $data = [];
        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            $evaluation = new static($row);
            $evaluation->cliente_nome = $row['cliente_nome'];
            $evaluation->cliente_sexo = $row['cliente_sexo'];
            $evaluation->cliente_foto = $row['cliente_foto'];
            $data[] = $evaluation;
        }
        
        return $data;
    }

    public static function getTotalCount($filters = [])
    {
        $userId = $filters['usuario_id'] ?? $_SESSION['user_id'] ?? null;
        
        if (!$userId) {
            return 0;
        }
        
        $where = ['e.usuario_id = :usuario_id'];
        $params = [':usuario_id' => $userId];
        
        if (!empty($filters['cliente_id'])) {
            $where[] = 'e.cliente_id = :cliente_id';
            $params[':cliente_id'] = $filters['cliente_id'];
        }
        
        if (!empty($filters['data_inicio'])) {
            $where[] = 'DATE(e.data_avaliacao) >= :data_inicio';
            $params[':data_inicio'] = $filters['data_inicio'];
        }
        
        if (!empty($filters['data_fim'])) {
            $where[] = 'DATE(e.data_avaliacao) <= :data_fim';
            $params[':data_fim'] = $filters['data_fim'];
        }
        
        if (!empty($filters['search'])) {
            $where[] = '(SELECT nome FROM clientes WHERE id = e.cliente_id) LIKE :search';
            $params[':search'] = '%' . $filters['search'] . '%';
        }
        
        $query = "SELECT COUNT(*) as total FROM " . static::$table . " e WHERE " . implode(' AND ', $where);
        
        error_log("Evaluation::getTotalCount - Query: " . $query);
        
        $stmt = static::$db->prepare($query);
        foreach ($params as $key => $value) {
            if ($key === ':usuario_id' || $key === ':cliente_id') {
                $stmt->bindValue($key, $value, SQLITE3_INTEGER);
            } else {
                $stmt->bindValue($key, $value, SQLITE3_TEXT);
            }
        }
        
        $result = $stmt->execute();
        $row = $result->fetchArray(SQLITE3_ASSOC);
        $total = $row['total'] ?? 0;
        
        error_log("Evaluation::getTotalCount - Total found: " . $total);
        
        return $total;
    }

    public static function getPreviousEvaluation($clientId, $currentDate)
    {
        $query = "SELECT * FROM " . static::$table . " 
                  WHERE cliente_id = :cliente_id 
                  AND data_avaliacao < :current_date 
                  ORDER BY data_avaliacao DESC 
                  LIMIT 1";
        
        $stmt = static::$db->prepare($query);
        $stmt->bindValue(':cliente_id', $clientId, SQLITE3_INTEGER);
        $stmt->bindValue(':current_date', $currentDate, SQLITE3_TEXT);
        
        $result = $stmt->execute();
        $row = $result->fetchArray(SQLITE3_ASSOC);
        
        return $row ? new static($row) : null;
    }

    public static function getAllWithFilters($filters = [])
    {
        return static::getWithFilters($filters, 1000, 0); // Return all results with high limit
    }

    // Basic stats methods for reports
    public static function getCountByType($filters = [])
    {
        // Simplified implementation
        return [
            'Avaliação Inicial' => 0,
            'Avaliação de Progresso' => 0,
            'Avaliação Final' => 0
        ];
    }

    public static function getAverageWeight($filters = [])
    {
        $query = "SELECT AVG(peso) as avg_weight FROM " . static::$table . " WHERE peso IS NOT NULL";
        return round(static::$db->querySingle($query) ?? 0, 2);
    }

    public static function getAverageHeight($filters = [])
    {
        $query = "SELECT AVG(altura) as avg_height FROM " . static::$table . " WHERE altura IS NOT NULL";
        return round(static::$db->querySingle($query) ?? 0, 2);
    }

    public static function getWeightEvolution($filters = [])
    {
        // Simplified implementation - returns empty data for now
        return [
            'labels' => [],
            'data' => []
        ];
    }

    public static function getThisMonthCount()
    {
        $monthStart = date('Y-m-01');
        $monthEnd = date('Y-m-t');
        $stmt = static::$db->prepare("SELECT COUNT(*) as total FROM " . static::$table . " WHERE DATE(data_avaliacao) BETWEEN ? AND ?");
        $stmt->bindValue(1, $monthStart, SQLITE3_TEXT);
        $stmt->bindValue(2, $monthEnd, SQLITE3_TEXT);
        $result = $stmt->execute();
        $row = $result->fetchArray(SQLITE3_ASSOC);
        return $row['total'] ?? 0;
    }
}
