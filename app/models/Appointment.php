<?php

class Appointment extends Model
{
    protected static $table = 'agendamentos';
    
    protected $fillable = [
        'cliente_id', 'data_agendamento', 'tipo', 'status', 'observacoes', 'usuario_id'
    ];

    const STATUS_PENDING = 'pendente';
    const STATUS_CONFIRMED = 'confirmado';
    const STATUS_COMPLETED = 'realizado';
    const STATUS_CANCELLED = 'cancelado';

    public function client()
    {
        return Client::find($this->cliente_id);
    }

    public function user()
    {
        return User::find($this->usuario_id);
    }

    public function getStatusBadgeClass()
    {
        switch ($this->status) {
            case self::STATUS_PENDING:
                return 'bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-300';
            case self::STATUS_CONFIRMED:
                return 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300';
            case self::STATUS_COMPLETED:
                return 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300';
            case self::STATUS_CANCELLED:
                return 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300';
            default:
                return 'bg-gray-100 text-gray-800 dark:bg-gray-700/30 dark:text-gray-300';
        }
    }

    public function getStatusLabel()
    {
        switch ($this->status) {
            case self::STATUS_PENDING:
                return 'Pendente';
            case self::STATUS_CONFIRMED:
                return 'Confirmado';
            case self::STATUS_COMPLETED:
                return 'Realizado';
            case self::STATUS_CANCELLED:
                return 'Cancelado';
            default:
                return ucfirst($this->status);
        }
    }

    public function isPast()
    {
        return strtotime($this->data_agendamento) < time();
    }

    public function isToday()
    {
        return date('Y-m-d', strtotime($this->data_agendamento)) === date('Y-m-d');
    }

    public function confirm()
    {
        $this->status = self::STATUS_CONFIRMED;
        return $this->save();
    }

    public function cancel()
    {
        $this->status = self::STATUS_CANCELLED;
        return $this->save();
    }

    public function complete()
    {
        $this->status = self::STATUS_COMPLETED;
        return $this->save();
    }

    public static function getUpcoming($userId, $limit = null)
    {
        $query = "SELECT * FROM " . static::$table . " 
                  WHERE usuario_id = :usuario_id 
                  AND data_agendamento >= datetime('now')
                  ORDER BY data_agendamento ASC";
        
        if ($limit) {
            $query .= " LIMIT :limit";
        }

        $stmt = static::$db->prepare($query);
        $stmt->bindValue(':usuario_id', $userId, SQLITE3_INTEGER);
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

    public static function getTodayAppointments($userId)
    {
        $today = date('Y-m-d');
        $query = "SELECT * FROM " . static::$table . " 
                  WHERE usuario_id = :usuario_id 
                  AND DATE(data_agendamento) = :today
                  ORDER BY data_agendamento ASC";

        $stmt = static::$db->prepare($query);
        $stmt->bindValue(':usuario_id', $userId, SQLITE3_INTEGER);
        $stmt->bindValue(':today', $today);

        $result = $stmt->execute();
        $data = [];
        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            $data[] = new static($row);
        }

        return $data;
    }

    public static function getByStatus($userId, $status)
    {
        $query = "SELECT * FROM " . static::$table . " 
                  WHERE usuario_id = :usuario_id AND status = :status
                  ORDER BY data_agendamento DESC";

        $stmt = static::$db->prepare($query);
        $stmt->bindValue(':usuario_id', $userId, SQLITE3_INTEGER);
        $stmt->bindValue(':status', $status);

        $result = $stmt->execute();
        $data = [];
        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            $data[] = new static($row);
        }

