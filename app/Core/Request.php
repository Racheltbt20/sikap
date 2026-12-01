<?php
// app/Core/Request.php

namespace App\Core;

class Request
{
    private string $method;
    private string $path;
    private array $query;
    private array $body;

    public function __construct()
    {
        $this->path   = $this->resolvePath();
        $this->query  = $_GET;
        $this->body   = $_POST;
        $this->method = $this->resolveMethod();
    }

    private function resolvePath(): string
    {
        $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
        $path = rtrim($path, '/');
        return $path === '' ? '/' : $path;
    }

    private function resolveMethod(): string
    {
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

        // Method override: form HTML cuma bisa GET/POST,
        // jadi PUT/DELETE "dibungkus" lewat hidden input _method
        if ($method === 'POST' && isset($_POST['_method'])) {
            $override = strtoupper($_POST['_method']);
            if (in_array($override, ['PUT', 'PATCH', 'DELETE'], true)) {
                $method = $override;
            }
        }

        return $method;
    }

    public function method(): string
    {
        return $this->method;
    }

    public function path(): string
    {
        return $this->path;
    }

    // Ambil input dari body (POST) maupun query (GET), dengan default value
    public function input(string $key, $default = null)
    {
        return $this->body[$key] ?? $this->query[$key] ?? $default;
    }

    // Ambil semua input, dipakai misal buat validasi massal
    public function all(): array
    {
        return array_merge($this->query, $this->body);
    }

    public function file(string $key): ?array
    {
        return $_FILES[$key] ?? null;
    }
}