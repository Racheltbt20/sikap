<?php
// app/Models/User.php

namespace App\Models;

use App\Core\Database;
use PDO;

class User
{
    public static function findByUsername(string $username): ?array
    {
        $db = Database::getConnection();
        $stmt = $db->prepare('SELECT * FROM users WHERE username = :username LIMIT 1');
        $stmt->execute(['username' => $username]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public static function findById(int $id): ?array
    {
        $db = Database::getConnection();
        $stmt = $db->prepare('SELECT * FROM users WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public static function all(): array
    {
        $db = Database::getConnection();
        $stmt = $db->query('SELECT id, nama, username, role, created_at FROM users ORDER BY nama ASC');
        return $stmt->fetchAll();
    }

    // Dipanggil dari AuthController::login(). Verifikasi password di sini,
    // bukan di Controller, biar logic "apa itu kredensial valid" terpusat di satu tempat.
    public static function verifyCredentials(string $username, string $password): ?array
    {
        $user = self::findByUsername($username);

        if ($user === null) {
            return null;
        }

        if (!password_verify($password, $user['password_hash'])) {
            return null;
        }

        return $user;
    }

    public static function isUsernameTaken(string $username, ?int $excludeId = null): bool
    {
        $db = Database::getConnection();

        if ($excludeId !== null) {
            $stmt = $db->prepare('SELECT id FROM users WHERE username = :username AND id != :id LIMIT 1');
            $stmt->execute(['username' => $username, 'id' => $excludeId]);
        } else {
            $stmt = $db->prepare('SELECT id FROM users WHERE username = :username LIMIT 1');
            $stmt->execute(['username' => $username]);
        }

        return (bool) $stmt->fetch();
    }

    // Role "kepala_sekolah" cuma boleh dipegang 1 akun. $excludeId dipakai pas edit,
    // supaya akun kepala sekolah yang lagi diedit itu sendiri nggak dianggap "udah ada yang pegang".
    public static function kepalaSekolahExists(?int $excludeId = null): bool
    {
        $db = Database::getConnection();

        if ($excludeId !== null) {
            $stmt = $db->prepare("SELECT id FROM users WHERE role = 'kepala_sekolah' AND id != :id LIMIT 1");
            $stmt->execute(['id' => $excludeId]);
        } else {
            $stmt = $db->query("SELECT id FROM users WHERE role = 'kepala_sekolah' LIMIT 1");
        }

        return (bool) $stmt->fetch();
    }

    public static function create(string $nama, string $username, string $password, string $role): int
    {
        $db = Database::getConnection();
        $stmt = $db->prepare(
            'INSERT INTO users (nama, username, password_hash, role) VALUES (:nama, :username, :password_hash, :role)'
        );
        $stmt->execute([
            'nama'          => $nama,
            'username'      => $username,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'role'          => $role,
        ]);

        return (int) $db->lastInsertId();
    }

    // Password opsional: kalau dikosongkan pas edit akun, berarti password lama dipertahankan.
    // Keputusan "kosong = tidak diubah" ini perlu konsisten dicek juga di Controller sebelum manggil ini.
    public static function update(int $id, string $nama, string $username, string $role, ?string $password = null): void
    {
        $db = Database::getConnection();

        if ($password !== null && $password !== '') {
            $stmt = $db->prepare(
                'UPDATE users SET nama = :nama, username = :username, role = :role, password_hash = :password_hash WHERE id = :id'
            );
            $stmt->execute([
                'nama'          => $nama,
                'username'      => $username,
                'role'          => $role,
                'password_hash' => password_hash($password, PASSWORD_DEFAULT),
                'id'            => $id,
            ]);
        } else {
            $stmt = $db->prepare(
                'UPDATE users SET nama = :nama, username = :username, role = :role WHERE id = :id'
            );
            $stmt->execute([
                'nama'     => $nama,
                'username' => $username,
                'role'     => $role,
                'id'       => $id,
            ]);
        }
    }

    public static function delete(int $id): void
    {
        // Sesuai use case (17): hapus akun TIDAK menghapus riwayat pelanggaran/penebusan
        // yang pernah dicatat akun tsb. Ini sudah dijamin di level DB lewat FK ON DELETE SET NULL
        // (lihat schema.sql), jadi di sini cukup DELETE biasa tanpa logic tambahan.
        $db = Database::getConnection();
        $stmt = $db->prepare('DELETE FROM users WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }
}