<?php

/**
 * Configuração de Banco de Dados Multi-Driver
 * Suporta SQLite (principal) + MySQL (sincronização)
 */
return [
    // Banco principal (SQLite) - usado para operações normais
    'primary' => [
        'driver' => 'sqlite',
        'database' => __DIR__ . '/../database/database.sqlite',
        'options' => [
            'journal_mode' => 'WAL',
            'secure_delete' => 'ON',
            'foreign_keys' => 'ON',
            'temp_store' => 'MEMORY',
            'cache_size' => 10000
        ]
    ],

    // Banco secundário (MySQL) - usado para sincronização e backup
    'secondary' => [
        'driver' => 'mysql',
        'host' => 'localhost',
        'port' => 3306,
        'database' => 'rje_system',
        'username' => 'root',
        'password' => '',
        'charset' => 'utf8mb4',
        'collation' => 'utf8mb4_unicode_ci',
        'options' => [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci"
        ]
    ],

    // Configurações de sincronização
    'sync' => [
        'enabled' => true,
        'mode' => 'realtime', // 'realtime', 'batch', 'manual'
        'direction' => 'sqlite_to_mysql', // 'sqlite_to_mysql', 'bidirectional'
        'batch_size' => 100,
        'retry_attempts' => 3,
        'retry_delay' => 1, // segundos
        'conflict_resolution' => 'sqlite_wins', // 'sqlite_wins', 'mysql_wins', 'timestamp_wins'

        // Tabelas para sincronizar
        'sync_tables' => [
            'usuarios' => [
                'enabled' => true,
                'priority' => 1,
                'fields_to_sync' => ['nome', 'email', 'telefone', 'foto', 'created_at', 'updated_at']
            ],
            'clientes' => [
                'enabled' => true,
                'priority' => 2,
                'fields_to_sync' => ['nome', 'email', 'telefone', 'data_nascimento', 'sexo', 'foto', 'altura', 'peso_inicial', 'objetivo', 'observacoes', 'observacoes_medicas', 'endereco', 'cidade', 'cep', 'profissao', 'estado_civil', 'usuario_id', 'created_at', 'updated_at']
            ],
            'avaliacoes' => [
                'enabled' => true,
                'priority' => 3,
                'fields_to_sync' => ['cliente_id', 'data_avaliacao', 'peso', 'altura', 'imc', 'percentual_gordura', 'massa_muscular', 'taxa_metabolica', 'idade_metabolica', 'gordura_visceral', 'foto_frontal', 'foto_lateral', 'foto_posterior', 'observacoes', 'usuario_id', 'created_at', 'updated_at']
            ],
            'agendamentos' => [
                'enabled' => true,
                'priority' => 4,
                'fields_to_sync' => ['cliente_id', 'data_agendamento', 'tipo', 'status', 'observacoes', 'data_realizacao', 'usuario_id', 'created_at', 'updated_at']
            ],
            'treinos' => [
                'enabled' => true,
                'priority' => 5,
                'fields_to_sync' => ['cliente_id', 'objetivo', 'treino', 'duracao', 'dias_semana', 'data_inicio', 'data_fim', 'observacoes', 'avaliacao_id', 'usuario_id', 'created_at', 'updated_at']
            ],
            'exercicios' => [
                'enabled' => true,
                'priority' => 6,
                'fields_to_sync' => ['nome', 'categoria', 'nivel', 'equipamento', 'musculos_trabalhados', 'descricao', 'instrucoes', 'url_video', 'usuario_id', 'created_at', 'updated_at']
            ],
            'treino_exercicios' => [
                'enabled' => true,
                'priority' => 7,
                'fields_to_sync' => ['treino_id', 'exercicio_id', 'series', 'repeticoes', 'peso', 'tempo_descanso', 'observacoes', 'ordem', 'created_at', 'updated_at']
            ]
        ],

        // Log de sincronização
        'logging' => [
            'enabled' => true,
            'level' => 'info', // 'debug', 'info', 'warning', 'error'
            'file' => __DIR__ . '/../logs/database_sync.log',
            'max_size' => '10MB',
            'retention_days' => 30
        ],

        // Monitoramento
        'monitoring' => [
            'enabled' => true,
            'check_interval' => 300, // segundos (5 minutos)
            'max_lag_threshold' => 60, // segundos
            'alert_on_failure' => true
        ]
    ],

    // Configurações avançadas
    'advanced' => [
        'connection_pooling' => false,
        'read_write_splitting' => false, // pode ser usado no futuro
        'load_balancing' => false,
        'encryption' => false,
        'compression' => false
    ]
];
