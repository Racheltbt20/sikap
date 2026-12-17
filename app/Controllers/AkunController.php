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

        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        Response::view('akun/index', [
            'daftarAkun' => User::all(),
            'pesan'      => $flash['message'] ?? null,
        ]);
    }

    // Use case (15): form tambah akun
    public function create(Request $request): void
    {
        Auth::requireRole(['kesiswaan']);

        $errors = $_SESSION['errors'] ?? [];
        $old    = $_SESSION['old'] ?? [];
        unset($_SESSION['errors'], $_SESSION['old']);

        Response::view('akun/tambah', [
            'old'            => $old,
            'errors'         => $errors,
            'kepsekSudahAda' => User::kepalaSekolahExists(),
        ]);
    }

    // Use case (15): simpan akun baru
    public function tambahAkun(Request $request): void
    {
        Auth::requireRole(['kesiswaan']);

        $nama       = trim((string) $request->input('nama', ''));
        $username   = trim((string) $request->input('username', ''));
        $password   = (string) $request->input('password', '');
        $verifikasi = (string) $request->input('verifikasi', '');
        $role       = (string) $request->input('role', '');

        $rolesValid = ['guru', 'kesiswaan', 'kepala_sekolah'];
        $errors     = [];

        if ($nama === '') {
            $errors['nama'] = 'Nama wajib diisi.';
        }

        if ($username === '') {
            $errors['username'] = 'Username wajib diisi.';
        } elseif (User::isUsernameTaken($username)) {
            // Sesuai alur alternatif use case (15): username sudah terdaftar
            $errors['username'] = 'Username sudah terdaftar.';
        }

        if ($password === '') {
            $errors['password'] = 'Password wajib diisi.';
        } elseif (strlen($password) < 8) {
            $errors['password'] = 'Password minimal 8 karakter.';
        }

        if ($password !== '' && $verifikasi === '') {
            $errors['verifikasi'] = 'Verifikasi password wajib diisi.';
        } elseif ($password !== '' && $password !== $verifikasi) {
            // Sesuai alur alternatif use case (15): password dan verifikasi tidak sama
            $errors['verifikasi'] = 'Verifikasi password tidak sama.';
        }

        if ($role === '' || !in_array($role, $rolesValid, true)) {
            $errors['role'] = 'Role wajib dipilih.';
        } elseif ($role === 'kepala_sekolah' && User::kepalaSekolahExists()) {
            // Cegah lebih dari satu akun Kepala Sekolah
            $errors['role'] = 'Sudah ada akun dengan role Kepala Sekolah.';
        }

        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old']    = ['nama' => $nama, 'username' => $username, 'role' => $role];
            Response::redirect('/akun/tambah');
            return;
        }

        User::tambahAkun($nama, $username, $password, $role);

        Response::withMessage('/akun', 'success', 'Akun berhasil dibuat.');
    }

    // Form edit akun
    public function edit(Request $request, string $id): void
    {
        Auth::requireRole(['kesiswaan']);

        $akun = User::findById((int) $id);
        if ($akun === null) {
            Response::notFound();
            return;
        }

        Response::view('akun/edit', [
            'akun'           => $akun,
            'kepsekSudahAda' => User::kepalaSekolahExists((int) $id),
        ]);
    }

    // Use case (16): simpan perubahan akun
    public function update(Request $request, string $id): void
    {
        Auth::requireRole(['kesiswaan']);

        $akunLama = User::findById((int) $id);
        if ($akunLama === null) {
            Response::notFound();
            return;
        }

        $nama       = trim((string) $request->input('nama', ''));
        $username   = trim((string) $request->input('username', ''));
        $role       = (string) $request->input('role', '');
        $password   = (string) $request->input('password', '');   // boleh kosong = tidak diubah
        $verifikasi = (string) $request->input('verifikasi', '');

        $rolesValid = ['guru', 'kesiswaan', 'kepala_sekolah'];

        if ($nama === '' || $username === '' || $role === '') {
            Response::withMessage('/akun', 'error', 'Nama, username, dan role wajib diisi.');
            return;
        }

        if (!in_array($role, $rolesValid, true)) {
            Response::withMessage('/akun', 'error', 'Role tidak valid.');
            return;
        }

        if ($role === 'kepala_sekolah' && User::kepalaSekolahExists((int) $id)) {
            Response::withMessage('/akun', 'error', 'Sudah ada akun dengan role Kepala Sekolah.');
            return;
        }

        if (User::isUsernameTaken($username, (int) $id)) {
            Response::withMessage('/akun', 'error', 'Username sudah digunakan pengguna lain.');
            return;
        }

        if ($password !== '') {
            if (strlen($password) < 8) {
                Response::withMessage('/akun', 'error', 'Password baru minimal 8 karakter.');
                return;
            }
            if ($password !== $verifikasi) {
                Response::withMessage('/akun', 'error', 'Verifikasi password tidak sama.');
                return;
            }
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

        // Mencegah user Kesiswaan menghapus akunnya sendiri yang sedang login
        if ((int) $id === Auth::id()) {
            Response::withMessage('/akun', 'error', 'Anda tidak dapat menghapus akun Anda sendiri.');
            return;
        }

        User::delete((int) $id);

        Response::withMessage('/akun', 'success', 'Akun berhasil dihapus.');
    }
}