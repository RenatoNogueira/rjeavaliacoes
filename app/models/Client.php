<?php

class Client extends Model
{
    protected static $table = 'clientes';

    protected $fillable = [
        'nome',
        'email',
        'telefone',
        'data_nascimento',
        'sexo',
        'foto',
        'altura',
        'peso_inicial',
        'objetivo',
        'observacoes',
        'endereco',
        'cidade',
        'cep',
        'profissao',
        'estado_civil',
        'observacoes_medicas',
        'usuario_id'
    ];

    public function __get($name)
    {
        if (array_key_exists($name, $this->attributes)) {
            return $this->attributes[$name];
        }
        return null;
    }

    public function __set($name, $value)
    {
        $this->attributes[$name] = $value;
    }

    public function user()
    {
        return User::find($this->usuario_id);
    }

    public function evaluations()
    {
        $query = "SELECT * FROM avaliacoes WHERE cliente_id = :cliente_id ORDER BY data_avaliacao DESC";
        $stmt = static::$db->prepare($query);
        $stmt->bindValue(':cliente_id', $this->id, SQLITE3_INTEGER);

        $result = $stmt->execute();
        $evaluations = [];
        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            $evaluations[] = new Evaluation($row);
        }

        return $evaluations;
    }

    public function appointments()
    {
        $query = "SELECT * FROM agendamentos WHERE cliente_id = :cliente_id ORDER BY data_agendamento DESC";
        $stmt = static::$db->prepare($query);
        $stmt->bindValue(':cliente_id', $this->id, SQLITE3_INTEGER);

        $result = $stmt->execute();
        $appointments = [];
        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            $appointments[] = new Appointment($row);
        }

        return $appointments;
    }

    public function getAge()
    {
        if (!$this->data_nascimento) {
            return null;
        }

        $birth = new DateTime($this->data_nascimento);
        $today = new DateTime();
        return $today->diff($birth)->y;
    }

    public function getProfilePhoto()
    {
        if (!$this->foto) {
            return null;
        }

        // Caminho corrigido para uploads no projeto
        return '/DRM/public/uploads/' . $this->foto;
    }

    public function getLastEvaluation()
    {
        $query = "SELECT * FROM avaliacoes WHERE cliente_id = :cliente_id ORDER BY data_avaliacao DESC LIMIT 1";
        $stmt = static::$db->prepare($query);
        $stmt->bindValue(':cliente_id', $this->id, SQLITE3_INTEGER);
        $result = $stmt->execute();
        $data = $result->fetchArray(SQLITE3_ASSOC);

        return $data ? new Evaluation($data) : null;
    }

    public static function search($term, $userId, $page = 1, $perPage = 10)
    {
        $offset = ($page - 1) * $perPage;
        $searchTerm = "%{$term}%";

        $query = "SELECT * FROM " . static::$table . "
                  WHERE usuario_id = :usuario_id
                  AND (nome LIKE :search OR email LIKE :search OR telefone LIKE :search OR cidade LIKE :search)
                  ORDER BY nome ASC
                  LIMIT :limit OFFSET :offset";

        $stmt = static::$db->prepare($query);
        $stmt->bindValue(':usuario_id', $userId, SQLITE3_INTEGER);
        $stmt->bindValue(':search', $searchTerm);
        $stmt->bindValue(':limit', $perPage, SQLITE3_INTEGER);
        $stmt->bindValue(':offset', $offset, SQLITE3_INTEGER);

        $result = $stmt->execute();
        $data = [];
        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            $data[] = new static($row);
        }

        // Get total count
        $countQuery = "SELECT COUNT(*) as total FROM " . static::$table . "
                       WHERE usuario_id = :usuario_id
                       AND (nome LIKE :search OR email LIKE :search OR telefone LIKE :search OR cidade LIKE :search)";

        $countStmt = static::$db->prepare($countQuery);
        $countStmt->bindValue(':usuario_id', $userId, SQLITE3_INTEGER);
        $countStmt->bindValue(':search', $searchTerm);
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

    public static function findByUser($userId)
    {
        $query = "SELECT * FROM " . static::$table . " WHERE usuario_id = :usuario_id ORDER BY nome ASC";
        $stmt = static::$db->prepare($query);
        $stmt->bindValue(':usuario_id', $userId, SQLITE3_INTEGER);

        $result = $stmt->execute();
        $data = [];
        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            $data[] = new static($row);
        }

        return $data;
    }

    public static function getAllWithFilters($filters = [])
    {
        $where = [];
        $params = [];

        if (!empty($filters['usuario_id'])) {
            $where[] = 'usuario_id = :usuario_id';
            $params[':usuario_id'] = $filters['usuario_id'];
        }

        if (!empty($filters['search'])) {
            $where[] = '(nome LIKE :search OR email LIKE :search OR telefone LIKE :search OR cidade LIKE :search)';
            $params[':search'] = '%' . $filters['search'] . '%';
        }

        if (!empty($filters['start_date'])) {
            $where[] = 'DATE(created_at) >= :start_date';
            $params[':start_date'] = $filters['start_date'];
        }

        if (!empty($filters['end_date'])) {
            $where[] = 'DATE(created_at) <= :end_date';
            $params[':end_date'] = $filters['end_date'];
        }

        $whereClause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';
        $query = "SELECT * FROM " . static::$table . " {$whereClause} ORDER BY nome ASC";

        $stmt = static::$db->prepare($query);
        foreach ($params as $key => $value) {
            if ($key === ':usuario_id') {
                $stmt->bindValue($key, $value, SQLITE3_INTEGER);
            } else {
                $stmt->bindValue($key, $value, SQLITE3_TEXT);
            }
        }

        $result = $stmt->execute();
        $data = [];
        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            $data[] = new static($row);
        }

        return $data;
    }

    // Basic stats methods for reports
    public static function getTotalCount($filters = [])
    {
        $where = [];
        $params = [];

        if (!empty($filters['usuario_id'])) {
            $where[] = 'usuario_id = :usuario_id';
            $params[':usuario_id'] = $filters['usuario_id'];
        }

        $whereClause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';
        $query = "SELECT COUNT(*) as total FROM " . static::$table . " {$whereClause}";

        if (!empty($params)) {
            $stmt = static::$db->prepare($query);
            foreach ($params as $key => $value) {
                $stmt->bindValue($key, $value, SQLITE3_INTEGER);
            }
            $result = $stmt->execute();
            $row = $result->fetchArray(SQLITE3_ASSOC);
            return $row['total'] ?? 0;
        }

        return static::$db->querySingle($query) ?? 0;
    }

    public static function getActiveCount($filters = [])
    {
        // For now, consider all clients as active
        return static::getTotalCount($filters);
    }

    public static function getInactiveCount($filters = [])
    {
        // For now, no inactive clients logic
        return 0;
    }

    public static function getNewCount($filters = [])
    {
        // Clients created in the filter period
        return static::getTotalCount($filters);
    }

    public static function getCountByGender($filters = [])
    {
        // Basic gender count - can be expanded
        return [
            'masculino' => 0,
            'feminino' => 0
        ];
    }

    public static function getCountByAgeGroup($filters = [])
    {
        // Basic age group count - can be expanded
        return [
            '18-25' => 0,
            '26-35' => 0,
            '36-45' => 0,
            '46+' => 0
        ];
    }

    public static function getNewClientsCount($period = 'month')
    {
        $today = date('Y-m-d');
        $startDate = '';

        switch ($period) {
            case 'week':
                $startDate = date('Y-m-d', strtotime('-7 days'));
                break;
            case 'month':
            default:
                $startDate = date('Y-m-01');
                break;
        }

        $stmt = static::$db->prepare("SELECT COUNT(*) as total FROM " . static::$table . " WHERE DATE(created_at) >= ?");
        $stmt->bindValue(1, $startDate, SQLITE3_TEXT);
        $result = $stmt->execute();
        $row = $result->fetchArray(SQLITE3_ASSOC);
        return $row['total'] ?? 0;
    }

    public static function getNewClientsByMonth($months = 12)
    {
        // Simplified implementation - returns empty data for now
        $labels = [];
        $data = [];

        for ($i = $months - 1; $i >= 0; $i--) {
            $month = date('M Y', strtotime("-{$i} months"));
            $labels[] = $month;
            $data[] = 0; // Can be implemented with actual data later
        }

        return [
            'labels' => $labels,
            'data' => $data
        ];
    }

    /**
     * Override delete method to handle cascade deletion
     */
    public function delete()
    {
        if (!isset($this->attributes['id'])) {
            return false;
        }

        // Start transaction (SQLite supports transactions)
        static::$db->exec('BEGIN TRANSACTION');

        try {
            // Delete related evaluations
            $deleteEvaluations = static::$db->prepare("DELETE FROM avaliacoes WHERE cliente_id = :client_id");
            $deleteEvaluations->bindValue(':client_id', $this->attributes['id'], SQLITE3_INTEGER);
            $deleteEvaluations->execute();

            // Delete related appointments
            $deleteAppointments = static::$db->prepare("DELETE FROM agendamentos WHERE cliente_id = :client_id");
            $deleteAppointments->bindValue(':client_id', $this->attributes['id'], SQLITE3_INTEGER);
            $deleteAppointments->execute();

            // Delete related workouts
            $deleteWorkouts = static::$db->prepare("DELETE FROM treinos WHERE cliente_id = :client_id");
            $deleteWorkouts->bindValue(':client_id', $this->attributes['id'], SQLITE3_INTEGER);
            $deleteWorkouts->execute();

            // Delete the client itself
            $deleteClient = static::$db->prepare("DELETE FROM " . static::$table . " WHERE id = :id");
            $deleteClient->bindValue(':id', $this->attributes['id'], SQLITE3_INTEGER);
            $result = $deleteClient->execute();

            if ($result) {
                static::$db->exec('COMMIT');
                return true;
            } else {
                static::$db->exec('ROLLBACK');
                return false;
            }
        } catch (Exception $e) {
            static::$db->exec('ROLLBACK');
            return false;
        }
    }
}
