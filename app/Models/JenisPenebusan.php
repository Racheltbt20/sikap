<?php
// app/Models/JenisPenebusan.php

namespace App\Models;

use App\Core\Database;

class JenisPenebusan
{
    public static function all(): array
    {
        $db = Database::getConnection();
        $stmt = $db->query('SELECT * FROM jenis_penebusan ORDER BY nama_tugas ASC');
        return $stmt->fetchAll();
    }

    public static function findById(int $id): ?array
    {
        $db = Database::getConnection();
        $stmt = $db->prepare('SELECT * FROM jenis_penebusan WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public static function isNamaTaken(string $namaTugas, ?int $excludeId = null): bool
    {
        $db = Database::getConnection();
        if ($excludeId !== null) {
            $stmt = $db->prepare('SELECT id FROM jenis_penebusan WHERE nama_tugas = :nama AND id != :id LIMIT 1');
            $stmt->execute(['nama' => $namaTugas, 'id' => $excludeId]);
        } else {
            $stmt = $db->prepare('SELECT id FROM jenis_penebusan WHERE nama_tugas = :nama LIMIT 1');
            $stmt->execute(['nama' => $namaTugas]);
        }
        return (bool) $stmt->fetch();
    }

    public static function tambahJenisPen(string $namaTugas, float $poin): int
    {
        $db = Database::getConnection();
        $stmt = $db->prepare('INSERT INTO jenis_penebusan (nama_tugas, poin_penebusan) VALUES (:nama, :poin)');
        $stmt->execute(['nama' => $namaTugas, 'poin' => $poin]);
        return (int) $db->lastInsertId();
    }

    public static function update(int $id, string $namaTugas, float $poin): void
    {
        $db = Database::getConnection();
        $stmt = $db->prepare('UPDATE jenis_penebusan SET nama_tugas = :nama, poin_penebusan = :poin WHERE id = :id');
        $stmt->execute(['nama' => $namaTugas, 'poin' => $poin, 'id' => $id]);
    }

    // Dipakai di form Catat Penebusan: semua tugas + berapa kali masing-masing
    // udah pernah dipakai, buat nentuin "tugas paling sering dipakai" yang
    // ditampilin duluan pas combobox-nya baru dibuka (belum diketik apa-apa)
    public static function untukPenebusan(): array
    {
        $db = Database::getConnection();
        $stmt = $db->query(
            "SELECT jenis_penebusan.id, jenis_penebusan.nama_tugas, jenis_penebusan.poin_penebusan,
                    COUNT(penebusan.id) AS jumlah_pemakaian
             FROM jenis_penebusan
             LEFT JOIN penebusan ON penebusan.jenis_penebusan_id = jenis_penebusan.id
             GROUP BY jenis_penebusan.id, jenis_penebusan.nama_tugas, jenis_penebusan.poin_penebusan
             ORDER BY jenis_penebusan.nama_tugas ASC"
        );
        return $stmt->fetchAll();
    }
}