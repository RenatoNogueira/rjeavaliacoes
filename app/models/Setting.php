<?php

class Setting extends Model
{
    protected $table = 'configuracoes';

    public function __construct()
    {
        parent::__construct();
        $this->createTableIfNotExists();
    }

    protected function createTableIfNotExists()
    {
        $sql = "CREATE TABLE IF NOT EXISTS {$this->table} (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            chave TEXT NOT NULL UNIQUE,
            valor TEXT,
            tipo TEXT DEFAULT 'string',
            categoria TEXT DEFAULT 'geral',
            descricao TEXT,
            usuario_id INTEGER,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (usuario_id) REFERENCES usuarios (id) ON DELETE CASCADE
        )";

        $this->db->exec($sql);

        // Insert default settings
        $this->insertDefaultSettings();
    }

    private function insertDefaultSettings()
    {
        $defaultSettings = [
            // System settings
            [
                'chave' => 'system_name',
                'valor' => 'Sistema de Gestão DRM',
                'tipo' => 'string',
                'categoria' => 'sistema',
                'descricao' => 'Nome do sistema'
            ],
            [
                'chave' => 'system_version',
                'valor' => '1.0.0',
                'tipo' => 'string',
                'categoria' => 'sistema',
                'descricao' => 'Versão do sistema'
            ],
            [
                'chave' => 'timezone',
                'valor' => 'America/Sao_Paulo',
                'tipo' => 'string',
                'categoria' => 'sistema',
                'descricao' => 'Fuso horário do sistema'
            ],
            [
                'chave' => 'date_format',
                'valor' => 'd/m/Y',
                'tipo' => 'string',
                'categoria' => 'sistema',
                'descricao' => 'Formato de data padrão'
            ],
            [
                'chave' => 'time_format',
                'valor' => 'H:i',
                'tipo' => 'string',
                'categoria' => 'sistema',
                'descricao' => 'Formato de hora padrão'
            ],

            // Appointment settings
            [
                'chave' => 'appointment_duration',
                'valor' => '60',
                'tipo' => 'integer',
                'categoria' => 'agendamentos',
                'descricao' => 'Duração padrão dos agendamentos (minutos)'
            ],
            [
                'chave' => 'appointment_buffer',
                'valor' => '15',
                'tipo' => 'integer',
                'categoria' => 'agendamentos',
                'descricao' => 'Tempo de intervalo entre agendamentos (minutos)'
            ],
            [
                'chave' => 'working_hours_start',
                'valor' => '08:00',
                'tipo' => 'time',
                'categoria' => 'agendamentos',
                'descricao' => 'Horário de início do atendimento'
            ],
            [
                'chave' => 'working_hours_end',
                'valor' => '18:00',
                'tipo' => 'time',
                'categoria' => 'agendamentos',
                'descricao' => 'Horário de fim do atendimento'
            ],
            [
                'chave' => 'working_days',
                'valor' => '1,2,3,4,5',
                'tipo' => 'array',
                'categoria' => 'agendamentos',
                'descricao' => 'Dias de funcionamento (1=Segunda, 7=Domingo)'
            ],

            // Notification settings
            [
                'chave' => 'email_notifications',
                'valor' => '1',
                'tipo' => 'boolean',
                'categoria' => 'notificacoes',
                'descricao' => 'Habilitar notificações por email'
            ],
            [
                'chave' => 'sms_notifications',
                'valor' => '0',
                'tipo' => 'boolean',
                'categoria' => 'notificacoes',
                'descricao' => 'Habilitar notificações por SMS'
            ],
            [
                'chave' => 'reminder_hours',
                'valor' => '24',
                'tipo' => 'integer',
                'categoria' => 'notificacoes',
                'descricao' => 'Horas antes do agendamento para enviar lembrete'
            ],

            // Security settings
            [
                'chave' => 'session_timeout',
                'valor' => '1800',
                'tipo' => 'integer',
                'categoria' => 'seguranca',
                'descricao' => 'Timeout da sessão (segundos)'
            ],
            [
                'chave' => 'password_min_length',
                'valor' => '6',
                'tipo' => 'integer',
                'categoria' => 'seguranca',
                'descricao' => 'Tamanho mínimo da senha'
            ],
            [
                'chave' => 'max_login_attempts',
                'valor' => '5',
                'tipo' => 'integer',
                'categoria' => 'seguranca',
                'descricao' => 'Tentativas máximas de login'
            ]
        ];

        foreach ($defaultSettings as $setting) {
            $exists = $this->db->querySingle(
                "SELECT COUNT(*) FROM {$this->table} WHERE chave = ?",
                [$setting['chave']]
            );

            if (!$exists) {
                $this->db->exec("INSERT INTO {$this->table} (chave, valor, tipo, categoria, descricao) VALUES
                    ('{$setting['chave']}', '{$setting['valor']}', '{$setting['tipo']}', '{$setting['categoria']}', '{$setting['descricao']}')");
            }
        }
    }

    public function get($key, $default = null, $userId = null)
    {
        $sql = "SELECT valor, tipo FROM {$this->table} WHERE chave = ?";
        $params = [$key];

        if ($userId !== null) {
            $sql .= " AND (usuario_id = ? OR usuario_id IS NULL) ORDER BY usuario_id DESC";
            $params[] = $userId;
        }

        $result = $this->db->query($sql, $params);
        $row = $result->fetchArray(SQLITE3_ASSOC);

        if (!$row) {
            return $default;
        }

        return $this->castValue($row['valor'], $row['tipo']);
    }

    public function set($key, $value, $type = 'string', $category = 'geral', $description = '', $userId = null)
    {
        $value = $this->prepareValue($value, $type);

        // Check if setting exists for this user
        $sql = "SELECT id FROM {$this->table} WHERE chave = ?";
        $params = [$key];

        if ($userId !== null) {
            $sql .= " AND usuario_id = ?";
            $params[] = $userId;
        } else {
            $sql .= " AND usuario_id IS NULL";
        }

        $result = $this->db->query($sql, $params);
        $existing = $result->fetchArray(SQLITE3_ASSOC);

        if ($existing) {
            // Update existing setting
            $sql = "UPDATE {$this->table} SET valor = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(1, $value, SQLITE3_TEXT);
            $stmt->bindValue(2, $existing['id'], SQLITE3_INTEGER);
        } else {
            // Create new setting
            $sql = "INSERT INTO {$this->table} (chave, valor, tipo, categoria, descricao, usuario_id) VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(1, $key, SQLITE3_TEXT);
            $stmt->bindValue(2, $value, SQLITE3_TEXT);
            $stmt->bindValue(3, $type, SQLITE3_TEXT);
            $stmt->bindValue(4, $category, SQLITE3_TEXT);
            $stmt->bindValue(5, $description, SQLITE3_TEXT);
            $stmt->bindValue(6, $userId, SQLITE3_INTEGER);
        }

        return $stmt->execute();
    }

    public function getByCategory($category, $userId = null)
    {
        $sql = "SELECT chave, valor, tipo, descricao FROM {$this->table} WHERE categoria = ?";
        $params = [$category];

        if ($userId !== null) {
            $sql .= " AND (usuario_id = ? OR usuario_id IS NULL) ORDER BY chave";
            $params[] = $userId;
        } else {
            $sql .= " AND usuario_id IS NULL ORDER BY chave";
        }

        $result = $this->db->query($sql, $params);
        $settings = [];

        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            $settings[$row['chave']] = [
                'valor' => $this->castValue($row['valor'], $row['tipo']),
                'descricao' => $row['descricao']
            ];
        }

        return $settings;
    }

    public function getAllCategories($userId = null)
    {
        $sql = "SELECT DISTINCT categoria FROM {$this->table}";
        $params = [];

        if ($userId !== null) {
            $sql .= " WHERE usuario_id = ? OR usuario_id IS NULL";
            $params[] = $userId;
        } else {
            $sql .= " WHERE usuario_id IS NULL";
        }

        $sql .= " ORDER BY categoria";

        $result = $this->db->query($sql, $params);
        $categories = [];

        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            $categories[] = $row['categoria'];
        }

        return $categories;
    }

    public function delete($key, $userId = null)
    {
        $sql = "DELETE FROM {$this->table} WHERE chave = ?";
        $params = [$key];

        if ($userId !== null) {
            $sql .= " AND usuario_id = ?";
            $params[] = $userId;
        } else {
            $sql .= " AND usuario_id IS NULL";
        }

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(1, $key, SQLITE3_TEXT);
        
        if ($userId !== null) {
            $stmt->bindValue(2, $userId, SQLITE3_INTEGER);
        }

        return $stmt->execute();
    }

    private function castValue($value, $type)
    {
        switch ($type) {
            case 'boolean':
                return (bool) $value;
            case 'integer':
                return (int) $value;
            case 'float':
                return (float) $value;
            case 'array':
                return $value ? explode(',', $value) : [];
            case 'json':
                return json_decode($value, true);
            default:
                return $value;
        }
    }

    private function prepareValue($value, $type)
    {
        switch ($type) {
            case 'boolean':
                return $value ? '1' : '0';
            case 'array':
                return is_array($value) ? implode(',', $value) : $value;
            case 'json':
                return is_array($value) || is_object($value) ? json_encode($value) : $value;
            default:
                return (string) $value;
        }
    }

    // Convenience methods for common settings
    public function getSystemName()
    {
        return $this->get('system_name', 'Sistema de Gestão DRM');
    }

    public function getTimeZone()
    {
        return $this->get('timezone', 'America/Sao_Paulo');
    }

    public function getDateFormat()
    {
        return $this->get('date_format', 'd/m/Y');
    }

    public function getTimeFormat()
    {
        return $this->get('time_format', 'H:i');
    }

    public function getAppointmentDuration()
    {
        return $this->get('appointment_duration', 60);
    }

    public function getWorkingHours()
    {
        return [
            'start' => $this->get('working_hours_start', '08:00'),
            'end' => $this->get('working_hours_end', '18:00')
        ];
    }

    public function getWorkingDays()
    {
        return $this->get('working_days', [1, 2, 3, 4, 5]);
    }

    public function isEmailNotificationEnabled()
    {
        return $this->get('email_notifications', true);
    }

    public function isSmsNotificationEnabled()
    {
        return $this->get('sms_notifications', false);
    }

    public function getReminderHours()
    {
        return $this->get('reminder_hours', 24);
    }

    public function getSessionTimeout()
    {
        return $this->get('session_timeout', 1800);
    }

    public function getPasswordMinLength()
    {
        return $this->get('password_min_length', 6);
    }

    public function getMaxLoginAttempts()
    {
        return $this->get('max_login_attempts', 5);
    }
}