        return $data;
    }

    public static function getClientAppointments($clientId, $limit = null)
    {
        $query = "SELECT * FROM " . static::$table . " 
                  WHERE cliente_id = :cliente_id 
                  ORDER BY data_agendamento DESC";
        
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

    public static function getWithFilters($filters = [], $limit = 20, $offset = 0)
    {
        $where = ['a.usuario_id = :usuario_id'];
        $params = [':usuario_id' => $filters['usuario_id'] ?? $_SESSION['user_id']];
        
        if (!empty($filters['cliente_id'])) {
            $where[] = 'cliente_id = :cliente_id';
            $params[':cliente_id'] = $filters['cliente_id'];
        }
        
        if (!empty($filters['status'])) {
            $where[] = 'status = :status';
            $params[':status'] = $filters['status'];
        }
        
        if (!empty($filters['data_inicio'])) {
            $where[] = 'DATE(data_agendamento) >= :data_inicio';
            $params[':data_inicio'] = $filters['data_inicio'];
        }
        
        if (!empty($filters['data_fim'])) {
            $where[] = 'DATE(data_agendamento) <= :data_fim';
            $params[':data_fim'] = $filters['data_fim'];
        }
        
        if (!empty($filters['search'])) {
            $where[] = '(SELECT nome FROM clientes WHERE id = cliente_id) LIKE :search';
            $params[':search'] = '%' . $filters['search'] . '%';
        }
        
        $query = "SELECT a.*, c.nome as cliente_nome, c.foto as client_foto 
                  FROM " . static::$table . " a 
                  LEFT JOIN clientes c ON a.cliente_id = c.id 
                  WHERE " . implode(' AND ', $where) . "
                  ORDER BY a.data_agendamento DESC 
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
            $appointment = new static($row);
            $appointment->cliente_nome = $row['cliente_nome'];
            $appointment->client_foto = $row['client_foto'];
            $data[] = $appointment;
        }
        
        return $data;
    }

    public static function getTotalCount($filters = [])
    {
        $where = ['a.usuario_id = :usuario_id'];
        $params = [':usuario_id' => $filters['usuario_id'] ?? $_SESSION['user_id']];
        
        if (!empty($filters['cliente_id'])) {
            $where[] = 'cliente_id = :cliente_id';
            $params[':cliente_id'] = $filters['cliente_id'];
        }
        
        if (!empty($filters['status'])) {
            $where[] = 'status = :status';
            $params[':status'] = $filters['status'];
        }
        
        if (!empty($filters['data_inicio'])) {
            $where[] = 'DATE(data_agendamento) >= :data_inicio';
            $params[':data_inicio'] = $filters['data_inicio'];
        }
        
        if (!empty($filters['data_fim'])) {
            $where[] = 'DATE(data_agendamento) <= :data_fim';
            $params[':data_fim'] = $filters['data_fim'];
        }
        
        if (!empty($filters['search'])) {
            $where[] = '(SELECT nome FROM clientes WHERE id = cliente_id) LIKE :search';
            $params[':search'] = '%' . $filters['search'] . '%';
        }
        
        $query = "SELECT COUNT(*) as total FROM " . static::$table . " a WHERE " . implode(' AND ', $where);
        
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
        return $row['total'] ?? 0;
    }

    public static function getStatsByUser($userId)
    {
        $stats = [];
        
        // Total appointments
        $stmt = static::$db->prepare("SELECT COUNT(*) as total FROM " . static::$table . " WHERE usuario_id = ?");
        $stmt->bindValue(1, $userId, SQLITE3_INTEGER);
        $result = $stmt->execute();
        $row = $result->fetchArray(SQLITE3_ASSOC);
        $stats['total'] = $row['total'] ?? 0;
        
        // By status
        $statuses = ['agendado', 'confirmado', 'realizado', 'cancelado'];
        foreach ($statuses as $status) {
            $stmt = static::$db->prepare("SELECT COUNT(*) as total FROM " . static::$table . " WHERE usuario_id = ? AND status = ?");
            $stmt->bindValue(1, $userId, SQLITE3_INTEGER);
            $stmt->bindValue(2, $status, SQLITE3_TEXT);
            $result = $stmt->execute();
            $row = $result->fetchArray(SQLITE3_ASSOC);
            $stats[$status] = $row['total'] ?? 0;
        }
        
        // Today's appointments
        $today = date('Y-m-d');
        $stmt = static::$db->prepare("SELECT COUNT(*) as total FROM " . static::$table . " WHERE usuario_id = ? AND DATE(data_agendamento) = ?");
        $stmt->bindValue(1, $userId, SQLITE3_INTEGER);
        $stmt->bindValue(2, $today, SQLITE3_TEXT);
        $result = $stmt->execute();
        $row = $result->fetchArray(SQLITE3_ASSOC);
        $stats['today'] = $row['total'] ?? 0;
        
        // This week's appointments
        $weekStart = date('Y-m-d', strtotime('monday this week'));
        $weekEnd = date('Y-m-d', strtotime('sunday this week'));
        $stmt = static::$db->prepare("SELECT COUNT(*) as total FROM " . static::$table . " WHERE usuario_id = ? AND DATE(data_agendamento) BETWEEN ? AND ?");
        $stmt->bindValue(1, $userId, SQLITE3_INTEGER);
        $stmt->bindValue(2, $weekStart, SQLITE3_TEXT);
        $stmt->bindValue(3, $weekEnd, SQLITE3_TEXT);
        $result = $stmt->execute();
        $row = $result->fetchArray(SQLITE3_ASSOC);
        $stats['this_week'] = $row['total'] ?? 0;
        
        // This month's appointments
        $monthStart = date('Y-m-01');
        $monthEnd = date('Y-m-t');
        $stmt = static::$db->prepare("SELECT COUNT(*) as total FROM " . static::$table . " WHERE usuario_id = ? AND DATE(data_agendamento) BETWEEN ? AND ?");
        $stmt->bindValue(1, $userId, SQLITE3_INTEGER);
        $stmt->bindValue(2, $monthStart, SQLITE3_TEXT);
        $stmt->bindValue(3, $monthEnd, SQLITE3_TEXT);
        $result = $stmt->execute();
        $row = $result->fetchArray(SQLITE3_ASSOC);
        $stats['this_month'] = $row['total'] ?? 0;
        
        return $stats;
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
            'Avaliação Física' => 0,
            'Consulta' => 0,
            'Treino' => 0
        ];
    }

    public static function getCountByTimeSlot($filters = [])
    {
        // Simplified implementation
        return [
            'Manhã' => 0,
            'Tarde' => 0,
            'Noite' => 0
        ];
    }

    public static function getTodayCount()
    {
        $today = date('Y-m-d');
        $stmt = static::$db->prepare("SELECT COUNT(*) as total FROM " . static::$table . " WHERE DATE(data_agendamento) = ?");
        $stmt->bindValue(1, $today, SQLITE3_TEXT);
        $result = $stmt->execute();
        $row = $result->fetchArray(SQLITE3_ASSOC);
        return $row['total'] ?? 0;
    }

    public static function getThisWeekCount()
    {
        $weekStart = date('Y-m-d', strtotime('monday this week'));
        $weekEnd = date('Y-m-d', strtotime('sunday this week'));
        $stmt = static::$db->prepare("SELECT COUNT(*) as total FROM " . static::$table . " WHERE DATE(data_agendamento) BETWEEN ? AND ?");
        $stmt->bindValue(1, $weekStart, SQLITE3_TEXT);
        $stmt->bindValue(2, $weekEnd, SQLITE3_TEXT);
        $result = $stmt->execute();
        $row = $result->fetchArray(SQLITE3_ASSOC);
        return $row['total'] ?? 0;
    }

    public static function getThisMonthCount()
    {
        $monthStart = date('Y-m-01');
        $monthEnd = date('Y-m-t');
        $stmt = static::$db->prepare("SELECT COUNT(*) as total FROM " . static::$table . " WHERE DATE(data_agendamento) BETWEEN ? AND ?");
        $stmt->bindValue(1, $monthStart, SQLITE3_TEXT);
        $stmt->bindValue(2, $monthEnd, SQLITE3_TEXT);
        $result = $stmt->execute();
        $row = $result->fetchArray(SQLITE3_ASSOC);
        return $row['total'] ?? 0;
    }

    public static function getCountByMonth($months = 12)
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
     * Get appointments that need alerts (pending or confirmed for today/tomorrow)
     */
    public static function getAlertsForUser($userId)
    {
        $alerts = [];
        
        // Pending appointments
        $pendingAppointments = static::getPendingAppointmentsForUser($userId);
        foreach ($pendingAppointments as $appointment) {
            $alerts[] = [
                'type' => 'pending',
                'priority' => 'high',
                'title' => 'Agendamento Pendente',
                'message' => 'Agendamento com ' . ($appointment->cliente_nome ?? 'Cliente') . ' aguarda confirmação',
                'data' => $appointment->data_agendamento,
                'appointment' => $appointment
            ];
        }
        
        // Confirmed appointments for today
        $todayConfirmed = static::getTodayConfirmedAppointments($userId);
        foreach ($todayConfirmed as $appointment) {
            $alerts[] = [
                'type' => 'today',
                'priority' => 'high',
                'title' => 'Agendamento Hoje',
                'message' => 'Agendamento com ' . ($appointment->cliente_nome ?? 'Cliente') . ' confirmado para hoje',
                'data' => $appointment->data_agendamento,
                'appointment' => $appointment
            ];
        }
        
        // Confirmed appointments for tomorrow
        $tomorrowConfirmed = static::getTomorrowConfirmedAppointments($userId);
        foreach ($tomorrowConfirmed as $appointment) {
            $alerts[] = [
                'type' => 'tomorrow',
                'priority' => 'medium',
                'title' => 'Agendamento Amanhã',
                'message' => 'Agendamento com ' . ($appointment->cliente_nome ?? 'Cliente') . ' confirmado para amanhã',
                'data' => $appointment->data_agendamento,
                'appointment' => $appointment
            ];
        }
        
        return $alerts;
    }
    
    /**
     * Get pending appointments for user
     */
    public static function getPendingAppointmentsForUser($userId)
    {
        $query = "SELECT a.*, c.nome as cliente_nome, c.foto as cliente_foto 
                  FROM " . static::$table . " a 
                  LEFT JOIN clientes c ON a.cliente_id = c.id 
                  WHERE a.usuario_id = :usuario_id 
                    AND a.status = :status
                    AND a.data_agendamento >= datetime('now')
                  ORDER BY a.data_agendamento ASC";

        $stmt = static::$db->prepare($query);
        $stmt->bindValue(':usuario_id', $userId, SQLITE3_INTEGER);
        $stmt->bindValue(':status', self::STATUS_PENDING);

        $result = $stmt->execute();
        $data = [];
        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            $appointment = new static($row);
            $appointment->cliente_nome = $row['cliente_nome'];
            $appointment->cliente_foto = $row['cliente_foto'];
            $data[] = $appointment;
        }

        return $data;
    }
    
    /**
     * Get confirmed appointments for today
     */
    public static function getTodayConfirmedAppointments($userId)
    {
        $today = date('Y-m-d');
        $query = "SELECT a.*, c.nome as cliente_nome, c.foto as cliente_foto 
                  FROM " . static::$table . " a 
                  LEFT JOIN clientes c ON a.cliente_id = c.id 
                  WHERE a.usuario_id = :usuario_id 
                    AND a.status = :status
                    AND DATE(a.data_agendamento) = :today
                  ORDER BY a.data_agendamento ASC";

        $stmt = static::$db->prepare($query);
        $stmt->bindValue(':usuario_id', $userId, SQLITE3_INTEGER);
        $stmt->bindValue(':status', self::STATUS_CONFIRMED);
        $stmt->bindValue(':today', $today);

        $result = $stmt->execute();
        $data = [];
        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            $appointment = new static($row);
            $appointment->cliente_nome = $row['cliente_nome'];
            $appointment->cliente_foto = $row['cliente_foto'];
            $data[] = $appointment;
        }

        return $data;
    }
    
    /**
     * Get confirmed appointments for tomorrow
     */
    public static function getTomorrowConfirmedAppointments($userId)
    {
        $tomorrow = date('Y-m-d', strtotime('+1 day'));
        $query = "SELECT a.*, c.nome as cliente_nome, c.foto as cliente_foto 
                  FROM " . static::$table . " a 
                  LEFT JOIN clientes c ON a.cliente_id = c.id 
                  WHERE a.usuario_id = :usuario_id 
                    AND a.status = :status
                    AND DATE(a.data_agendamento) = :tomorrow
                  ORDER BY a.data_agendamento ASC";

        $stmt = static::$db->prepare($query);
        $stmt->bindValue(':usuario_id', $userId, SQLITE3_INTEGER);
        $stmt->bindValue(':status', self::STATUS_CONFIRMED);
        $stmt->bindValue(':tomorrow', $tomorrow);

        $result = $stmt->execute();
        $data = [];
        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            $appointment = new static($row);
            $appointment->cliente_nome = $row['cliente_nome'];
            $appointment->cliente_foto = $row['cliente_foto'];
            $data[] = $appointment;
        }

        return $data;
    }
    
    /**
     * Get total count of alerts for user
     */
    public static function getAlertsCount($userId)
    {
        $alerts = static::getAlertsForUser($userId);
        return count($alerts);
    }
}
