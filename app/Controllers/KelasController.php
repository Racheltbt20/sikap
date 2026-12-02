<?php
// app/Controllers/KelasController.php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Request;
use App\Core\Response;
use App\Models\Kelas;

class KelasController
{
    // Dibutuhin semua role buat navigasi (misal masuk ke daftar siswa per kelas)
    public function index(Request $request): void
    {
        Auth::requireRole(['kesiswaan', 'guru', 'kepala_sekolah']);

        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        Response::view('kelas/index', [
            'daftarKelas' => Kelas::all(),
            'pesan'       => $flash['message'] ?? null,
        ]);
    }

    // Use case (10): form tambah data kelas, HANYA Bidang Kesiswaan
    public function create(Request $request): void
    {
        Auth::requireRole(['kesiswaan']);

        $errors = $_SESSION['errors'] ?? [];
        $old    = $_SESSION['old'] ?? [];
        unset($_SESSION['errors'], $_SESSION['old']);

        Response::view('kelas/tambah', [
            'guruList' => Kelas::guruBelumJadiWali(),
            'old'      => $old,
            'errors'   => $errors,
        ]);
    }

    // Use case (10): simpan data kelas baru, HANYA Bidang Kesiswaan
    public function store(Request $request): void
    {
        Auth::requireRole(['kesiswaan']);

        $namaKelas   = trim((string) $request->input('nama', ''));
        $waliKelasId = (int) $request->input('wali_id');

        $errors = [];

        if ($namaKelas === '') {
            $errors['nama'] = 'Nama kelas wajib diisi.';
        } elseif (Kelas::isNamaTaken($namaKelas)) {
            // Sesuai alur alternatif use case (10): nama kelas sudah terdaftar
            $errors['nama'] = 'Nama kelas sudah terdaftar.';
        }

        if ($waliKelasId <= 0) {
            $errors['wali_id'] = 'Wali kelas wajib dipilih.';
        } else {
            // Jaga-jaga kalau user iseng kirim wali_id yang sebenarnya
            // udah jadi wali kelas lain (misal lewat DevTools, bukan dari dropdown resmi)
            $guruTersedia = array_column(Kelas::guruBelumJadiWali(), 'id');
            if (!in_array($waliKelasId, $guruTersedia, true)) {
                $errors['wali_id'] = 'Guru yang dipilih sudah menjadi wali kelas lain.';
            }
        }

        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old']    = ['nama' => $namaKelas, 'wali_id' => $waliKelasId ?: null];
            Response::redirect('/kelas/tambah');
            return;
        }

        Kelas::create($namaKelas, $waliKelasId);

        Response::withMessage('/kelas', 'success', 'Data kelas berhasil ditambahkan.');
    }

    // Use case (11): form edit data kelas
    public function edit(Request $request, string $id): void
    {
        Auth::requireRole(['kesiswaan']);

        $kelas = Kelas::findById((int) $id);
        if ($kelas === null) {
            Response::notFound();
            return;
        }

        // Dropdown wali kelas: guru yang belum jadi wali manapun, DITAMBAH
        // wali kelas INI SENDIRI (kalau ada), biar tetep muncul & terpilih di edit.
        $guruTersedia = Kelas::guruBelumJadiWali();
        if ($kelas['wali_kelas_id'] !== null) {
            $sudahAda = array_filter($guruTersedia, fn($g) => (int) $g['id'] === (int) $kelas['wali_kelas_id']);
            if (empty($sudahAda)) {
                array_unshift($guruTersedia, [
                    'id'   => $kelas['wali_kelas_id'],
                    'nama' => $kelas['nama_wali_kelas'],
                ]);
            }
        }

        Response::view('kelas/edit', [
            'kelas' => [
                'id'      => $kelas['id'],
                'nama'    => $kelas['nama_kelas'],
                'wali_id' => $kelas['wali_kelas_id'],
            ],
            'guru' => $guruTersedia,
        ]);
    }

    // Use case (11): simpan perubahan data kelas
    public function update(Request $request, string $id): void
    {
        Auth::requireRole(['kesiswaan']);

        $kelasLama = Kelas::findById((int) $id);
        if ($kelasLama === null) {
            Response::notFound();
            return;
        }

        $namaKelas   = trim((string) $request->input('nama', ''));
        $waliKelasId = (int) $request->input('wali_id'); // 0 berarti "kosongkan wali kelas"

        if ($namaKelas === '') {
            Response::withMessage('/kelas', 'error', 'Nama kelas wajib diisi.');
            return;
        }

        if (Kelas::isNamaTaken($namaKelas, (int) $id)) {
            Response::withMessage('/kelas', 'error', 'Nama kelas sudah digunakan kelas lain.');
            return;
        }

        $waliBaru = null; // default: dikosongkan

        if ($waliKelasId > 0) {
            // Guru/kesiswaan boleh dipilih lagi kalau dia emang wali kelas INI juga
            // (makanya exclude $id), tapi tetep ditolak kalau sekarang jadi wali kelas LAIN
            $guruTersedia = array_column(Kelas::guruBelumJadiWali(), 'id');
            $isWaliKelasIni = (int) $kelasLama['wali_kelas_id'] === $waliKelasId;

            if (!in_array($waliKelasId, $guruTersedia, true) && !$isWaliKelasIni) {
                Response::withMessage('/kelas', 'error', 'Wali kelas yang dipilih sudah menjadi wali kelas lain.');
                return;
            }

            $waliBaru = $waliKelasId;
        }

        Kelas::update((int) $id, $namaKelas, $waliBaru);

        Response::withMessage('/kelas', 'success', 'Data kelas berhasil diperbarui.');
    }
}