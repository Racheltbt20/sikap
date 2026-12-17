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

        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        $daftarJenisPenebusan = array_map(fn($j) => [
            'id'   => $j['id'],
            'nama' => $j['nama_tugas'],
            'poin' => (float) $j['poin_penebusan'],
        ], JenisPenebusan::all());

        Response::view('jenis-penebusan/index', [
            'penebusan' => $daftarJenisPenebusan,
            'pesan'     => $flash['message'] ?? null,
        ]);
    }

    // Form tambah jenis penebusan
    public function create(Request $request): void
    {
        Auth::requireRole(['kesiswaan']);

        $errors = $_SESSION['errors'] ?? [];
        $old    = $_SESSION['old'] ?? [];
        unset($_SESSION['errors'], $_SESSION['old']);

        Response::view('jenis-penebusan/tambah', [
            'old'    => $old,
            'errors' => $errors,
        ]);
    }

    // Use case (21): tambah jenis penebusan
    public function tambahJenisPen(Request $request): void
    {
        Auth::requireRole(['kesiswaan']);

        $namaTugas = trim((string) $request->input('nama', ''));
        $poin      = (float) $request->input('poin', 0);

        $errors = [];

        if ($namaTugas === '') {
            $errors['nama'] = 'Nama penebusan wajib diisi.';
        }
        if ($poin <= 0) {
            $errors['poin'] = 'Poin wajib diisi (lebih dari 0).';
        }

        // Sesuai alur alternatif use case (21): nama penebusan sudah terdaftar
        if (empty($errors) && JenisPenebusan::isNamaTaken($namaTugas)) {
            $errors['nama'] = 'Nama penebusan sudah terdaftar.';
        }

        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old']    = ['nama' => $namaTugas, 'poin' => $poin ?: null];
            Response::redirect('/jenis-penebusan/tambah');
            return;
        }

        JenisPenebusan::tambahJenisPen($namaTugas, $poin);

        Response::withMessage('/jenis-penebusan', 'success', 'Jenis penebusan berhasil ditambahkan.');
    }

    // Form edit jenis penebusan
    public function edit(Request $request, string $id): void
    {
        Auth::requireRole(['kesiswaan']);

        $jenisPenebusan = JenisPenebusan::findById((int) $id);
        if ($jenisPenebusan === null) {
            Response::notFound();
            return;
        }

        $errors = $_SESSION['errors'] ?? [];
        $old    = $_SESSION['old'] ?? [];
        unset($_SESSION['errors'], $_SESSION['old']);

        Response::view('jenis-penebusan/edit', [
            'penebusan' => [
                'id'   => $jenisPenebusan['id'],
                'nama' => $old['nama'] ?? $jenisPenebusan['nama_tugas'],
                'poin' => $old['poin'] ?? $jenisPenebusan['poin_penebusan'],
            ],
            'errors' => $errors,
        ]);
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

        $namaTugas = trim((string) $request->input('nama', ''));
        $poin      = (float) $request->input('poin', 0);

        $errors = [];

        if ($namaTugas === '') {
            $errors['nama'] = 'Nama penebusan wajib diisi.';
        }
        if ($poin <= 0) {
            $errors['poin'] = 'Poin wajib diisi (lebih dari 0).';
        }

        if (empty($errors) && JenisPenebusan::isNamaTaken($namaTugas, (int) $id)) {
            $errors['nama'] = 'Nama penebusan sudah digunakan jenis penebusan lain.';
        }

        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old']    = ['nama' => $namaTugas, 'poin' => $poin ?: null];
            Response::redirect("/jenis-penebusan/{$id}/edit");
            return;
        }

        JenisPenebusan::update((int) $id, $namaTugas, $poin);

        Response::withMessage('/jenis-penebusan', 'success', 'Jenis penebusan berhasil diperbarui.');
    }
}