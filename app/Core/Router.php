<?php
// app/Core/Router.php

namespace App\Core;

class Router
{
    private array $routes = [];

    public function get(string $path, array $handler): void
    {
        $this->routes['GET'][$path] = $handler;
    }

    public function post(string $path, array $handler): void
    {
        $this->routes['POST'][$path] = $handler;
    }

    public function put(string $path, array $handler): void
    {
        $this->routes['PUT'][$path] = $handler;
    }

    public function delete(string $path, array $handler): void
    {
        $this->routes['DELETE'][$path] = $handler;
    }

    public function dispatch(Request $request): void
    {
        $method = $request->method();
        $path   = $request->path();

        // Cek CSRF di satu tempat, buat semua request yang mengubah data.
        // Dicek SEBELUM cari rute, jadi nggak ada Controller yang bisa "lupa" ngecek ini.
        if (in_array($method, ['POST', 'PUT', 'DELETE'], true)) {
            if (!Csrf::verify($request->input('_csrf'))) {
                Response::withMessage('/login', 'error', 'Sesi kamu sudah tidak valid, silakan coba lagi.');
                return;
            }
        }

        foreach ($this->routes[$method] ?? [] as $routePath => $handler) {
            $params = $this->match($routePath, $path);
            if ($params !== null) {
                [$controllerClass, $methodName] = $handler;
                $controller = new $controllerClass();
                call_user_func_array([$controller, $methodName], [$request, ...$params]);
                return;
            }
        }

        Response::notFound();
    }

    private function match(string $routePath, string $actualPath): ?array
    {
        $routeParts  = explode('/', trim($routePath, '/'));
        $actualParts = explode('/', trim($actualPath, '/'));

        if (count($routeParts) !== count($actualParts)) {
            return null;
        }

        $params = [];

        foreach ($routeParts as $i => $part) {
            if (str_starts_with($part, '{') && str_ends_with($part, '}')) {
                $params[] = $actualParts[$i];
            } elseif ($part !== $actualParts[$i]) {
                return null;
            }
        }

        return $params;
    }
}