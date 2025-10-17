<?php

// Bootstrap the application
require_once __DIR__ . '/bootstrap.php';

try {
    // Dispatch the request
    Router::dispatch();
} catch (Exception $e) {
    // Handle exceptions
    if ($config['debug']) {
        echo '<h1>Application Error</h1>';
        echo '<p>' . $e->getMessage() . '</p>';
        echo '<pre>' . $e->getTraceAsString() . '</pre>';
    } else {
        http_response_code(500);
        echo '<h1>Internal Server Error</h1>';
        echo '<p>Something went wrong. Please try again later.</p>';
    }
}