<?php
// app/Controllers/JenisPelanggaranController.php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Request;
use App\Core\Response;
use App\Models\JenisPelanggaran;

class JenisPelanggaranController
{
    public function index(Request $request): void
    {
        Auth::requireRole(['kesiswaan']);

        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        $daftarJenisPelanggaran = array_map(fn($j) => [
            'id'       => $j['id'],
            'kategori' => $j['nama_kategori'],
            'nama'     => $j['nama_pelanggaran'],
            'poin'     => (float) $j['poin_pelanggaran'],
        ], JenisPelanggaran::all());

        Response::view('jenis-pelanggaran/index', [
            'jenis' => $daftarJenisPelanggaran,
            'pesan' => $flash['message'] ?? null,
        ]);
    }

    // Form tambah jenis pelanggaran
    public function create(Request $request): void
    {
        Auth::requireRole(['kesiswaan']);

        $errors = $_SESSION['errors'] ?? [];
        $old    = $_SESSION['old'] ?? [];
        unset($_SESSION['errors'], $_SESSION['old']);

        Response::view('jenis-pelanggaran/tambah', [
            'kategoriList' => JenisPelanggaran::daftarKategori(),
            'old'          => $old,
            'errors'       => $errors,
        ]);
    }

    // Use case (18): tambah jenis pelanggaran
    public function tambahJenisPel(Request $request): void
    {
        Auth::requireRole(['kesiswaan']);

        [$kategori, $errors, $old] = $this->validasiInput($request);

        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old']    = $old;
            Response::redirect('/jenis-pelanggaran/tambah');
            return;
        }

        $namaInput = trim((string) $request->input('nama', ''));
        $poin      = (float) $request->input('poin', 0);

        // Sesuai alur alternatif use case (18): nama pelanggaran sudah terdaftar pada kategori tsb
        if (JenisPelanggaran::isNamaTaken($kategori, $namaInput)) {
            $_SESSION['errors'] = ['nama' => 'Nama pelanggaran sudah terdaftar pada kategori ini.'];
            $_SESSION['old']    = $old;
            Response::redirect('/jenis-pelanggaran/tambah');
            return;
        }

        JenisPelanggaran::tambahJenis($kategori, $namaInput, $poin);

