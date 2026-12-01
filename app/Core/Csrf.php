<?php
// app/Core/Csrf.php

namespace App\Core;

class Csrf
{
    public static function token(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    // Dipanggil di View, di dalam <form>, buat nyisipin hidden input
    public static function field(): string
    {
        return '<input type="hidden" name="_csrf" value="' . htmlspecialchars(self::token(), ENT_QUOTES) . '">';
    }

    public static function verify(?string $token): bool
    {
        if (empty($_SESSION['csrf_token']) || !is_string($token)) {
            return false;
        }
        // hash_equals biar nggak kena timing attack pas bandingin string
        return hash_equals($_SESSION['csrf_token'], $token);
    }
}