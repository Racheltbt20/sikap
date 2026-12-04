<?php
// app/Models/AkumulasiPoin.php

namespace App\Models;

use App\Core\Database;

class AkumulasiPoin
{
    // Akumulasi poin siswa keseluruhan (lifetime), dipakai di halaman Detail Siswa.
    // Total pelanggaran dikurangi total penebusan yang SUDAH SELESAI, tanpa batas tanggal.
    public static function bySiswa(int $siswaId): float
    {
        $db = Database::getConnection();

        $stmtPel = $db->prepare('SELECT COALESCE(SUM(poin), 0) AS total FROM pelanggaran WHERE siswa_id = :id');
        $stmtPel->execute(['id' => $siswaId]);
        $totalPelanggaran = (float) $stmtPel->fetch()['total'];

        $stmtPen = $db->prepare("SELECT COALESCE(SUM(poin), 0) AS total FROM penebusan WHERE siswa_id = :id AND status = 'selesai'");
        $stmtPen->execute(['id' => $siswaId]);
        $totalPenebusan = (float) $stmtPen->fetch()['total'];

        return max(0.0, $totalPelanggaran - $totalPenebusan);
    }
}