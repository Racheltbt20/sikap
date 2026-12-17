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
            'guruList'      => Kelas::guruBelumJadiWali(),
            'daftarTingkat' => Kelas::DAFTAR_TINGKAT,
            'old'           => $old,
            'errors'        => $errors,
        ]);
    }

    // Use case (10): simpan data kelas baru, HANYA Bidang Kesiswaan
    public function tambahKelas(Request $request): void
    {
        Auth::requireRole(['kesiswaan']);

        $tingkat     = trim((string) $request->input('tingkat', ''));
        $namaSisa    = trim((string) $request->input('nama_sisa', ''));
        $waliKelasId = (int) $request->input('wali_id');

        $errors = [];

        if (!in_array($tingkat, Kelas::DAFTAR_TINGKAT, true)) {
            $errors['tingkat'] = 'Tingkat wajib dipilih.';
        }
        if ($namaSisa === '') {
            $errors['nama_sisa'] = 'Nama kelas wajib diisi.';
        }

        $namaKelas = Kelas::gabungTingkat($tingkat, $namaSisa);

        if (empty($errors['tingkat']) && empty($errors['nama_sisa']) && Kelas::isNamaTaken($namaKelas)) {
            $errors['nama_sisa'] = 'Nama kelas sudah terdaftar.';
        }

        if ($waliKelasId <= 0) {
            $errors['wali_id'] = 'Wali kelas wajib dipilih.';
        } else {
            $guruTersedia = array_column(Kelas::guruBelumJadiWali(), 'id');
            if (!in_array($waliKelasId, $guruTersedia, true)) {
                $errors['wali_id'] = 'Guru yang dipilih sudah menjadi wali kelas lain.';
            }
        }

        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old']    = ['tingkat' => $tingkat, 'nama_sisa' => $namaSisa, 'wali_id' => $waliKelasId ?: null];
            Response::redirect('/kelas/tambah');
            return;
        }

        Kelas::tambahKelas($namaKelas, $waliKelasId);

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

        $pisah = Kelas::pisahTingkat($kelas['nama_kelas']);

        Response::view('kelas/edit', [
            'kelas' => [
                'id'        => $kelas['id'],
                'tingkat'   => $pisah['tingkat'],
                'nama_sisa' => $pisah['sisa'],
                'wali_id'   => $kelas['wali_kelas_id'],
                'aktif'     => (int) $kelas['aktif'],
            ],
            'guru'          => $guruTersedia,
            'daftarTingkat' => Kelas::DAFTAR_TINGKAT,
        ]);
    }

    // Use case (11): simpan perubahan data kelas
    // Use case (11): simpan perubahan data kelas, termasuk status aktif
    public function update(Request $request, string $id): void
    {
        Auth::requireRole(['kesiswaan']);

        $kelasLama = Kelas::findById((int) $id);
        if ($kelasLama === null) {
            Response::notFound();
            return;
        }

        $tingkat     = trim((string) $request->input('tingkat', ''));
        $namaSisa    = trim((string) $request->input('nama_sisa', ''));
        $waliKelasId = (int) $request->input('wali_id');
        $aktif       = (string) $request->input('aktif', '0') === '1';

        if (!in_array($tingkat, Kelas::DAFTAR_TINGKAT, true)) {
            Response::withMessage('/kelas', 'error', 'Pilih tingkat dulu.');
            return;
        }
        if ($namaSisa === '') {
            Response::withMessage('/kelas', 'error', 'Nama kelas harus diisi.');
            return;
        }

        $namaKelas = Kelas::gabungTingkat($tingkat, $namaSisa);

        if (Kelas::isNamaTaken($namaKelas, (int) $id)) {
            Response::withMessage('/kelas', 'error', 'Nama kelas sudah dipakai.');
            return;
        }

        $waliBaru = null;

        // Kelas nonaktif otomatis melepas wali kelasnya, supaya guru itu
        // bisa dipilih untuk kelas lain.
        if ($aktif && $waliKelasId > 0) {
            $guruTersedia   = array_column(Kelas::guruBelumJadiWali(), 'id');
            $isWaliKelasIni = (int) $kelasLama['wali_kelas_id'] === $waliKelasId;

            if (!in_array($waliKelasId, $guruTersedia, true) && !$isWaliKelasIni) {
                Response::withMessage('/kelas', 'error', 'Guru ini sudah menjadi wali kelas lain.');
                return;
            }

            $waliBaru = $waliKelasId;
        }

        Kelas::update((int) $id, $namaKelas, $waliBaru, $aktif);

        Response::withMessage('/kelas', 'success', $aktif ? 'Kelas berhasil diperbarui.' : 'Kelas berhasil dinonaktifkan.');
    }
}