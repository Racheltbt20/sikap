<?php
// app/Controllers/AkunController.php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Request;
use App\Core\Response;
use App\Models\User;

class AkunController
{
    public function index(Request $request): void
    {
        Auth::requireRole(['kesiswaan']);

        $daftarAkun = User::all();

        Response::view('akun/index', [
            'daftarAkun' => $daftarAkun,
        ]);
    }

    // Use case (15): tambah akun
    public function store(Request $request): void
    {
        Auth::requireRole(['kesiswaan']);

        $nama           = trim((string) $request->input('nama', ''));
        $username       = trim((string) $request->input('username', ''));
        $password       = (string) $request->input('password', '');
        $passwordVerify = (string) $request->input('password_verify', '');
        $role           = (string) $request->input('role', '');

        $rolesValid = ['guru', 'kesiswaan', 'kepala_sekolah'];

        if ($nama === '' || $username === '' || $password === '' || $passwordVerify === '' || $role === '') {
            Response::withMessage('/akun', 'error', 'Semua field wajib diisi.');
            return;
        }

        if (!in_array($role, $rolesValid, true)) {
            Response::withMessage('/akun', 'error', 'Role tidak valid.');
            return;
        }

        // Sesuai alur alternatif use case (15): password dan verifikasi tidak sama
        if ($password !== $passwordVerify) {
            Response::withMessage('/akun', 'error', 'Password dan verifikasi password tidak sama.');
            return;
        }

        if (strlen($password) < 8) {
            Response::withMessage('/akun', 'error', 'Password minimal 8 karakter.');
            return;
        }

        // Sesuai alur alternatif use case (15): username sudah terdaftar
        if (User::isUsernameTaken($username)) {
            Response::withMessage('/akun', 'error', 'Username sudah terdaftar.');
            return;
        }

        User::create($nama, $username, $password, $role);

        Response::withMessage('/akun', 'success', 'Akun berhasil dibuat.');
    }

    // Use case (16): edit akun
    public function update(Request $request, string $id): void
    {
        Auth::requireRole(['kesiswaan']);

        $akunLama = User::findById((int) $id);
        if ($akunLama === null) {
            Response::notFound();
            return;
        }

        $nama     = trim((string) $request->input('nama', ''));
        $username = trim((string) $request->input('username', ''));
        $role     = (string) $request->input('role', '');
        $password = (string) $request->input('password', ''); // boleh kosong = tidak diubah

        $rolesValid = ['guru', 'kesiswaan', 'kepala_sekolah'];

        if ($nama === '' || $username === '' || $role === '') {
            Response::withMessage("/akun", 'error', 'Nama, username, dan role wajib diisi.');
            return;
        }

        if (!in_array($role, $rolesValid, true)) {
            Response::withMessage('/akun', 'error', 'Role tidak valid.');
            return;
        }

        if (User::isUsernameTaken($username, (int) $id)) {
            Response::withMessage('/akun', 'error', 'Username sudah digunakan pengguna lain.');
            return;
        }

        // Kalau password diisi, validasi dulu sebelum diteruskan ke Model
        if ($password !== '' && strlen($password) < 8) {
            Response::withMessage('/akun', 'error', 'Password baru minimal 8 karakter.');
            return;
        }

        User::update((int) $id, $nama, $username, $role, $password !== '' ? $password : null);

        Response::withMessage('/akun', 'success', 'Akun berhasil diperbarui.');
    }

    // Use case (17): hapus akun
    public function destroy(Request $request, string $id): void
    {
        Auth::requireRole(['kesiswaan']);

        $akun = User::findById((int) $id);
        if ($akun === null) {
            Response::notFound();
            return;
        }

        // Mencegah user Kesiswaan menghapus akunnya sendiri yang sedang login -
        // kalau itu terjadi, dia langsung ke-logout paksa di tengah sesi
        // dan sistem jadi aneh (masih "login" tapi akunnya udah nggak ada di DB)
        if ((int) $id === Auth::id()) {
            Response::withMessage('/akun', 'error', 'Anda tidak dapat menghapus akun Anda sendiri.');
            return;
        }

        // Kalau akun ini adalah wali kelas suatu kelas, FK wali_kelas_id otomatis
        // di-SET NULL oleh database (lihat schema.sql), kelasnya tetap ada tapi jadi tanpa wali
        User::delete((int) $id);

        Response::withMessage('/akun', 'success', 'Akun berhasil dihapus.');
    }
}