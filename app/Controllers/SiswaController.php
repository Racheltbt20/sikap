<?php
// app/Controllers/SiswaController.php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Request;
use App\Core\Response;
use App\Models\Siswa;
use App\Models\Kelas;

class SiswaController
{
    // Dipakai use case (9) Lihat Data Siswa, (12)/(13)/(14) sebagai titik masuk
    // sebelum pilih siswa yang mau ditambah/diubah/dihapus
    public function indexByKelas(Request $request, string $idKelas): void
    {
        Auth::requireRole(['kesiswaan', 'guru', 'kepala_sekolah']);

        $kelas = Kelas::findById((int) $idKelas);
        if ($kelas === null) {
            Response::notFound();
            return;
        }

        $daftarSiswa = Siswa::byKelas((int) $idKelas);

        Response::view('siswa/index', [
            'kelas'       => $kelas,
            'daftarSiswa' => $daftarSiswa,
        ]);
    }

    public function pilihKelas(Request $request): void
    {
        Auth::requireRole(['kesiswaan', 'guru']);

        $daftarKelas = Kelas::all();

        Response::view('siswa/pilih-kelas', [
            'daftarKelas' => $daftarKelas,
        ]);
    }

    public function show(Request $request, string $id): void
    {
        Auth::requireRole(['kesiswaan', 'guru', 'kepala_sekolah']);

        $siswa = Siswa::findById((int) $id);

        if ($siswa === null) {
            Response::notFound();
            return;
        }

        Response::view('siswa/show', [
            'siswa' => $siswa,
        ]);
    }

    // Use case (12): tambah data siswa - Bidang Kesiswaan maupun Guru
    public function store(Request $request): void
    {
        Auth::requireRole(['kesiswaan', 'guru']);

        $nama     = trim((string) $request->input('nama', ''));
        $kelasId  = (int) $request->input('kelas_id');
        $noAbsen  = (int) $request->input('no_absen');

        if ($nama === '' || $kelasId <= 0 || $noAbsen <= 0) {
            Response::withMessage("/kelas/{$kelasId}/siswa", 'error', 'Semua field wajib diisi.');
            return;
        }

        $kelas = Kelas::findById($kelasId);
        if ($kelas === null) {
            Response::withMessage('/kelas', 'error', 'Kelas tidak ditemukan.');
            return;
        }

        // Sesuai alur alternatif use case (12): nama sudah terdaftar
        if (Siswa::isNamaTaken($nama)) {
            Response::withMessage("/kelas/{$kelasId}/siswa", 'error', 'Nama siswa sudah terdaftar.');
            return;
        }

        // Nomor absen cuma perlu unik DALAM kelas yang sama, bukan unik global
        if (Siswa::isNoAbsenTaken($kelasId, $noAbsen)) {
            Response::withMessage("/kelas/{$kelasId}/siswa", 'error', 'Nomor absen sudah dipakai pada kelas ini.');
            return;
        }

        Siswa::create($nama, $kelasId, $noAbsen);

        Response::withMessage("/kelas/{$kelasId}/siswa", 'success', 'Data siswa berhasil ditambahkan.');
    }

    // Use case (13): edit data siswa
    public function update(Request $request, string $id): void
    {
        Auth::requireRole(['kesiswaan', 'guru']);

        $siswaLama = Siswa::findById((int) $id);
        if ($siswaLama === null) {
            Response::notFound();
            return;
        }

        $nama    = trim((string) $request->input('nama', ''));
        $kelasId = (int) $request->input('kelas_id');
        $noAbsen = (int) $request->input('no_absen');

        if ($nama === '' || $kelasId <= 0 || $noAbsen <= 0) {
            Response::withMessage("/siswa/{$id}", 'error', 'Semua field wajib diisi.');
            return;
        }

        if (Siswa::isNamaTaken($nama, (int) $id)) {
            Response::withMessage("/siswa/{$id}", 'error', 'Nama sudah dipakai siswa lain.');
            return;
        }

        if (Siswa::isNoAbsenTaken($kelasId, $noAbsen, (int) $id)) {
            Response::withMessage("/siswa/{$id}", 'error', 'Nomor absen sudah dipakai pada kelas ini.');
            return;
        }

        Siswa::update((int) $id, $nama, $kelasId, $noAbsen);

        Response::withMessage("/siswa/{$id}", 'success', 'Data siswa berhasil diperbarui.');
    }

    // Use case (14): hapus data siswa
    public function destroy(Request $request, string $id): void
    {
        Auth::requireRole(['kesiswaan', 'guru']);

        $siswa = Siswa::findById((int) $id);
        if ($siswa === null) {
            Response::notFound();
            return;
        }

        $kelasId = (int) $siswa['kelas_id'];

        // ON DELETE CASCADE di schema otomatis bersihin riwayat pelanggaran & penebusan siswa ini
        Siswa::delete((int) $id);

        Response::withMessage("/kelas/{$kelasId}/siswa", 'success', 'Data siswa berhasil dihapus.');
    }
}