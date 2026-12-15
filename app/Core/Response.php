<?php
// app/Core/Response.php

namespace App\Core;

class Response
{
    public static function redirect(string $path): void
    {
        header('Location: ' . $path);
        exit;
    }

    // Render view sederhana: isolasi scope biar variabel di View nggak bocor ke mana-mana
    public static function view(string $viewPath, array $data = []): void
    {
        extract($data);

        // Helper global (e(), tgl_indo(), dst) tersedia otomatis di semua View,
        // nggak perlu di-require manual satu-satu di tiap file View.
        require_once __DIR__ . '/../Views/helpers.php';

        $fullPath = __DIR__ . '/../Views/' . $viewPath . '.php';

        if (!file_exists($fullPath)) {
            http_response_code(500);
            die("View tidak ditemukan: {$viewPath}");
        }

        require $fullPath;
    }

    // Dipakai buat nyimpen pesan notifikasi sebelum redirect (flash message)
    public static function withMessage(string $path, string $type, string $message): void
    {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
        $_SESSION['flash_tipe'] = $type;
        self::redirect($path);
    }

    public static function notFound(): void
    {
        http_response_code(404);
        die('404 - Halaman tidak ditemukan');
    }

    public static function forbidden(): void
    {
        http_response_code(403);
        die('403 - Anda tidak memiliki akses ke halaman ini');
    }
}