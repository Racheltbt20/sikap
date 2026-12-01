<?php
// app/Models/Pelanggaran.php

namespace App\Models;

use App\Core\Database;
use PDO;

class Pelanggaran
{
    public static function paginate(int $page, int $perPage = 20): array
    {
        $db     = Database::getConnection();
        $offset = ($page - 1) * $perPage;

        $total = (int) $db->query('SELECT COUNT(*) AS total FROM pelanggaran')->fetch()['total'];

        $stmt = $db->prepare(
            "SELECT pelanggaran.*, siswa.nama AS nama_siswa, jenis_pelanggaran.nama_pelanggaran,
                    pelanggaran.poin AS poin_pelanggaran,
                    COALESCE(users.nama, '(Akun telah dihapus)') AS nama_pencatat
            FROM pelanggaran
            JOIN siswa ON siswa.id = pelanggaran.siswa_id
            JOIN jenis_pelanggaran ON jenis_pelanggaran.id = pelanggaran.jenis_pelanggaran_id
            LEFT JOIN users ON users.id = pelanggaran.user_id
            ORDER BY pelanggaran.tanggal DESC, pelanggaran.id DESC
            LIMIT :limit OFFSET :offset"
        );
        // LIMIT/OFFSET harus di-bind manual sebagai integer (bukan lewat execute() biasa),
        // soalnya PDO defaultnya nge-treat semua parameter execute() sebagai string,
        // dan MySQL nolak LIMIT/OFFSET yang bukan integer literal.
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

    // Sesuai use case (2a): seluruh siswa, terbaru dulu, beserta nama guru pencatat
    public static function all(): array
    {
        $db = Database::getConnection();
        $stmt = $db->query(
            "SELECT pelanggaran.*, siswa.nama AS nama_siswa, jenis_pelanggaran.nama_pelanggaran,
                    pelanggaran.poin AS poin_pelanggaran,
                    COALESCE(users.nama, '(Akun telah dihapus)') AS nama_pencatat
            FROM pelanggaran
            JOIN siswa ON siswa.id = pelanggaran.siswa_id
            JOIN jenis_pelanggaran ON jenis_pelanggaran.id = pelanggaran.jenis_pelanggaran_id
            LEFT JOIN users ON users.id = pelanggaran.user_id
            ORDER BY pelanggaran.tanggal DESC, pelanggaran.id DESC"
        );
        return $stmt->fetchAll();
    }

    // Sesuai use case (2b): per siswa
    public static function bySiswa(int $siswaId): array
    {
        $db = Database::getConnection();
        $stmt = $db->prepare(
            "SELECT pelanggaran.*, jenis_pelanggaran.nama_pelanggaran, pelanggaran.poin AS poin_pelanggaran,
                    COALESCE(users.nama, '(Akun telah dihapus)') AS nama_pencatat
            FROM pelanggaran
            JOIN jenis_pelanggaran ON jenis_pelanggaran.id = pelanggaran.jenis_pelanggaran_id
            LEFT JOIN users ON users.id = pelanggaran.user_id
            WHERE pelanggaran.siswa_id = :siswa_id
            ORDER BY pelanggaran.tanggal DESC, pelanggaran.id DESC"
        );
        $stmt->execute(['siswa_id' => $siswaId]);
        return $stmt->fetchAll();
    }

    // Dipakai di Beranda: N pelanggaran paling baru, semua kelas & semua pencatat,
    // sama persis buat ketiga role (bedanya cuma di tombol Aksi Cepat, itu urusan View)
    public static function terbaru(int $limit = 5): array
    {
        $db = Database::getConnection();
        $stmt = $db->prepare(
            "SELECT pelanggaran.*, siswa.nama AS nama_siswa, jenis_pelanggaran.nama_pelanggaran,
                    pelanggaran.poin AS poin_pelanggaran,
                    COALESCE(users.nama, '(Akun telah dihapus)') AS nama_pencatat
            FROM pelanggaran
            JOIN siswa ON siswa.id = pelanggaran.siswa_id
            JOIN jenis_pelanggaran ON jenis_pelanggaran.id = pelanggaran.jenis_pelanggaran_id
            LEFT JOIN users ON users.id = pelanggaran.user_id
            ORDER BY pelanggaran.tanggal DESC, pelanggaran.id DESC
            LIMIT :limit"
        );
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function findById(int $id): ?array
    {
        $db = Database::getConnection();
        $stmt = $db->prepare(
            "SELECT pelanggaran.*, siswa.nama AS nama_siswa, jenis_pelanggaran.nama_pelanggaran,
                    pelanggaran.poin AS poin_pelanggaran, jenis_pelanggaran.nama_kategori,
                    COALESCE(users.nama, '(Akun telah dihapus)') AS nama_pencatat
            FROM pelanggaran
            JOIN siswa ON siswa.id = pelanggaran.siswa_id
            JOIN jenis_pelanggaran ON jenis_pelanggaran.id = pelanggaran.jenis_pelanggaran_id
            LEFT JOIN users ON users.id = pelanggaran.user_id
            WHERE pelanggaran.id = :id LIMIT 1"
        );
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public static function create(int $siswaId, int $userId, int $jenisPelanggaranId, float $poin, string $tanggal, ?string $fotoBukti): int
    {
        $db = Database::getConnection();
        $stmt = $db->prepare(
            'INSERT INTO pelanggaran (siswa_id, user_id, jenis_pelanggaran_id, poin, tanggal, foto_bukti)
            VALUES (:siswa_id, :user_id, :jenis_id, :poin, :tanggal, :foto)'
        );
        $stmt->execute([
            'siswa_id'  => $siswaId,
            'user_id'   => $userId,
            'jenis_id'  => $jenisPelanggaranId,
            'poin'      => $poin,
            'tanggal'   => $tanggal,
            'foto'      => $fotoBukti,
        ]);
        return (int) $db->lastInsertId();
    }
}