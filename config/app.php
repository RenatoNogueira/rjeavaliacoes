<?php

// Application Configuration
return [
    'name' => 'Sistema de Avaliações Físicas',
    'version' => '2.0.0-mvc',
    'debug' => true,
    'timezone' => 'America/Sao_Paulo',
    'locale' => 'pt_BR',
    
    // URL Configuration
    'base_url' => '/DRM',
    'base_path' => __DIR__ . '/../',
    'auto_detect_base_url' => true,
    
    // Upload Configuration
    'uploads' => [
        'max_size' => 5 * 1024 * 1024, // 5MB
        'allowed_types' => ['image/jpeg', 'image/png', 'image/gif'],
        'path' => 'public/uploads/'
    ],
    
    // Database Configuration
    'database' => [
        'driver' => 'sqlite',
        'path' => 'database/database.sqlite'
    ],
    
    // Session Configuration  
    'session' => [
        'name' => 'DRM_SESSION',
        'lifetime' => 7200, // 2 hours
        'secure' => false,
        'httponly' => true
    ],
    
    // Security Configuration
    'security' => [
        'csrf_token_name' => 'csrf_token',
        'hash_algorithm' => PASSWORD_DEFAULT
    ]
];