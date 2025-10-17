<?php

// Define constants
define('APP_PATH', __DIR__ . '/');
define('APP_START_TIME', microtime(true));

// Load configuration
$config = require __DIR__ . '/config/app.php';

// Auto-detect base URL with port if needed
if ($config['auto_detect_base_url'] ?? false) {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $baseUrl = $protocol . $host . '/DRM';
} else {
    $baseUrl = $config['base_url'];
}

define('BASE_URL', $baseUrl);

// Set timezone
date_default_timezone_set($config['timezone']);
setlocale(LC_TIME, $config['locale'], $config['locale'] . '.utf-8', 'portuguese');

// Configure and start session
ini_set('session.cookie_httponly', $config['session']['httponly']);
ini_set('session.cookie_secure', $config['session']['secure']);
ini_set('session.gc_maxlifetime', $config['session']['lifetime']);

// Start session if not already active
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Error reporting
if ($config['debug']) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Autoloader
spl_autoload_register(function ($className) {
    $directories = [
        'app/models/',
        'app/controllers/',
        'app/',
        'config/'
    ];
    
    foreach ($directories as $directory) {
        $file = APP_PATH . $directory . $className . '.php';
        if (file_exists($file)) {
            require_once $file;
            return true;
        }
    }
    
    return false;
});

// Initialize database connection for models
try {
    $db = Database::getInstance();
    Model::setDatabase($db);
} catch (Exception $e) {
    if ($config['debug']) {
        die('Database initialization failed: ' . $e->getMessage());
    } else {
        die('System temporarily unavailable. Please try again later.');
    }
}

// Load utility functions (for backward compatibility)
if (file_exists(__DIR__ . '/includes/functions.php')) {
    require_once __DIR__ . '/includes/functions.php';
}

// Load helper functions
require_once __DIR__ . '/app/helpers/functions.php';

// Define routes
Router::get('/', 'dashboard', 'index');
Router::get('/dashboard', 'dashboard', 'index');
Router::get('/dashboard/chart-data', 'dashboard', 'chartData');
Router::get('/dashboard/alerts', 'dashboard', 'getAlerts');

// Auth routes
Router::get('/auth/login', 'auth', 'login');
Router::post('/auth/login', 'auth', 'login');
Router::get('/auth/logout', 'auth', 'logout');
Router::get('/auth/register', 'auth', 'register');
Router::post('/auth/register', 'auth', 'register');

// Client routes
Router::get('/clients', 'client', 'index');
Router::get('/clients/create', 'client', 'create');
Router::post('/clients/create', 'client', 'create');
Router::get('/clients/{id}', 'client', 'show');
Router::get('/clients/{id}/edit', 'client', 'edit');
Router::post('/clients/{id}/edit', 'client', 'edit');
Router::get('/clients/{id}/delete', 'client', 'delete');
Router::post('/clients/{id}/delete', 'client', 'delete');

// Evaluation routes
Router::get('/evaluations', 'evaluation', 'index');
Router::get('/evaluations/create', 'evaluation', 'create');
Router::post('/evaluations/create', 'evaluation', 'create');
Router::get('/evaluations/{id}', 'evaluation', 'show');
Router::get('/evaluations/{id}/edit', 'evaluation', 'edit');
Router::post('/evaluations/{id}/edit', 'evaluation', 'edit');
Router::get('/evaluations/{id}/delete', 'evaluation', 'delete');
Router::post('/evaluations/{id}/delete', 'evaluation', 'delete');

// Appointment routes
Router::get('/appointments', 'appointment', 'index');
Router::get('/appointments/create', 'appointment', 'create');
Router::post('/appointments/create', 'appointment', 'create');
Router::get('/appointments/{id}', 'appointment', 'show');
Router::get('/appointments/{id}/edit', 'appointment', 'edit');
Router::post('/appointments/{id}/edit', 'appointment', 'edit');
Router::get('/appointments/{id}/delete', 'appointment', 'delete');
Router::post('/appointments/{id}/delete', 'appointment', 'delete');
Router::post('/appointments/{id}/confirm', 'appointment', 'confirm');
Router::post('/appointments/{id}/cancel', 'appointment', 'cancel');
Router::post('/appointments/{id}/complete', 'appointment', 'complete');
Router::get('/appointments/{id}/evaluation', 'appointment', 'createEvaluation');

// Settings routes
Router::get('/settings', 'settings', 'index');
Router::post('/settings/profile', 'settings', 'updateProfile');
Router::post('/settings/system', 'settings', 'updateSystem');
Router::post('/settings/password', 'settings', 'updatePassword');
Router::get('/settings/backup/database', 'settings', 'backupDatabase');
Router::get('/settings/backup/files', 'settings', 'backupFiles');

// Workout routes
Router::get('/workouts', 'workout', 'index');
Router::get('/workouts/create', 'workout', 'create');
Router::post('/workouts', 'workout', 'store');
Router::get('/workouts/{id}', 'workout', 'show');
Router::get('/workouts/{id}/edit', 'workout', 'edit');
Router::post('/workouts/{id}/edit', 'workout', 'update');
Router::post('/workouts/{id}', 'workout', 'update');
Router::get('/workouts/{id}/delete', 'workout', 'destroy');
Router::post('/workouts/{id}/delete', 'workout', 'destroy');
Router::post('/workouts/generate-suggestion', 'workout', 'generateSuggestion');
Router::get('/workouts/client/{id}', 'workout', 'byClient');

// Exercise routes
Router::get('/exercises', 'exercise', 'index');
Router::get('/exercises/search', 'exercise', 'search');
Router::get('/exercises/{id}', 'exercise', 'show');
Router::post('/exercises/add-to-workout', 'exercise', 'addToWorkout');
Router::post('/exercises/remove-from-workout', 'exercise', 'removeFromWorkout');
Router::post('/exercises/generate-auto', 'exercise', 'generateAuto');
Router::get('/exercises/workout/{id}', 'exercise', 'getWorkoutExercises');

// Report routes
Router::get('/reports', 'report', 'index');
Router::get('/reports/dashboard', 'report', 'dashboard');
Router::get('/reports/clients', 'report', 'clients');
Router::get('/reports/appointments', 'report', 'appointments');
Router::get('/reports/evaluations', 'report', 'evaluations');
Router::post('/reports/export', 'report', 'export');

// Admin routes
Router::get('/admin/sync-tools', 'admin', 'syncTools');
Router::any('/admin/sync-tools', 'admin', 'syncTools');
Router::get('/admin/sync-status', 'admin', 'syncStatus');
Router::post('/admin/sync-action', 'admin', 'syncAction');

// Delete routes
Router::get('/delete', 'delete', 'index');

// Backward compatibility routes (redirect old URLs to new ones)
Router::get('/login.php', 'auth', 'login');
Router::get('/index.php', 'dashboard', 'index');
Router::get('/pages/clientes/listar.php', 'client', 'index');
Router::get('/pages/avaliacoes/listar.php', 'evaluation', 'index');
Router::get('/pages/agendamentos/listar.php', 'appointment', 'index');
