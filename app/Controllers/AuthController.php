<?php
// app/Controllers/AuthController.php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Request;
use App\Core\Response;
use App\Models\User;

class AuthController
{
    public function root(Request $request): void
    {
        // Path "/" itu sendiri bukan halaman, cuma gerbang:
        // kalau udah login langsung ke dashboard masing-masing,
        // kalau belum ya ke halaman login.
        if (Auth::check()) {
            Response::redirect($this->dashboardPathFor(Auth::role()));
            return;
        }

        Response::redirect('/login');
    }

    public function showLoginForm(Request $request): void
    {
        // Kalau udah login, jangan biarin balik ke halaman login lagi
        if (Auth::check()) {
            Response::redirect($this->dashboardPathFor(Auth::role()));
            return;
        }

        Response::view('auth/login');
    }

    public function login(Request $request): void
    {
        $username = trim((string) $request->input('username', ''));
        $password = (string) $request->input('password', '');

        // Validasi dasar dulu sebelum sempet nyentuh database
        if ($username === '' || $password === '') {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Username dan password wajib diisi.'];
            $_SESSION['old']   = ['username' => $username];
            Response::redirect('/login');
            return;
        }

        $user = User::verifyCredentials($username, $password);

        if ($user === null) {
            // Sesuai keterangan sequence diagram (1): pesan error generik,
            // nggak dibedain "username salah" vs "password salah" - mencegah
            // orang iseng nebak-nebak username yang valid.
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Username atau password salah.'];
            $_SESSION['old']   = ['username' => $username];
            Response::redirect('/login');
            return;
        }

        Auth::login((int) $user['id'], $user['role'], $user['nama']);

        Response::redirect($this->dashboardPathFor($user['role']));
    }

    public function logout(Request $request): void
    {
        Auth::logout();
        Response::withMessage('/login', 'success', 'Anda telah log out');
    }

    // Tiap role diarahkan ke dashboard masing-masing.
    // Untuk sekarang semua path ini masih "placeholder" karena View/route dashboard
    // belum kita tentuin - nanti disesuaikan begitu mockup-nya ada.
    private function dashboardPathFor(string $role): string
    {
        return match ($role) {
            'kesiswaan', 'guru', 'kepala_sekolah' => '/beranda',
            default                               => '/login',
        };
    }
}