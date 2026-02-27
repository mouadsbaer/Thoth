<?php

declare(strict_types=1);

namespace App\Core;

class Router
{
    private array $routes = [];

    public function __construct()
    {
        $this->routes = [
            'GET' => [],
            'POST' => [],
            'PUT' => [],
            'PATCH' => [],
            'DELETE' => [],
        ];

        $this->registerRoutes(config('routes', []));
    }

    public function dispatch(): void
    {
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $uri = $this->stripBasePath($uri);

        if ($uri === '') {
            $uri = '/';
        }

        $route = $this->matchRoute($method, $uri);
        if (!$route) {
            $this->render404($uri);
            return;
        }

        if (!empty($route['protected']) && !Auth::check()) {
            $_SESSION['intended_url'] = $uri;
            header('Location: ' . url('/login'));
            exit();
        }

        $this->runMiddleware($route['before'] ?? [], $route['params'] ?? []);

        $controllerName = 'App\\Controllers\\' . $route['controller'];
        $action = $route['action'];

        if (!class_exists($controllerName)) {
            throw new \RuntimeException("Controller {$controllerName} not found");
        }

        $controller = new $controllerName();
        if (!method_exists($controller, $action)) {
            throw new \RuntimeException("Action {$action} not found on {$controllerName}");
        }

        call_user_func_array([$controller, $action], $route['params'] ?? []);

        $this->runMiddleware($route['after'] ?? [], $route['params'] ?? []);
    }

    private function registerRoutes(array $routes): void
    {
        $isAssoc = array_keys($routes) !== range(0, count($routes) - 1);
        if ($isAssoc) {
            foreach ($routes as $path => $route) {
                $method = strtoupper($route['method'] ?? 'GET');
                $route['path'] = $path;
                $this->routes[$method][] = $route;
            }
            return;
        }

        foreach ($routes as $route) {
            $method = strtoupper($route['method'] ?? 'GET');
            $this->routes[$method][] = $route;
        }
    }

    private function matchRoute(string $method, string $uri): ?array
    {
        foreach ($this->routes[$method] ?? [] as $route) {
            $pattern = "@^" . preg_replace('/\{([a-zA-Z0-9_]+)\}/', '(?P<\1>[^/]+)', $route['path']) . "$@D";
            if (preg_match($pattern, $uri, $matches)) {
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                $route['params'] = $params;
                return $route;
            }
        }

        return null;
    }

    private function stripBasePath(string $uri): string
    {
        $baseUrl = parse_url(config('app.base_url', ''), PHP_URL_PATH);
        $baseUrl = $baseUrl ? rtrim($baseUrl, '/') : '';

        if ($baseUrl !== '' && strpos($uri, $baseUrl) === 0) {
            $uri = substr($uri, strlen($baseUrl));
        }

        $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
        if ($scriptDir !== '/' && $scriptDir !== '.' && strpos($uri, $scriptDir) === 0) {
            $uri = substr($uri, strlen($scriptDir));
        }

        $scriptBase = str_replace('/public', '', $scriptDir);
        if ($scriptBase && strpos($uri, $scriptBase) === 0) {
            $uri = substr($uri, strlen($scriptBase));
        }

        return $uri ?: '/';
    }

    private function runMiddleware(array $middlewares, array $params): void
    {
        foreach ($middlewares as $middleware) {
            if (is_callable($middleware)) {
                $middleware($params);
                continue;
            }

            if (is_string($middleware) && strpos($middleware, '@') !== false) {
                [$class, $method] = explode('@', $middleware, 2);
                if (class_exists($class) && method_exists($class, $method)) {
                    call_user_func([new $class(), $method], $params);
                }
            }
        }
    }

    private function render404(string $uri): void
    {
        http_response_code(404);
        $view = APP_PATH . '/views/404.php';
        if (file_exists($view)) {
            require $view;
            return;
        }
        echo '404 Not Found - ' . e($uri);
    }
}