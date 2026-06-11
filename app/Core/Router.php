<?php

declare(strict_types=1);

namespace App\Core;

class Router
{
    private array $routes = [];
    private array $middleware = [];

    public function get(string $path, array $handler, array $middleware = []): self
    {
        return $this->add('GET', $path, $handler, $middleware);
    }

    public function post(string $path, array $handler, array $middleware = []): self
    {
        return $this->add('POST', $path, $handler, $middleware);
    }

    public function add(string $method, string $path, array $handler, array $middleware = []): self
    {
        $this->routes[] = compact('method', 'path', 'handler', 'middleware');
        return $this;
    }

    public function dispatch(string $uri, string $method): void
    {
        $uri = parse_url($uri, PHP_URL_PATH) ?: '/';
        $basePath = $this->getBasePath();
        if ($basePath && str_starts_with($uri, $basePath)) {
            $uri = substr($uri, strlen($basePath)) ?: '/';
        }
        $uri = rtrim($uri, '/') ?: '/';

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }
            $pattern = $this->convertToRegex($route['path']);
            if (preg_match($pattern, $uri, $matches)) {
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                $this->runMiddleware($route['middleware']);
                $this->callHandler($route['handler'], $params);
                return;
            }
        }

        http_response_code(404);
        View::render('errors/404', [], 'layouts/guest');
    }

    private function convertToRegex(string $path): string
    {
        $pattern = preg_replace('/\{([a-zA-Z_]+)\}/', '(?P<$1>[^/]+)', $path);
        return '#^' . $pattern . '$#';
    }

    private function getBasePath(): string
    {
        $scriptName = dirname($_SERVER['SCRIPT_NAME'] ?? '');
        return rtrim(str_replace('\\', '/', $scriptName), '/');
    }

    private function runMiddleware(array $middleware): void
    {
        foreach ($middleware as $mw) {
            if (is_string($mw)) {
                $class = "App\\Middleware\\{$mw}";
                if (class_exists($class)) {
                    (new $class())->handle();
                }
            }
        }
    }

    private function callHandler(array $handler, array $params): void
    {
        [$controller, $method] = $handler;
        $class = "App\\Controllers\\{$controller}";
        if (!class_exists($class)) {
            throw new \RuntimeException("Controller {$class} not found");
        }
        $instance = new $class();
        if (!method_exists($instance, $method)) {
            throw new \RuntimeException("Method {$method} not found in {$class}");
        }
        call_user_func_array([$instance, $method], $params);
    }
}
