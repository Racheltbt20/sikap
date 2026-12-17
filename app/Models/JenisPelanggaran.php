<?php
// app/Models/JenisPelanggaran.php

namespace App\Models;

use App\Core\Database;

class JenisPelanggaran
{
    public static function all(): array
    {
        $db = Database::getConnection();
        $stmt = $db->query('SELECT * FROM jenis_pelanggaran ORDER BY nama_kategori ASC, nama_pelanggaran ASC');
        return $stmt->fetchAll();
    }

    public static function findById(int $id): ?array
    {
        $db = Database::getConnection();
        $stmt = $db->prepare('SELECT * FROM jenis_pelanggaran WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    // Dipakai isi dropdown kategori (use case 18) - kategori yang sudah pernah dipakai.
    // Normalisasi casing di Controller SEBELUM disimpan, jadi di sini cukup DISTINCT biasa.
    public static function daftarKategori(): array
    {
        $db = Database::getConnection();
        $stmt = $db->query('SELECT DISTINCT nama_kategori FROM jenis_pelanggaran ORDER BY nama_kategori ASC');
        return array_column($stmt->fetchAll(), 'nama_kategori');
    }

    public static function isNamaTaken(string $kategori, string $nama, ?int $excludeId = null): bool
    {
        $db = Database::getConnection();
        if ($excludeId !== null) {
            $stmt = $db->prepare(
                'SELECT id FROM jenis_pelanggaran WHERE nama_kategori = :kategori AND nama_pelanggaran = :nama AND id != :id LIMIT 1'
            );
            $stmt->execute(['kategori' => $kategori, 'nama' => $nama, 'id' => $excludeId]);
        } else {
            $stmt = $db->prepare(
                'SELECT id FROM jenis_pelanggaran WHERE nama_kategori = :kategori AND nama_pelanggaran = :nama LIMIT 1'
            );
            $stmt->execute(['kategori' => $kategori, 'nama' => $nama]);
        }
        return (bool) $stmt->fetch();
    }

    // Dipakai use case (20) sebelum hapus: cek apakah masih dipakai di tabel pelanggaran
    public static function sedangDipakai(int $id): bool
    {
        $db = Database::getConnection();
        $stmt = $db->prepare('SELECT id FROM pelanggaran WHERE jenis_pelanggaran_id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        return (bool) $stmt->fetch();
    }

    public static function tambahJenis(string $kategori, string $nama, float $poin): int
    {
        $db = Database::getConnection();
        $stmt = $db->prepare(
            'INSERT INTO jenis_pelanggaran (nama_kategori, nama_pelanggaran, poin_pelanggaran) VALUES (:kategori, :nama, :poin)'
        );
        $stmt->execute(['kategori' => $kategori, 'nama' => $nama, 'poin' => $poin]);
        return (int) $db->lastInsertId();
    }

    public static function update(int $id, string $kategori, string $nama, float $poin): void
    {
        $db = Database::getConnection();
        $stmt = $db->prepare(
            'UPDATE jenis_pelanggaran SET nama_kategori = :kategori, nama_pelanggaran = :nama, poin_pelanggaran = :poin WHERE id = :id'
        );
        $stmt->execute(['kategori' => $kategori, 'nama' => $nama, 'poin' => $poin, 'id' => $id]);
    }

    // Dipanggil setelah sedangDipakai() dicek false di Controller.
    // Query DELETE ini sebenarnya "dijamin dobel" oleh FK ON DELETE RESTRICT di schema,
    // tapi Controller tetap harus cek sedangDipakai() dulu biar bisa kasih pesan error yang jelas
    // ke user (bukan nunggu exception dari DB baru ketauan).
    public static function delete(int $id): void
    {
        $db = Database::getConnection();
        $stmt = $db->prepare('DELETE FROM jenis_pelanggaran WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }
}