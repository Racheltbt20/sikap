<?php
// app/Controllers/BerandaController.php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Request;
use App\Core\Response;
use App\Models\Pelanggaran;

class BerandaController
{
    public function index(Request $request): void
    {
        Auth::requireRole(['kesiswaan', 'guru', 'kepala_sekolah']);

        $role = Auth::role();

        $user = [
            'nama' => $_SESSION['user_nama'],
            'role' => $this->labelRole($role),
        ];

        $pelanggaranTerbaru = Pelanggaran::terbaru(5);

        $viewPerRole = [
            'kesiswaan'      => 'beranda/kesiswaan',
            'guru'           => 'beranda/guru',
            'kepala_sekolah' => 'beranda/kepala-sekolah',
        ];

        Response::view($viewPerRole[$role], [
            'user'        => $user,
            'pelanggaran' => $pelanggaranTerbaru,
        ]);
    }

    private function labelRole(string $role): string
    {
        return match ($role) {
            'kesiswaan'      => 'Kesiswaan',
            'guru'           => 'Guru',
            'kepala_sekolah' => 'Kepala Sekolah',
            default          => $role,
        };
    }
}