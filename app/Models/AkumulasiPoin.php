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

        $stmtPen = $db->prepare("SELECT COALESCE(SUM(poin_terpakai), 0) AS total FROM penebusan WHERE siswa_id = :id AND status = 'selesai'");        $stmtPen->execute(['id' => $siswaId]);
        $totalPenebusan = (float) $stmtPen->fetch()['total'];

        return max(0.0, $totalPelanggaran - $totalPenebusan);
    }

    // Poin tersedia SEMUA siswa sekaligus (satu query), dipakai di form Catat Penebusan
    // buat nyaring tugas penebusan mana yang masih boleh dipilih per siswa.
    public static function semuaSiswa(): array
    {
        $db = Database::getConnection();
        $stmt = $db->query(
            "SELECT siswa.id,
                    COALESCE(pel.total, 0) - COALESCE(pen.total, 0) AS poin
             FROM siswa
             LEFT JOIN (
                 SELECT siswa_id, SUM(poin) AS total FROM pelanggaran GROUP BY siswa_id
             ) pel ON pel.siswa_id = siswa.id
             LEFT JOIN (
                 SELECT siswa_id, SUM(poin_terpakai) AS total FROM penebusan WHERE status = 'selesai' GROUP BY siswa_id
             ) pen ON pen.siswa_id = siswa.id"
        );

        $hasil = [];
        foreach ($stmt->fetchAll() as $row) {
            $hasil[(int) $row['id']] = max(0.0, (float) $row['poin']);
        }
        return $hasil;
    }
}