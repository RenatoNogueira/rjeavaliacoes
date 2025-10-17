<?php

class Router
{
    private static $routes = [];
    private static $currentRoute = null;

    public static function get($pattern, $controller, $action = 'index')
    {
        self::addRoute('GET', $pattern, $controller, $action);
    }

    public static function post($pattern, $controller, $action = 'index')
    {
        self::addRoute('POST', $pattern, $controller, $action);
    }

    public static function any($pattern, $controller, $action = 'index')
    {
        self::addRoute('ANY', $pattern, $controller, $action);
    }

    private static function addRoute($method, $pattern, $controller, $action)
    {
        self::$routes[] = [
            'method' => $method,
            'pattern' => $pattern,
            'controller' => $controller,
            'action' => $action
        ];
    }

    public static function dispatch()
    {
        $uri = $_SERVER['REQUEST_URI'];
        $method = $_SERVER['REQUEST_METHOD'];
        
        // Remove query string
        if (($pos = strpos($uri, '?')) !== false) {
            $uri = substr($uri, 0, $pos);
        }

        // Remove base path (/DRM/)
        $basePath = '/DRM';
        if (strpos($uri, $basePath) === 0) {
            $uri = substr($uri, strlen($basePath));
        }

        // Ensure URI starts with /
        if ($uri === '' || $uri[0] !== '/') {
            $uri = '/' . $uri;
        }

        foreach (self::$routes as $route) {
            if (($route['method'] === 'ANY' || $route['method'] === $method) && self::match($route['pattern'], $uri)) {
                return self::callAction($route['controller'], $route['action']);
            }
        }

        // Route not found - 404
        http_response_code(404);
        echo "404 - Page not found";
        return false;
    }

    private static function match($pattern, $uri)
    {
        // Convert route pattern to regex
        $pattern = str_replace('/', '\/', $pattern);
        $pattern = preg_replace('/\{([^}]+)\}/', '([^\/]+)', $pattern);
        $pattern = '/^' . $pattern . '$/';

        if (preg_match($pattern, $uri, $matches)) {
            // Store parameters
            array_shift($matches); // Remove full match
            self::$currentRoute = $matches;
            return true;
        }

        return false;
    }

    public static function getParam($index)
    {
        return isset(self::$currentRoute[$index]) ? self::$currentRoute[$index] : null;
    }

    private static function callAction($controller, $action)
    {
        $controllerClass = ucfirst($controller) . 'Controller';
        $controllerFile = __DIR__ . '/controllers/' . $controllerClass . '.php';

        if (file_exists($controllerFile)) {
            require_once $controllerFile;
            
            if (class_exists($controllerClass)) {
                $controllerInstance = new $controllerClass();
                
                if (method_exists($controllerInstance, $action)) {
                    return $controllerInstance->$action();
                } else {
                    throw new Exception("Action '$action' not found in controller '$controllerClass'");
                }
            } else {
                throw new Exception("Controller class '$controllerClass' not found");
            }
        } else {
            throw new Exception("Controller file '$controllerFile' not found");
        }
    }

    public static function url($path)
    {
        $basePath = '/DRM';
        return $basePath . ($path[0] === '/' ? $path : '/' . $path);
    }
}