<?php
// app/Controllers/PenebusanController.php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Request;
use App\Core\Response;
use App\Models\Penebusan;
use App\Models\JenisPenebusan;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\AkumulasiPoin;

class PenebusanController
{
    // Use case (4a): lihat riwayat penebusan seluruh siswa
    // Use case (4a): lihat riwayat penebusan seluruh siswa, disaring per status
    public function index(Request $request): void
    {
        Auth::requireRole(['kesiswaan', 'guru', 'kepala_sekolah']);

        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        $status = (string) $request->input('status', 'pending');
        if (!in_array($status, ['pending', 'selesai', 'ditolak'], true)) {
            $status = 'pending';
        }

        $page  = max(1, (int) $request->input('page', 1));
        $hasil = Penebusan::paginate($page, 10, $status);

        Response::view('penebusan/index', [
            'daftarPenebusan' => $hasil['data'],
            'currentPage'     => $hasil['page'],
            'totalPages'      => $hasil['totalPages'],
            'status'          => $status,
            'pesan'           => $flash['message'] ?? null,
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

    public function create(Request $request): void
    {
        Auth::requireRole(['kesiswaan']);

        $errors = $_SESSION['errors'] ?? [];
        $old    = $_SESSION['old'] ?? [];
        unset($_SESSION['errors'], $_SESSION['old']);

        $daftarKelas = array_map(fn($k) => ['id' => $k['id'], 'nama' => $k['nama_kelas']], Kelas::aktif());
        $poinSemuaSiswa = AkumulasiPoin::semuaSiswa();
        $daftarSiswa    = array_map(function ($s) use ($poinSemuaSiswa) {
            $s['poin_tersedia'] = $poinSemuaSiswa[(int) $s['id']] ?? 0.0;
            return $s;
        }, Siswa::all());
        $daftarJenis = array_map(fn($j) => [
            'id'    => $j['id'],
            'nama'  => $j['nama_tugas'],
            'poin'  => (float) $j['poin_penebusan'],
            'pakai' => (int) $j['jumlah_pemakaian'],
        ], JenisPenebusan::untukPenebusan());

        if (!empty($old['siswa_id'])) {
            $siswaLama = Siswa::findById((int) $old['siswa_id']);
            if ($siswaLama !== null) {
                $old['kelas_id'] = $siswaLama['kelas_id'];
            }
        }

        Response::view('penebusan/catat', [
            'kelas'   => $daftarKelas,
            'siswa'   => $daftarSiswa,
            'jenis'   => $daftarJenis,
            'errors'  => $errors,
            'old'     => $old,
            'action'  => '/penebusan',
            'kembali' => $request->input('dari') === 'penebusan' ? '/penebusan' : '/beranda',
        ]);
    }

    // Use case (5): catat penebusan poin, HANYA Bidang Kesiswaan
    public function tambahPenebusan(Request $request): void
    {
        Auth::requireRole(['kesiswaan']);

        $siswaId          = (int) $request->input('siswa_id');
        $jenisPenebusanId = (int) $request->input('jenis_penebusan_id');

        $errors = [];

        if ($siswaId <= 0) {
            $errors['siswa_id'] = 'Nama siswa wajib dipilih.';
        }
        if ($jenisPenebusanId <= 0) {
            $errors['jenis_penebusan_id'] = 'Tugas penebusan wajib dipilih.';
        }

        $siswa = $siswaId > 0 ? Siswa::findById($siswaId) : null;
        if ($siswaId > 0 && $siswa === null) {
            $errors['siswa_id'] = 'Data siswa tidak ditemukan.';
        }

        $jenisPenebusan = $jenisPenebusanId > 0 ? JenisPenebusan::findById($jenisPenebusanId) : null;
        if ($jenisPenebusanId > 0 && $jenisPenebusan === null) {
            $errors['jenis_penebusan_id'] = 'Tugas penebusan tidak ditemukan.';
        }

        // Siswa boleh milih tugas penebusan BERAPAPUN poinnya (nggak lagi dibatesin
        // harus <= poin tersedia) - yang penting siswanya masih punya sisa poin buat
        // ditebus sama sekali. Poin yang beneran kepake baru ditentuin pas verifikasi.
        if ($siswa !== null) {
            $poinTersedia = AkumulasiPoin::bySiswa($siswaId);
            if ($poinTersedia <= 0) {
                $errors['siswa_id'] = 'Siswa ini tidak memiliki sisa poin untuk ditebus.';
            }
        }

        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old']    = ['siswa_id' => $siswaId ?: null, 'jenis_penebusan_id' => $jenisPenebusanId ?: null];
            Response::redirect('/penebusan/catat');
            return;
        }

        // Tanggal otomatis hari ini, sama seperti pola di Catat Pelanggaran
        $tanggalAwal = date('Y-m-d');

        Penebusan::tambahPenebusan($siswaId, (int) Auth::id(), $jenisPenebusanId, (float) $jenisPenebusan['poin_penebusan'], $tanggalAwal);

        Response::withMessage('/penebusan', 'success', 'Penebusan berhasil dicatat, menunggu verifikasi.');
    }

    // Use case (6): verifikasi tugas penebusan, HANYA Bidang Kesiswaan
    public function verifikasiTugas(Request $request, string $id): void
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

        $poinTerpakai = null;

        if ($keputusan === 'selesai') {
            // Cek ULANG di sini, bukan cuma waktu dicatat dulu - antara dicatat (pending)
            // dan diverifikasi, poin siswa bisa berubah (pelanggaran baru, atau penebusan
            // lain buat siswa yang sama udah lebih dulu disetujui).
            $poinTersedia = AkumulasiPoin::bySiswa((int) $penebusan['siswa_id']);

            if ($poinTersedia <= 0) {
                Response::withMessage('/penebusan', 'error', 'Siswa ini sudah tidak memiliki sisa poin, penebusan tidak bisa diselesaikan.');
                return;
            }

            // Ini titik kuncinya: poin yang BENERAN kepake nggak pernah lebih besar
            // dari sisa poin siswa saat ini, walau poin nominal tugasnya lebih besar.
            // Begitu dikunci di sini, nilainya nggak dihitung ulang lagi selamanya -
            // jadi pelanggaran baru nanti nggak akan pernah "ketutupan" sama kelebihan ini.
            $poinTerpakai = min((float) $penebusan['poin_penebusan'], $poinTersedia);
        }

        Penebusan::verifikasiTugas((int) $id, $keputusan, $poinTerpakai);

        Response::withMessage('/penebusan', 'success', $keputusan === 'selesai' ? 'Penebusan ditandai selesai.' : 'Penebusan ditolak.');
    }
}