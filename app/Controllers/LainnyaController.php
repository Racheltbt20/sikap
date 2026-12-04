<?php
// app/Controllers/LainnyaController.php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Request;
use App\Core\Response;

class LainnyaController
{
    public function index(Request $request): void
    {
        Auth::requireRole(['kesiswaan', 'guru', 'kepala_sekolah']);

        $role = Auth::role();

        // Sama kayak Beranda: tiap role punya View menu sendiri.
        // Guru & Kepala Sekolah nyusul begitu desainnya ada dari temen kamu.
        $viewPerRole = [
            'kesiswaan' => 'lainnya/kesiswaan',
            'guru'      => 'lainnya/guru',
            'kepala_sekolah' => 'lainnya/kepala-sekolah',
        ];

        if (!isset($viewPerRole[$role])) {
            Response::redirect('/beranda');
            return;
        }

        Response::view($viewPerRole[$role]);
    }
}