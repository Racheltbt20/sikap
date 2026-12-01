<?php
// app/Controllers/JenisPenebusanController.php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Request;
use App\Core\Response;
use App\Models\JenisPenebusan;

class JenisPenebusanController
{
    public function index(Request $request): void
    {
        Auth::requireRole(['kesiswaan']);

        $daftarJenisPenebusan = JenisPenebusan::all();

        Response::view('jenis-penebusan/index', [
            'daftarJenisPenebusan' => $daftarJenisPenebusan,
        ]);
    }

    // Use case (21): tambah jenis penebusan
    public function store(Request $request): void
    {
        Auth::requireRole(['kesiswaan']);

        $namaTugas = trim((string) $request->input('nama_tugas', ''));
        $poin      = (float) $request->input('poin_penebusan', 0);

        if ($namaTugas === '' || $poin <= 0) {
            Response::withMessage('/jenis-penebusan', 'error', 'Semua field wajib diisi.');
            return;
        }

        // Sesuai alur alternatif use case (21): nama penebusan sudah terdaftar
        if (JenisPenebusan::isNamaTaken($namaTugas)) {
            Response::withMessage('/jenis-penebusan', 'error', 'Nama penebusan sudah terdaftar.');
            return;
        }

        JenisPenebusan::create($namaTugas, $poin);

        Response::withMessage('/jenis-penebusan', 'success', 'Jenis penebusan berhasil ditambahkan.');
    }

    // Use case (22): edit jenis penebusan
    public function update(Request $request, string $id): void
    {
        Auth::requireRole(['kesiswaan']);

        $dataLama = JenisPenebusan::findById((int) $id);
        if ($dataLama === null) {
            Response::notFound();
            return;
        }

        $namaTugas = trim((string) $request->input('nama_tugas', ''));
        $poin      = (float) $request->input('poin_penebusan', 0);

        if ($namaTugas === '' || $poin <= 0) {
            Response::withMessage('/jenis-penebusan', 'error', 'Semua field wajib diisi (poin harus lebih dari 0).');
            return;
        }

        if (JenisPenebusan::isNamaTaken($namaTugas, (int) $id)) {
            Response::withMessage('/jenis-penebusan', 'error', 'Nama penebusan sudah digunakan jenis penebusan lain.');
            return;
        }

        JenisPenebusan::update((int) $id, $namaTugas, $poin);

        Response::withMessage('/jenis-penebusan', 'success', 'Jenis penebusan berhasil diperbarui.');
    }
}