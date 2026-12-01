<?php
// app/Controllers/PenebusanController.php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Request;
use App\Core\Response;
use App\Models\Penebusan;
use App\Models\JenisPenebusan;
use App\Models\Siswa;
use App\Models\AkumulasiPoin;

class PenebusanController
{
    // Use case (4a): lihat riwayat penebusan seluruh siswa
    public function index(Request $request): void
    {
        Auth::requireRole(['kesiswaan', 'guru', 'kepala_sekolah']);

        $page  = max(1, (int) $request->input('page', 1));
        $hasil = Penebusan::paginate($page, 20);

        Response::view('penebusan/index', [
            'daftarPenebusan' => $hasil['data'],
            'currentPage'     => $hasil['page'],
            'totalPages'      => $hasil['totalPages'],
            'totalData'       => $hasil['total'],
        ]);
    }

    // Use case (4b): lihat riwayat penebusan per siswa
    public function riwayatSiswa(Request $request, string $id): void
    {
        Auth::requireRole(['kesiswaan', 'guru', 'kepala_sekolah']);

        $siswa = Siswa::findById((int) $id);
        if ($siswa === null) {
            Response::notFound();
            return;
        }

        $riwayat = Penebusan::bySiswa((int) $id);

        Response::view('penebusan/riwayat-siswa', [
            'siswa'   => $siswa,
            'riwayat' => $riwayat,
        ]);
    }

    // Use case (5): catat penebusan poin, HANYA Bidang Kesiswaan
    public function store(Request $request): void
    {
        Auth::requireRole(['kesiswaan']);

        $siswaId          = (int) $request->input('siswa_id');
        $jenisPenebusanId = (int) $request->input('jenis_penebusan_id');
        $tanggalAwal      = trim((string) $request->input('tanggal_awal', ''));

        if ($siswaId <= 0 || $jenisPenebusanId <= 0 || $tanggalAwal === '') {
            Response::withMessage('/penebusan', 'error', 'Semua field wajib diisi.');
            return;
        }

        $siswa = Siswa::findById($siswaId);
        if ($siswa === null) {
            Response::withMessage('/penebusan', 'error', 'Data siswa tidak ditemukan.');
            return;
        }

        $jenisPenebusan = JenisPenebusan::findById($jenisPenebusanId);
        if ($jenisPenebusan === null) {
            Response::withMessage('/penebusan', 'error', 'Jenis penebusan tidak ditemukan.');
            return;
        }

        // Sesuai use case (5): status awal selalu 'pending', poin BELUM dikurangi
        // di tahap ini - pengurangan poin baru terjadi pas diverifikasi 'selesai' (use case 6)
        Penebusan::create($siswaId, (int) Auth::id(), $jenisPenebusanId, (float) $jenisPenebusan['poin_penebusan'], $tanggalAwal);

        Response::withMessage('/penebusan', 'success', 'Penebusan berhasil dicatat, menunggu verifikasi.');
    }

    // Use case (6): verifikasi tugas penebusan, HANYA Bidang Kesiswaan
    public function verifikasi(Request $request, string $id): void
    {
        Auth::requireRole(['kesiswaan']);

        $penebusan = Penebusan::findById((int) $id);

        if ($penebusan === null) {
            Response::withMessage('/penebusan', 'error', 'Data penebusan tidak ditemukan.');
            return;
        }

        // Cegah verifikasi ganda - kalau statusnya udah bukan pending, tolak di sini
        // SEBELUM sempet manggil AkumulasiPoin::kurangiPoin() dua kali
        if ($penebusan['status'] !== 'pending') {
            Response::withMessage('/penebusan', 'error', 'Data penebusan ini sudah diverifikasi sebelumnya.');
            return;
        }

        $keputusan = $request->input('keputusan'); // 'selesai' atau 'ditolak'

        if (!in_array($keputusan, ['selesai', 'ditolak'], true)) {
            Response::withMessage('/penebusan', 'error', 'Keputusan verifikasi tidak valid.');
            return;
        }

        Penebusan::updateStatus((int) $id, $keputusan);

        // Sesuai use case (6): poin siswa dikurangi HANYA kalau tugas dinyatakan selesai.
        // Kalau ditolak, status berubah tapi poin tidak disentuh sama sekali.
        if ($keputusan === 'selesai') {
            AkumulasiPoin::kurangiPoin((int) $penebusan['siswa_id'], (float) $penebusan['poin_penebusan']);
        }

        Response::withMessage('/penebusan', 'success', 'Verifikasi penebusan berhasil disimpan.');
    }
}