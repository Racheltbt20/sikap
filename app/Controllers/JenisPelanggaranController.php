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

        $daftarJenisPelanggaran = JenisPelanggaran::all();
        $daftarKategori         = JenisPelanggaran::daftarKategori();

        Response::view('jenis-pelanggaran/index', [
            'daftarJenisPelanggaran' => $daftarJenisPelanggaran,
            'daftarKategori'         => $daftarKategori,
        ]);
    }

    // Use case (18): tambah jenis pelanggaran
    public function store(Request $request): void
    {
        Auth::requireRole(['kesiswaan']);

        $kategoriInput = trim((string) $request->input('nama_kategori', ''));
        $namaInput     = trim((string) $request->input('nama_pelanggaran', ''));
        $poin          = (float) $request->input('poin_pelanggaran', 0);

        if ($kategoriInput === '' || $namaInput === '' || $poin <= 0) {
            Response::withMessage('/jenis-pelanggaran', 'error', 'Semua field wajib diisi.');
            return;
        }

        // Normalisasi: cocokkan ke kategori yang sudah ada (case-insensitive) biar
        // "Kedisiplinan" dan "kedisiplinan" dianggap kategori yang sama, bukan dua kategori beda
        $kategori = $this->normalisasiKategori($kategoriInput);

        // Sesuai alur alternatif use case (18): nama pelanggaran sudah terdaftar pada kategori tsb
        if (JenisPelanggaran::isNamaTaken($kategori, $namaInput)) {
            Response::withMessage('/jenis-pelanggaran', 'error', 'Nama pelanggaran sudah terdaftar pada kategori ini.');
            return;
        }

        JenisPelanggaran::create($kategori, $namaInput, $poin);

        Response::withMessage('/jenis-pelanggaran', 'success', 'Jenis pelanggaran berhasil ditambahkan.');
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

        $kategoriInput = trim((string) $request->input('nama_kategori', ''));
        $namaInput     = trim((string) $request->input('nama_pelanggaran', ''));
        $poin          = (float) $request->input('poin_pelanggaran', 0);

        if ($kategoriInput === '' || $namaInput === '' || $poin <= 0) {
            Response::withMessage('/jenis-pelanggaran', 'error', 'Semua field wajib diisi.');
            return;
        }

        $kategori = $this->normalisasiKategori($kategoriInput);

        if (JenisPelanggaran::isNamaTaken($kategori, $namaInput, (int) $id)) {
            Response::withMessage('/jenis-pelanggaran', 'error', 'Nama pelanggaran sudah digunakan pada kategori ini.');
            return;
        }

        JenisPelanggaran::update((int) $id, $kategori, $namaInput, $poin);

        Response::withMessage('/jenis-pelanggaran', 'success', 'Jenis pelanggaran berhasil diperbarui.');
    }

    // Use case (20), tingkat pertama: cek apakah sudah dipakai, sebelum tampilkan dialog konfirmasi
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

    // Use case (20), tingkat kedua: eksekusi hapus setelah dikonfirmasi
    public function destroy(Request $request, string $id): void
    {
        Auth::requireRole(['kesiswaan']);

        $jenisPelanggaran = JenisPelanggaran::findById((int) $id);
        if ($jenisPelanggaran === null) {
            Response::notFound();
            return;
        }

        // Dicek ULANG di sini, jangan cuma percaya hasil cekPenggunaan() tadi -
        // soalnya antara user buka dialog konfirmasi dan klik tombol hapus,
        // bisa aja ada pencatatan pelanggaran baru masuk duluan pakai jenis ini
        // (race condition). FK ON DELETE RESTRICT di schema jadi lapisan proteksi
        // terakhir kalau sampai pengecekan ini lolos tapi datanya berubah di detik terakhir.
        if (JenisPelanggaran::sedangDipakai((int) $id)) {
            Response::withMessage('/jenis-pelanggaran', 'error', 'Jenis pelanggaran ini sudah pernah digunakan dan tidak dapat dihapus.');
            return;
        }

        JenisPelanggaran::delete((int) $id);

        Response::withMessage('/jenis-pelanggaran', 'success', 'Jenis pelanggaran berhasil dihapus.');
    }

    // Cocokkan kategori input ke kategori yang sudah ada, case-insensitive.
    // Kalau cocok, pakai ejaan yang SUDAH tersimpan (bukan ejaan baru dari user),
    // biar konsisten. Kalau tidak ada yang cocok, berarti ini kategori baru.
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