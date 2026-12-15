<?php
// app/Controllers/RekapitulasiPelanggaranController.php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Request;
use App\Core\Response;
use App\Models\Pelanggaran;

class RekapitulasiPelanggaranController
{
    public function index(Request $request): void
    {
        Auth::requireRole(['kesiswaan', 'guru', 'kepala_sekolah']);

        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        $tingkat      = trim((string) $request->input('tingkat', ''));
        $tanggalAwal  = trim((string) $request->input('tanggal_awal', ''));
        $tanggalAkhir = trim((string) $request->input('tanggal_akhir', ''));

        $daftarRekap = [];
        $sudahFilter = ($tanggalAwal !== '' && $tanggalAkhir !== '');
        $currentPage = 1;
        $totalPages  = 1;

        if ($sudahFilter) {
            $semua = Pelanggaran::rekapitulasi($tanggalAwal, $tanggalAkhir, $tingkat !== '' ? $tingkat : null);

            // Pagination: hasil sudah dikelompokkan per siswa, jadi dipotong per 20 siswa
            $perPage     = 10;
            $totalPages  = max(1, (int) ceil(count($semua) / $perPage));
            $currentPage = min(max(1, (int) $request->input('page', 1)), $totalPages);
            $daftarRekap = array_slice($semua, ($currentPage - 1) * $perPage, $perPage);
        }

        Response::view('rekapitulasi-pelanggaran/index', [
            'daftarRekap'   => $daftarRekap,
            'sudahFilter'   => $sudahFilter,
            'filterTingkat' => $tingkat,
            'tanggalAwal'   => $tanggalAwal,
            'tanggalAkhir'  => $tanggalAkhir,
            'currentPage'   => $currentPage,
            'totalPages'    => $totalPages,
            'pesan'         => $flash['message'] ?? null,
        ]);
    }

    public function export(Request $request): void
    {
        Auth::requireRole(['kesiswaan']);

        $tingkat      = trim((string) $request->input('tingkat', ''));
        $tanggalAwal  = trim((string) $request->input('tanggal_awal', ''));
        $tanggalAkhir = trim((string) $request->input('tanggal_akhir', ''));

        if ($tanggalAwal === '' || $tanggalAkhir === '') {
            Response::withMessage('/rekapitulasi-pelanggaran', 'error', 'Pilih rentang tanggal dulu.');
            return;
        }

        $data = Pelanggaran::rekapitulasi($tanggalAwal, $tanggalAkhir, $tingkat !== '' ? $tingkat : null);

        if (empty($data)) {
            Response::withMessage('/rekapitulasi-pelanggaran', 'error', 'Tidak ada data untuk diekspor.');
            return;
        }

        $this->generateCsv($data, $tanggalAwal, $tanggalAkhir);
    }

    private function generateCsv(array $data, string $tanggalAwal, string $tanggalAkhir): void
    {
        require_once __DIR__ . '/../Views/helpers.php';

        $filename = 'rekapitulasi-pelanggaran-' . $tanggalAwal . '_' . $tanggalAkhir . '.csv';

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $output = fopen('php://output', 'w');
        fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

        fputcsv($output, ['No', 'Nama', 'Kelas', 'Pelanggaran', 'Poin', 'Total Poin']);

        $no = 1;
        foreach ($data as $siswa) {
            $barisPertama = true;
            foreach ($siswa['rincian'] as $r) {
                fputcsv($output, [
                    $barisPertama ? $no : '',
                    $barisPertama ? $siswa['nama_siswa'] : '',
                    $barisPertama ? $siswa['nama_kelas'] : '',
                    $r['nama_pelanggaran'] . ' (' . format_tanggal_kejadian($r['tanggal']) . ')',
                    $r['total_poin'],
                    $barisPertama ? $siswa['total_poin'] : '',
                ]);
                $barisPertama = false;
            }
            $no++;
        }

        fclose($output);
        exit;
    }
}