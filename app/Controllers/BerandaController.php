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

        $pelanggaranTerbaru = Pelanggaran::terbaru(5);

        Response::view('beranda/index', [
            'pelanggaranTerbaru' => $pelanggaranTerbaru,
        ]);
    }
}