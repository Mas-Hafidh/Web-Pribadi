<?php

class Route
{
    private static $routes = [];
    private static $groupPrefix = '';
    private static $groupMiddleware = [];
    
    public static function get($uri, $action) {
        self::addRoute('GET', $uri, $action);
        return new static;
    }
    
    public static function post($uri, $action) {
        self::addRoute('POST', $uri, $action);
        return new static;
    }
    
    public static function prefix($prefix) {
        self::$groupPrefix = $prefix;
        return new static;
    }
    
    public static function middleware($middleware) {
        self::$groupMiddleware = is_array($middleware) ? $middleware : [$middleware];
        return new static;
    }
    
    public static function group($callback) {
        $callback();
        self::$groupPrefix = '';
        self::$groupMiddleware = [];
    }
    
    public function name($name) {
        if (count(self::$routes) > 0) {
            self::$routes[count(self::$routes) - 1]['name'] = $name;
        }
        return $this;
    }
    
    private static function addRoute($method, $uri, $action) {
        $uri = self::$groupPrefix . $uri;
        self::$routes[] = [
            'method' => $method,
            'uri' => $uri,
            'action' => $action,
            'middleware' => self::$groupMiddleware,
            'name' => null
        ];
    }
    
    public static function dispatch() {
        $requestUri = $_SERVER['REQUEST_URI'];
        $requestMethod = $_SERVER['REQUEST_METHOD'];
        
        // Parse URI
        $requestUri = parse_url($requestUri, PHP_URL_PATH);
        
        // Remove BASE_URL from request URI
        $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME']);
        $scriptDir = dirname($scriptName);
        
        if ($scriptDir !== '/' && strpos($requestUri, $scriptDir) === 0) {
            $requestUri = substr($requestUri, strlen($scriptDir));
        }
        
        // Ensure leading slash
        if (empty($requestUri) || $requestUri[0] !== '/') {
            $requestUri = '/' . $requestUri;
        }
        
        // Match routes
        foreach (self::$routes as $route) {
            $pattern = self::convertToRegex($route['uri']);
            
            if ($route['method'] === $requestMethod && preg_match($pattern, $requestUri, $matches)) {
                // Check middleware
                if (!empty($route['middleware'])) {
                    foreach ($route['middleware'] as $middleware) {
                        if (!self::runMiddleware($middleware)) {
                            return;
                        }
                    }
                }
                
                // Extract parameters
                array_shift($matches);
                
                // Execute action
                if (is_array($route['action'])) {
                    $controller = new $route['action'][0];
                    $method = $route['action'][1];
                    return call_user_func_array([$controller, $method], $matches);
                } else if (is_callable($route['action'])) {
                    return call_user_func_array($route['action'], $matches);
                }
            }
        }
        
        // 404
        http_response_code(404);
        echo '<!DOCTYPE html><html><head><title>404</title><style>body{font-family:sans-serif;text-align:center;padding:100px;}h1{font-size:72px;color:#e74c3c;}p{color:#666;font-size:18px;}</style></head><body><h1>404</h1><p>Page Not Found</p><p><a href="' . BASE_URL . '">← Back to Home</a></p></body></html>';
    }
    
    private static function convertToRegex($uri) {
        $pattern = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '([^/]+)', $uri);
        return '#^' . $pattern . '$#';
    }
    
    private static function runMiddleware($middleware) {
        if ($middleware === 'auth.admin') {
            if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
                header('Location: ' . BASE_URL . '/admin/login');
                exit;
            }
        }
        return true;
    }
    
    public static function getRoutes() {
        return self::$routes;
    }
    
    public static function getByName($name) {
        foreach (self::$routes as $route) {
            if ($route['name'] === $name) {
                return BASE_URL . $route['uri'];
            }
        }
        return BASE_URL;
    }
}
