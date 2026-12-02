<?php
// app/Models/AkumulasiPoin.php

namespace App\Models;

use App\Core\Database;

class AkumulasiPoin
{
    // Sesuai use case (7): seluruh siswa semua kelas, dengan filter opsional tanggal/kelas
    public static function all(?string $bulan = null, ?int $kelasId = null): array
    {
        $db = Database::getConnection();

        $sql = "SELECT akumulasi_poin.*, siswa.nama AS nama_siswa, kelas.nama_kelas
                FROM akumulasi_poin
                JOIN siswa ON siswa.id = akumulasi_poin.siswa_id
                JOIN kelas ON kelas.id = siswa.kelas_id
                WHERE 1=1";
        $params = [];

        if ($bulan !== null) {
            $sql .= ' AND akumulasi_poin.bulan = :bulan';
            $params['bulan'] = $bulan;
        }
        if ($kelasId !== null) {
            $sql .= ' AND kelas.id = :kelas_id';
            $params['kelas_id'] = $kelasId;
        }

        $sql .= ' ORDER BY kelas.nama_kelas ASC, siswa.nama ASC';

        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    // Dipakai di halaman Detail Siswa: total poin SATU siswa di bulan tertentu
    // (default bulan berjalan). Null kalau belum ada baris sama sekali buat siswa itu.
    public static function bySiswa(int $siswaId, ?string $bulan = null): float
    {
        $bulan = $bulan ?? date('Y-m-01');

        $db = Database::getConnection();
        $stmt = $db->prepare(
            'SELECT total_poin FROM akumulasi_poin WHERE siswa_id = :siswa_id AND bulan = :bulan LIMIT 1'
        );
        $stmt->execute(['siswa_id' => $siswaId, 'bulan' => $bulan]);
        $row = $stmt->fetch();

        return $row !== false ? (float) $row['total_poin'] : 0.0;
    }

    // Dipanggil setelah Pelanggaran::create() - nambah poin ke bulan berjalan
    public static function tambahPoin(int $siswaId, float $poin): void
    {
        $bulanIni = date('Y-m-01');
        self::upsert($siswaId, $bulanIni, $poin);
    }

    // Dipanggil setelah Penebusan::updateStatus() jadi 'selesai' - ngurangin poin
    public static function kurangiPoin(int $siswaId, float $poin): void
    {
        $bulanIni = date('Y-m-01');
        self::upsert($siswaId, $bulanIni, -$poin);
    }

    // INSERT kalau baris bulan-siswa itu belum ada, UPDATE (nambah/ngurangin) kalau sudah ada.
    // Pakai ON DUPLICATE KEY UPDATE supaya atomic - nggak ada celah race condition
    // antara "cek ada atau nggak" dan "insert/update" kayak kalau ditulis manual 2 query terpisah.
    private static function upsert(int $siswaId, string $bulan, float $delta): void
    {
        $db = Database::getConnection();
        $stmt = $db->prepare(
            'INSERT INTO akumulasi_poin (siswa_id, bulan, total_poin)
             VALUES (:siswa_id, :bulan, :delta)
             ON DUPLICATE KEY UPDATE total_poin = GREATEST(0, total_poin + :delta2)'
        );
        $stmt->execute(['siswa_id' => $siswaId, 'bulan' => $bulan, 'delta' => $delta, 'delta2' => $delta]);
    }
}