<?php
// app/Controllers/AkumulasiPoinController.php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Request;
use App\Core\Response;
use App\Models\AkumulasiPoin;

class AkumulasiPoinController
{
    // Use case (7): lihat akumulasi poin, dengan filter opsional tanggal dan/atau kelas
    public function index(Request $request): void
    {
        Auth::requireRole(['kesiswaan', 'guru', 'kepala_sekolah']);

        $bulanInput = trim((string) $request->input('bulan', ''));
        $kelasInput = (int) $request->input('kelas_id', 0);

        // Normalisasi: string kosong jadi null biar gampang dicek di Model
        $bulan   = $bulanInput !== '' ? $bulanInput . '-01' : null; // input HTML type="month" formatnya YYYY-MM
        $kelasId = $kelasInput > 0 ? $kelasInput : null;

        $daftarAkumulasi = AkumulasiPoin::all($bulan, $kelasId);

        Response::view('akumulasi-poin/index', [
            'daftarAkumulasi' => $daftarAkumulasi,
            'filterBulan'     => $bulanInput,
            'filterKelasId'   => $kelasInput,
        ]);
    }

    // Use case (8): ekspor laporan ke Excel, HANYA Bidang Kesiswaan
    public function export(Request $request): void
    {
        Auth::requireRole(['kesiswaan']);

        $bulanInput = trim((string) $request->input('bulan', ''));
        $kelasInput = (int) $request->input('kelas_id', 0);

        $bulan   = $bulanInput !== '' ? $bulanInput . '-01' : null;
        $kelasId = $kelasInput > 0 ? $kelasInput : null;

        $data = AkumulasiPoin::all($bulan, $kelasId);

        // Sesuai alur alternatif use case (8): kalau tidak ada data, jangan lanjut generate file
        if (empty($data)) {
            Response::withMessage('/akumulasi-poin', 'error', 'Tidak ada data untuk diekspor.');
            return;
        }

        $this->generateCsv($data);
    }

    // Catatan: ini generate CSV, BUKAN file .xlsx asli - lihat penjelasan di bawah
    private function generateCsv(array $data): void
    {
        $filename = 'akumulasi-poin-' . date('Y-m-d') . '.csv';

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $output = fopen('php://output', 'w');

        // BOM biar Excel buka file UTF-8 dengan benar (nggak muncul karakter aneh di nama siswa)
        fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

        fputcsv($output, ['Nama Kelas', 'Nama Siswa', 'Bulan', 'Total Poin']);

        foreach ($data as $row) {
            fputcsv($output, [
                $row['nama_kelas'],
                $row['nama_siswa'],
                date('F Y', strtotime($row['bulan'])),
                $row['total_poin'],
            ]);
        }

        fclose($output);
        exit;
    }
}