        Response::withMessage('/jenis-pelanggaran', 'success', 'Jenis pelanggaran berhasil ditambahkan.');
    }

    // Form edit jenis pelanggaran
    public function edit(Request $request, string $id): void
    {
        Auth::requireRole(['kesiswaan']);

        $jenisPelanggaran = JenisPelanggaran::findById((int) $id);
        if ($jenisPelanggaran === null) {
            Response::notFound();
            return;
        }

        $errors = $_SESSION['errors'] ?? [];
        $old    = $_SESSION['old'] ?? [];
        unset($_SESSION['errors'], $_SESSION['old']);

        Response::view('jenis-pelanggaran/edit', [
            'jenis' => [
                'id'       => $jenisPelanggaran['id'],
                'kategori' => $jenisPelanggaran['nama_kategori'],
                'nama'     => $jenisPelanggaran['nama_pelanggaran'],
                'poin'     => $jenisPelanggaran['poin_pelanggaran'],
            ],
            'kategoriList' => JenisPelanggaran::daftarKategori(),
            'old'          => $old,
            'errors'       => $errors,
        ]);
    }

    // Use case (19): edit jenis pelanggaran
    public function update(Request $request, string $id): void
    {
        Auth::requireRole(['kesiswaan']);

        $dataLama = JenisPelanggaran::findById((int) $id);
        if ($dataLama === null) {
            Response::notFound();
            return;
        }

        [$kategori, $errors, $old] = $this->validasiInput($request);

        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old']    = $old;
            Response::redirect("/jenis-pelanggaran/{$id}/edit");
            return;
        }

        $namaInput = trim((string) $request->input('nama', ''));
        $poin      = (float) $request->input('poin', 0);

        if (JenisPelanggaran::isNamaTaken($kategori, $namaInput, (int) $id)) {
            $_SESSION['errors'] = ['nama' => 'Nama pelanggaran sudah digunakan pada kategori ini.'];
            $_SESSION['old']    = $old;
            Response::redirect("/jenis-pelanggaran/{$id}/edit");
            return;
        }

        JenisPelanggaran::update((int) $id, $kategori, $namaInput, $poin);

        Response::withMessage('/jenis-pelanggaran', 'success', 'Jenis pelanggaran berhasil diperbarui.');
    }

    // Use case (20), tingkat pertama: cek apakah sudah dipakai, sebelum tampilkan dialog konfirmasi
    // Catatan: tidak lagi dipakai oleh flow hapus yang sekarang (lihat destroy()), dibiarkan
    // di sini kalau-kalau masih diperlukan untuk alur lain.
    public function cekPenggunaan(Request $request, string $id): void
    {
        Auth::requireRole(['kesiswaan']);

        $jenisPelanggaran = JenisPelanggaran::findById((int) $id);
        if ($jenisPelanggaran === null) {
            Response::notFound();
            return;
        }

        $sedangDipakai = JenisPelanggaran::sedangDipakai((int) $id);

        Response::view('jenis-pelanggaran/konfirmasi-hapus', [
            'jenisPelanggaran' => $jenisPelanggaran,
            'sedangDipakai'    => $sedangDipakai,
        ]);
    }

    // Use case (20), tingkat kedua: eksekusi hapus setelah dikonfirmasi di bottom sheet
    public function destroy(Request $request, string $id): void
    {
        Auth::requireRole(['kesiswaan']);

        $jenisPelanggaran = JenisPelanggaran::findById((int) $id);
        if ($jenisPelanggaran === null) {
            Response::notFound();
            return;
        }

        // Dicek ULANG di sini, jangan cuma percaya hasil klik di sheet -
        // antara sheet dibuka dan tombol Hapus ditekan, bisa aja ada pencatatan
        // pelanggaran baru masuk duluan pakai jenis ini (race condition).
        // FK ON DELETE RESTRICT di schema jadi lapisan proteksi terakhir.
        if (JenisPelanggaran::sedangDipakai((int) $id)) {
            Response::withMessage('/jenis-pelanggaran', 'error', 'Jenis pelanggaran ini sudah pernah digunakan dan tidak dapat dihapus.');
            return;
        }

        JenisPelanggaran::delete((int) $id);

        Response::withMessage('/jenis-pelanggaran', 'success', 'Jenis pelanggaran berhasil dihapus.');
    }

    // Validasi input form tambah/edit (field-nya sama persis):
    // dropdown kategori yang sudah ada, ATAU "__baru__" + isian kategori_baru.
    // Return: [kategori final (sudah dinormalisasi), errors, old]
    private function validasiInput(Request $request): array
    {
        $kategoriPilihan = trim((string) $request->input('kategori', ''));
        $kategoriBaru    = trim((string) $request->input('kategori_baru', ''));
        $namaInput       = trim((string) $request->input('nama', ''));
        $poin            = (float) $request->input('poin', 0);

        $errors = [];

        if ($kategoriPilihan === '') {
            $errors['kategori'] = 'Kategori wajib dipilih.';
        } elseif ($kategoriPilihan === '__baru__' && $kategoriBaru === '') {
            $errors['kategori_baru'] = 'Nama kategori baru wajib diisi.';
        }

        if ($namaInput === '') {
            $errors['nama'] = 'Nama pelanggaran wajib diisi.';
        }

        if ($poin <= 0) {
            $errors['poin'] = 'Poin wajib diisi (lebih dari 0).';
        }

        $old = [
            'kategori'      => $kategoriPilihan,
            'kategori_baru' => $kategoriBaru,
            'nama'          => $namaInput,
            'poin'          => $poin ?: null,
        ];

        $kategoriInput = $kategoriPilihan === '__baru__' ? $kategoriBaru : $kategoriPilihan;
        $kategori      = $this->normalisasiKategori($kategoriInput);

        return [$kategori, $errors, $old];
    }

    // Cocokkan kategori input ke kategori yang sudah ada, case-insensitive.
    private function normalisasiKategori(string $input): string
    {
        $daftarKategori = JenisPelanggaran::daftarKategori();

        foreach ($daftarKategori as $kategoriAda) {
            if (strcasecmp($kategoriAda, $input) === 0) {
                return $kategoriAda;
            }
        }

        return $input;
    }
}