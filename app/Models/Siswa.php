<?php
// app/Models/Siswa.php

namespace App\Models;

use App\Core\Database;

class Siswa
{
    public static function all(): array
    {
        $db = Database::getConnection();
        $stmt = $db->query('SELECT id, nama, kelas_id, no_absen FROM siswa ORDER BY nama ASC');
        return $stmt->fetchAll();
    }
    
    public static function byKelas(int $kelasId): array
    {
        $db = Database::getConnection();
        $stmt = $db->prepare('SELECT * FROM siswa WHERE kelas_id = :kelas_id ORDER BY no_absen ASC');
        $stmt->execute(['kelas_id' => $kelasId]);
        return $stmt->fetchAll();
    }

    public static function findById(int $id): ?array
    {
        $db = Database::getConnection();
        $stmt = $db->prepare(
            'SELECT siswa.*, kelas.nama_kelas
             FROM siswa
             JOIN kelas ON kelas.id = siswa.kelas_id
             WHERE siswa.id = :id LIMIT 1'
        );
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public static function isNamaTaken(string $nama, ?int $excludeId = null): bool
    {
        $db = Database::getConnection();
        if ($excludeId !== null) {
            $stmt = $db->prepare('SELECT id FROM siswa WHERE nama = :nama AND id != :id LIMIT 1');
            $stmt->execute(['nama' => $nama, 'id' => $excludeId]);
        } else {
            $stmt = $db->prepare('SELECT id FROM siswa WHERE nama = :nama LIMIT 1');
            $stmt->execute(['nama' => $nama]);
        }
        return (bool) $stmt->fetch();
    }

    // Cek no absen bentrok DALAM SATU KELAS YANG SAMA (sesuai constraint uq_absen_per_kelas)
    public static function isNoAbsenTaken(int $kelasId, int $noAbsen, ?int $excludeId = null): bool
    {
        $db = Database::getConnection();
        if ($excludeId !== null) {
            $stmt = $db->prepare(
                'SELECT id FROM siswa WHERE kelas_id = :kelas_id AND no_absen = :no_absen AND id != :id LIMIT 1'
            );
            $stmt->execute(['kelas_id' => $kelasId, 'no_absen' => $noAbsen, 'id' => $excludeId]);
        } else {
            $stmt = $db->prepare(
                'SELECT id FROM siswa WHERE kelas_id = :kelas_id AND no_absen = :no_absen LIMIT 1'
            );
            $stmt->execute(['kelas_id' => $kelasId, 'no_absen' => $noAbsen]);
        }
        return (bool) $stmt->fetch();
    }

    public static function tambahSiswa(string $nama, int $kelasId, int $noAbsen): int
    {
        $db = Database::getConnection();
        $stmt = $db->prepare('INSERT INTO siswa (nama, kelas_id, no_absen) VALUES (:nama, :kelas_id, :no_absen)');
        $stmt->execute(['nama' => $nama, 'kelas_id' => $kelasId, 'no_absen' => $noAbsen]);
        return (int) $db->lastInsertId();
    }

    public static function update(int $id, string $nama, int $kelasId, int $noAbsen): void
    {
        $db = Database::getConnection();
        $stmt = $db->prepare('UPDATE siswa SET nama = :nama, kelas_id = :kelas_id, no_absen = :no_absen WHERE id = :id');
        $stmt->execute(['nama' => $nama, 'kelas_id' => $kelasId, 'no_absen' => $noAbsen, 'id' => $id]);
    }

    public static function delete(int $id): void
    {
        // ON DELETE CASCADE di schema otomatis bersihin pelanggaran, penebusan,
        // dan akumulasi_poin milik siswa ini (sesuai use case 14).
        $db = Database::getConnection();
        $stmt = $db->prepare('DELETE FROM siswa WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }
}