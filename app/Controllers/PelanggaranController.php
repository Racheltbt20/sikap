<?php
// app/Controllers/PelanggaranController.php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Request;
use App\Core\Response;
use App\Models\Pelanggaran;
use App\Models\JenisPelanggaran;
use App\Models\Siswa;
use App\Models\AkumulasiPoin;

class PelanggaranController
{
    // Use case (2a): lihat riwayat pelanggaran seluruh siswa
    public function index(Request $request): void
    {
        Auth::requireRole(['kesiswaan', 'guru', 'kepala_sekolah']);

        $page = max(1, (int) $request->input('page', 1));

        $hasil = Pelanggaran::paginate($page, 20);

        Response::view('pelanggaran/index', [
            'daftarPelanggaran' => $hasil['data'],
            'currentPage'       => $hasil['page'],
            'totalPages'        => $hasil['totalPages'],
            'totalData'         => $hasil['total'],
        ]);
    }

    // Use case (2b): lihat riwayat pelanggaran per siswa
    // (dipanggil dari tab "Riwayat Pelanggaran" di halaman detail siswa)
    public function riwayatSiswa(Request $request, string $idSiswa): void
    {
        Auth::requireRole(['kesiswaan', 'guru', 'kepala_sekolah']);

        $siswa = Siswa::findById((int) $idSiswa);
        if ($siswa === null) {
            Response::notFound();
            return;
        }

        $riwayat = Pelanggaran::bySiswa((int) $idSiswa);

        Response::view('pelanggaran/riwayat-siswa', [
            'siswa'   => $siswa,
            'riwayat' => $riwayat,
        ]);
    }

    public function show(Request $request, string $id): void
    {
        Auth::requireRole(['kesiswaan', 'guru', 'kepala_sekolah']);

        $pelanggaran = Pelanggaran::findById((int) $id);

        if ($pelanggaran === null) {
            Response::notFound();
            return;
        }

        Response::view('pelanggaran/show', [
            'pelanggaran' => $pelanggaran,
        ]);
    }

    // Use case (3): catat pelanggaran siswa, hanya Bidang Kesiswaan & Guru
    public function store(Request $request): void
    {
        Auth::requireRole(['kesiswaan', 'guru', 'kepala_sekolah']);

        $siswaId           = (int) $request->input('siswa_id');
        $jenisPelanggaranId = (int) $request->input('jenis_pelanggaran_id');
        $tanggal           = trim((string) $request->input('tanggal', ''));
        $fotoBukti         = $request->file('foto_bukti');

        // Validasi field wajib (sesuai alur alternatif use case 3: field belum lengkap)
        if ($siswaId <= 0 || $jenisPelanggaranId <= 0 || $tanggal === '') {
            Response::withMessage('/pelanggaran', 'error', 'Semua field wajib diisi.');
            return;
        }

        $siswa = Siswa::findById($siswaId);
        if ($siswa === null) {
            Response::withMessage('/pelanggaran', 'error', 'Data siswa tidak ditemukan.');
            return;
        }

        $jenisPelanggaran = JenisPelanggaran::findById($jenisPelanggaranId);
        if ($jenisPelanggaran === null) {
            Response::withMessage('/pelanggaran', 'error', 'Jenis pelanggaran tidak ditemukan.');
            return;
        }

        // Foto bukti bersifat opsional, tapi kalau diisi harus divalidasi tipe & ukurannya
        $fotoFileName = null;
        if ($fotoBukti !== null && $fotoBukti['error'] !== UPLOAD_ERR_NO_FILE) {
            $fotoFileName = $this->simpanFotoBukti($fotoBukti);
            if ($fotoFileName === null) {
                Response::withMessage('/pelanggaran', 'error', 'Foto bukti harus berformat JPG/PNG dan maksimal 2MB.');
                return;
            }
        }

        $pelanggaranId = Pelanggaran::create(
            $siswaId,
            (int) Auth::id(),
            $jenisPelanggaranId,
            (float) $jenisPelanggaran['poin_pelanggaran'],
            $tanggal,
            $fotoFileName
        );

        // Sesuai use case (3): setelah simpan, hitung ulang akumulasi poin siswa
        AkumulasiPoin::tambahPoin($siswaId, (float) $jenisPelanggaran['poin_pelanggaran']);

        Response::withMessage('/pelanggaran', 'success', 'Pelanggaran berhasil dicatat.');
    }

    // Validasi & pindahkan file upload. Return nama file yang disimpan, atau null kalau invalid.
    private function simpanFotoBukti(array $file): ?string
    {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        $allowedTypes = ['image/jpeg', 'image/png'];
        $maxSize      = 2 * 1024 * 1024; // 2MB

        $mimeType = mime_content_type($file['tmp_name']);
        if (!in_array($mimeType, $allowedTypes, true)) {
            return null;
        }

        if ($file['size'] > $maxSize) {
            return null;
        }

        $extension = $mimeType === 'image/png' ? 'png' : 'jpg';
        $fileName  = uniqid('bukti_', true) . '.' . $extension;
        $destination = __DIR__ . '/../../public/uploads/bukti/' . $fileName;

        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            return null;
        }

        return $fileName;
    }
}