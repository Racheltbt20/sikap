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

        $daftarKelas = Kelas::all();

        Response::view('kelas/index', [
            'daftarKelas' => $daftarKelas,
        ]);
    }

    // Use case (10): tambah data kelas, HANYA Bidang Kesiswaan
    public function store(Request $request): void
    {
        Auth::requireRole(['kesiswaan']);

        $namaKelas   = trim((string) $request->input('nama_kelas', ''));
        $waliKelasId = (int) $request->input('wali_kelas_id');

        if ($namaKelas === '' || $waliKelasId <= 0) {
            Response::withMessage('/kelas', 'error', 'Semua field wajib diisi.');
            return;
        }

        // Sesuai alur alternatif use case (10): nama kelas sudah terdaftar
        if (Kelas::isNamaTaken($namaKelas)) {
            Response::withMessage('/kelas', 'error', 'Nama kelas sudah terdaftar.');
            return;
        }

        // Jaga-jaga kalau user iseng kirim wali_kelas_id yang sebenarnya
        // udah jadi wali kelas lain (misal lewat DevTools, bukan dari dropdown resmi)
        $guruTersedia = array_column(Kelas::guruBelumJadiWali(), 'id');
        if (!in_array($waliKelasId, $guruTersedia, true)) {
            Response::withMessage('/kelas', 'error', 'Guru yang dipilih sudah menjadi wali kelas lain.');
            return;
        }

        Kelas::create($namaKelas, $waliKelasId);

        Response::withMessage('/kelas', 'success', 'Data kelas berhasil ditambahkan.');
    }

    // Use case (11): edit data kelas
    public function update(Request $request, string $id): void
    {
        Auth::requireRole(['kesiswaan']);

        $kelasLama = Kelas::findById((int) $id);
        if ($kelasLama === null) {
            Response::notFound();
            return;
        }

        $namaKelas   = trim((string) $request->input('nama_kelas', ''));
        $waliKelasId = (int) $request->input('wali_kelas_id');

        if ($namaKelas === '' || $waliKelasId <= 0) {
            Response::withMessage('/kelas', 'error', 'Semua field wajib diisi.');
            return;
        }

        if (Kelas::isNamaTaken($namaKelas, (int) $id)) {
            Response::withMessage('/kelas', 'error', 'Nama kelas sudah digunakan kelas lain.');
            return;
        }

        // Guru boleh dipilih lagi kalau dia emang wali kelas INI juga (makanya exclude $id),
        // tapi tetep ditolak kalau sekarang jadi wali kelas LAIN
        $guruTersedia = array_column(Kelas::guruBelumJadiWali(), 'id');
        $isGuruWaliKelasIni = (int) $kelasLama['wali_kelas_id'] === $waliKelasId;

        if (!in_array($waliKelasId, $guruTersedia, true) && !$isGuruWaliKelasIni) {
            Response::withMessage("/kelas", 'error', 'Wali kelas yang dipilih sudah menjadi wali kelas lain.');
            return;
        }

        Kelas::update((int) $id, $namaKelas, $waliKelasId);

        Response::withMessage('/kelas', 'success', 'Data kelas berhasil diperbarui.');
    }
}