<?php
// app/Models/Kelas.php

namespace App\Models;

use App\Core\Database;

class Kelas
{
    public const DAFTAR_TINGKAT = ['X', 'XI', 'XII'];

    public static function pisahTingkat(string $namaKelas): array
    {
        $parts = explode(' ', trim($namaKelas), 2);
        return [
            'tingkat' => $parts[0] ?? '',
            'sisa'    => $parts[1] ?? '',
        ];
    }

    public static function gabungTingkat(string $tingkat, string $sisa): string
    {
        return trim($tingkat . ' ' . trim($sisa));
    }

    public static function all(): array
    {
        // JOIN ke users biar nama wali kelas ikut kebawa, nggak perlu query terpisah tiap baris
        $db = Database::getConnection();
        $stmt = $db->query(
            'SELECT kelas.*, users.nama AS nama_wali_kelas
             FROM kelas
             LEFT JOIN users ON users.id = kelas.wali_kelas_id
             ORDER BY kelas.aktif DESC, kelas.nama_kelas ASC'
        );
        return $stmt->fetchAll();
    }

    // Kelas yang aktif, untuk dropdown. $sertakanId = kelas nonaktif yang tetap
    // harus muncul (misalnya kelas siswa yang sedang diedit).
    public static function aktif(?int $sertakanId = null): array
    {
        $db = Database::getConnection();
        $stmt = $db->prepare(
            'SELECT kelas.*, users.nama AS nama_wali_kelas
             FROM kelas
             LEFT JOIN users ON users.id = kelas.wali_kelas_id
             WHERE kelas.aktif = 1 OR kelas.id = :id
             ORDER BY kelas.nama_kelas ASC'
        );
        $stmt->execute(['id' => $sertakanId ?? 0]);
        return $stmt->fetchAll();
    }

    public static function findById(int $id): ?array
    {
        $db = Database::getConnection();
        $stmt = $db->prepare(
            'SELECT kelas.*, users.nama AS nama_wali_kelas
             FROM kelas
             LEFT JOIN users ON users.id = kelas.wali_kelas_id
             WHERE kelas.id = :id LIMIT 1'
        );
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    // Dipakai di halaman "Kelola Data Siswa": daftar kelas beserta JUMLAH siswa per kelas,
    // biar nggak query count terpisah tiap baris (sama kayak pola all() di atas).
    public static function allWithJumlahSiswa(): array
    {
        $db = Database::getConnection();
        $stmt = $db->query(
            'SELECT kelas.*, users.nama AS nama_wali_kelas, COUNT(siswa.id) AS jumlah_siswa
             FROM kelas
             LEFT JOIN users ON users.id = kelas.wali_kelas_id
             LEFT JOIN siswa ON siswa.kelas_id = kelas.id
             GROUP BY kelas.id
             ORDER BY kelas.aktif DESC, kelas.nama_kelas ASC'
        );
        return $stmt->fetchAll();
    }

    // Dipakai buat isi dropdown "wali kelas" pas tambah kelas (use case 10):
    // hanya guru yang belum jadi wali kelas manapun.
    public static function guruBelumJadiWali(): array
    {
        $db = Database::getConnection();
        $stmt = $db->query(
            "SELECT id, nama FROM users
            WHERE role IN ('guru', 'kesiswaan') AND id NOT IN (
                SELECT wali_kelas_id FROM kelas WHERE wali_kelas_id IS NOT NULL
            )
            ORDER BY nama ASC"
        );
        return $stmt->fetchAll();
    }

    public static function isNamaTaken(string $namaKelas, ?int $excludeId = null): bool
    {
        $db = Database::getConnection();
        if ($excludeId !== null) {
            $stmt = $db->prepare('SELECT id FROM kelas WHERE nama_kelas = :nama AND id != :id LIMIT 1');
            $stmt->execute(['nama' => $namaKelas, 'id' => $excludeId]);
        } else {
            $stmt = $db->prepare('SELECT id FROM kelas WHERE nama_kelas = :nama LIMIT 1');
            $stmt->execute(['nama' => $namaKelas]);
        }
        return (bool) $stmt->fetch();
    }

    public static function tambahKelas(string $namaKelas, ?int $waliKelasId): int
    {
        $db = Database::getConnection();
        $stmt = $db->prepare('INSERT INTO kelas (nama_kelas, wali_kelas_id) VALUES (:nama, :wali)');
        $stmt->execute(['nama' => $namaKelas, 'wali' => $waliKelasId]);
        return (int) $db->lastInsertId();
    }

    public static function update(int $id, string $namaKelas, ?int $waliKelasId, bool $aktif = true): void
    {
        $db = Database::getConnection();
        $stmt = $db->prepare('UPDATE kelas SET nama_kelas = :nama, wali_kelas_id = :wali, aktif = :aktif WHERE id = :id');
        $stmt->execute([
            'nama'  => $namaKelas,
            'wali'  => $waliKelasId,
            'aktif' => $aktif ? 1 : 0,
            'id'    => $id,
        ]);
    }
}