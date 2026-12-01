<?php
// app/Core/Database.php

namespace App\Core;

use PDO;
use PDOException;

class Database
{
    private static ?PDO $instance = null;

    // Private constructor biar nggak bisa di-instansiasi langsung (pure singleton)
    private function __construct()
    {
    }

    public static function getConnection(): PDO
    {
        if (self::$instance === null) {
            $config = require __DIR__ . '/../../config/database.php';

            $dsn = sprintf(
                'mysql:host=%s;dbname=%s;charset=%s',
                $config['host'],
                $config['name'],
                $config['charset']
            );

            try {
                self::$instance = new PDO($dsn, $config['user'], $config['pass'], [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]);
            } catch (PDOException $e) {
                // Jangan tampilkan detail error asli ke user (bisa bocorin info koneksi),
                // cukup log dan tampilkan pesan generik.
                error_log('Database connection failed: ' . $e->getMessage());
                http_response_code(500);
                die('Terjadi kesalahan pada server. Silakan coba lagi nanti.');
            }
        }

        return self::$instance;
    }

    // Cegah object ini di-clone atau di-unserialize, biar singleton-nya beneran "satu"
    private function __clone()
    {
    }

    public function __wakeup()
    {
        throw new \Exception('Cannot unserialize singleton');
    }
}