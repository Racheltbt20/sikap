<?php
// app/Core/Auth.php

namespace App\Core;

class Auth
{
    public static function check(): bool
    {
        return isset($_SESSION['user_id']);
    }

    public static function id(): ?int
    {
        return $_SESSION['user_id'] ?? null;
    }

    public static function role(): ?string
    {
        return $_SESSION['user_role'] ?? null;
    }

    public static function login(int $userId, string $role, string $nama): void
    {
        // Regenerasi session ID tiap login, mencegah session fixation attack
        session_regenerate_id(true);
        $_SESSION['user_id']   = $userId;
        $_SESSION['user_role'] = $role;
        $_SESSION['user_nama'] = $nama;
    }

    public static function logout(): void
    {
        $_SESSION = [];
        session_destroy();
    }

    // Dipanggil di awal Controller yang butuh login
    public static function requireLogin(): void
    {
        if (!self::check()) {
            Response::redirect('/login');
        }
    }

    // Dipanggil di Controller yang cuma boleh diakses role tertentu
    // Contoh: Auth::requireRole(['kesiswaan']);
    public static function requireRole(array $allowedRoles): void
    {
        self::requireLogin();
        if (!in_array(self::role(), $allowedRoles, true)) {
            Response::forbidden();
        }
    }
}