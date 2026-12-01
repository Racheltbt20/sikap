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

    public static function create(string $namaTugas, float $poin): int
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
}