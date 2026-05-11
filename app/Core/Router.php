<?php

declare(strict_types=1);

namespace App\Core;

final class Router
{
    private array $routes = [];

    public function get(string $path, array $action): void
    {
        $this->add('GET', $path, $action);
    }

    public function post(string $path, array $action): void
    {
        $this->add('POST', $path, $action);
    }

    public function put(string $path, array $action): void
    {
        $this->add('PUT', $path, $action);
    }

    public function delete(string $path, array $action): void
    {
        $this->add('DELETE', $path, $action);
    }

    public function dispatch(string $method, string $uri): void
    {
        foreach ($this->routes[$method] ?? [] as $route) {
            if (preg_match($route['pattern'], $uri, $matches)) {
                array_shift($matches);
                [$controller, $handler] = $route['action'];
                echo (new $controller())->$handler(...$matches);
                return;
            }
        }

        http_response_code(404);
        echo View::render('errors/404', ['title' => 'Pagina no encontrada']);
    }

    private function add(string $method, string $path, array $action): void
    {
        $pattern = '#^' . preg_replace('/\{[a-zA-Z_][a-zA-Z0-9_]*\}/', '([0-9]+)', $path) . '$#';
        $this->routes[$method][] = [
            'pattern' => $pattern,
            'action' => $action,
        ];
    }
}
