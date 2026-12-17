<?php
// app/Models/Penebusan.php

namespace App\Models;

use App\Core\Database;
use PDO;

class Penebusan
{
    public static function paginate(int $page, int $perPage = 20, ?string $status = null): array
    {
        $db     = Database::getConnection();
        $offset = ($page - 1) * $perPage;
        $where  = $status !== null ? 'WHERE penebusan.status = :status' : '';

        $stmtTotal = $db->prepare("SELECT COUNT(*) AS total FROM penebusan $where");
        if ($status !== null) {
            $stmtTotal->bindValue(':status', $status);
        }
        $stmtTotal->execute();
        $total = (int) $stmtTotal->fetch()['total'];

        $stmt = $db->prepare(
            "SELECT penebusan.*, siswa.nama AS nama_siswa, kelas.nama_kelas,
                    jenis_penebusan.nama_tugas, penebusan.poin AS poin_penebusan,
                    COALESCE(users.nama, '(Akun telah dihapus)') AS nama_pencatat
            FROM penebusan
            JOIN siswa ON siswa.id = penebusan.siswa_id
            JOIN kelas ON kelas.id = siswa.kelas_id
            JOIN jenis_penebusan ON jenis_penebusan.id = penebusan.jenis_penebusan_id
            LEFT JOIN users ON users.id = penebusan.user_id
            $where
            ORDER BY penebusan.tanggal_awal DESC, penebusan.id DESC
            LIMIT :limit OFFSET :offset"
        );
        if ($status !== null) {
            $stmt->bindValue(':status', $status);
        }
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return [
            'data'       => $stmt->fetchAll(),
            'page'       => $page,
            'perPage'    => $perPage,
            'total'      => $total,
            'totalPages' => (int) ceil($total / $perPage),
        ];
    }

    public static function all(): array
    {
        $db = Database::getConnection();
        $stmt = $db->query(
            "SELECT penebusan.*, siswa.nama AS nama_siswa, jenis_penebusan.nama_tugas, penebusan.poin AS poin_penebusan,
                    COALESCE(users.nama, '(Akun telah dihapus)') AS nama_pencatat
             FROM penebusan
             JOIN siswa ON siswa.id = penebusan.siswa_id
             JOIN jenis_penebusan ON jenis_penebusan.id = penebusan.jenis_penebusan_id
             LEFT JOIN users ON users.id = penebusan.user_id
             ORDER BY penebusan.tanggal_awal DESC, penebusan.id DESC"
        );
        return $stmt->fetchAll();
    }

    public static function bySiswa(int $siswaId): array
    {
        $db = Database::getConnection();
        $stmt = $db->prepare(
            "SELECT penebusan.*, jenis_penebusan.nama_tugas, penebusan.poin AS poin_penebusan,
                    COALESCE(users.nama, '(Akun telah dihapus)') AS nama_pencatat
             FROM penebusan
             JOIN jenis_penebusan ON jenis_penebusan.id = penebusan.jenis_penebusan_id
             LEFT JOIN users ON users.id = penebusan.user_id
             WHERE penebusan.siswa_id = :siswa_id
             ORDER BY penebusan.tanggal_awal DESC, penebusan.id DESC"
        );
        $stmt->execute(['siswa_id' => $siswaId]);
        return $stmt->fetchAll();
    }

    public static function findById(int $id): ?array
    {
        $db = Database::getConnection();
        $stmt = $db->prepare(
            "SELECT penebusan.*, siswa.nama AS nama_siswa, jenis_penebusan.nama_tugas, penebusan.poin AS poin_penebusan,
                    COALESCE(users.nama, '(Akun telah dihapus)') AS nama_pencatat
             FROM penebusan
             JOIN siswa ON siswa.id = penebusan.siswa_id
             JOIN jenis_penebusan ON jenis_penebusan.id = penebusan.jenis_penebusan_id
             LEFT JOIN users ON users.id = penebusan.user_id
             WHERE penebusan.id = :id LIMIT 1"
        );
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public static function hitungMenunggu(): int
    {
        $db = Database::getConnection();
        return (int) $db->query("SELECT COUNT(*) AS total FROM penebusan WHERE status = 'pending'")->fetch()['total'];
    }

    public static function tambahPenebusan(int $siswaId, int $userId, int $jenisPenebusanId, float $poin, string $tanggalAwal): int
    {
        $db = Database::getConnection();
        $stmt = $db->prepare(
            "INSERT INTO penebusan (siswa_id, user_id, jenis_penebusan_id, poin, tanggal_awal, status)
            VALUES (:siswa_id, :user_id, :jenis_id, :poin, :tanggal, 'pending')"
        );
        $stmt->execute([
            'siswa_id' => $siswaId,
            'user_id'  => $userId,
            'jenis_id' => $jenisPenebusanId,
            'poin'     => $poin,
            'tanggal'  => $tanggalAwal,
        ]);
        return (int) $db->lastInsertId();
    }

    // $poinTerpakai WAJIB diisi kalau $status = 'selesai' (dikunci selamanya, nggak dihitung ulang
    // lagi setelah ini). Dibiarin null buat status 'ditolak', karena nggak ada poin yang kepake.
    public static function verifikasiTugas(int $id, string $status, ?float $poinTerpakai = null): void
    {
        $db = Database::getConnection();
        $tanggalSelesai = in_array($status, ['selesai', 'ditolak'], true) ? date('Y-m-d') : null;

        $stmt = $db->prepare(
            'UPDATE penebusan SET status = :status, poin_terpakai = :poin_terpakai, tanggal_selesai = :tanggal_selesai WHERE id = :id'
        );
        $stmt->execute([
            'status'        => $status,
            'poin_terpakai' => $poinTerpakai,
            'tanggal_selesai' => $tanggalSelesai,
            'id'            => $id,
        ]);
    }
}