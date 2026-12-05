<?php
// routes/web.php

use App\Controllers\AuthController;
use App\Controllers\BerandaController;
use App\Controllers\PelanggaranController;
use App\Controllers\PenebusanController;
use App\Controllers\SiswaController;
use App\Controllers\KelasController;
use App\Controllers\AkunController;
use App\Controllers\JenisPelanggaranController;
use App\Controllers\JenisPenebusanController;
use App\Controllers\RekapitulasiPelanggaranController;
use App\Controllers\LainnyaController;

// ===== AUTH =====
$router->get('/', [AuthController::class, 'root']);
$router->get('/login', [AuthController::class, 'showLoginForm']);
$router->post('/auth/login', [AuthController::class, 'login']);
$router->post('/auth/logout', [AuthController::class, 'logout']);

// ===== BERANDA =====
$router->get('/beranda', [BerandaController::class, 'index']);

// ===== PELANGGARAN =====
$router->get('/pelanggaran', [PelanggaranController::class, 'index']);
$router->get('/pelanggaran/catat', [PelanggaranController::class, 'create']);
$router->get('/pelanggaran/{id}', [PelanggaranController::class, 'show']);
$router->post('/pelanggaran', [PelanggaranController::class, 'store']);

// ===== PENEBUSAN =====
$router->get('/penebusan', [PenebusanController::class, 'index']);
$router->get('/penebusan/catat', [PenebusanController::class, 'create']);
$router->post('/penebusan', [PenebusanController::class, 'store']);
$router->put('/penebusan/{id}/verifikasi', [PenebusanController::class, 'verifikasi']);

// ===== SISWA =====
$router->get('/siswa', [SiswaController::class, 'pilihKelas']);
$router->get('/kelas/{idKelas}/siswa', [SiswaController::class, 'indexByKelas']);
$router->get('/kelas/{idKelas}/siswa/tambah', [SiswaController::class, 'create']);
$router->get('/siswa/{id}', [SiswaController::class, 'show']);
$router->get('/siswa/{id}/edit', [SiswaController::class, 'edit']);
$router->get('/siswa/{id}/riwayat-pelanggaran', [PelanggaranController::class, 'riwayatSiswa']);
$router->get('/siswa/{id}/riwayat-penebusan', [PenebusanController::class, 'riwayatSiswa']);
$router->post('/siswa', [SiswaController::class, 'store']);
$router->put('/siswa/{id}', [SiswaController::class, 'update']);
$router->delete('/siswa/{id}', [SiswaController::class, 'destroy']);

// ===== KELAS =====
$router->get('/kelas', [KelasController::class, 'index']);
$router->get('/kelas/tambah', [KelasController::class, 'create']);
$router->post('/kelas', [KelasController::class, 'store']);
$router->get('/kelas/{id}/edit', [KelasController::class, 'edit']);
$router->put('/kelas/{id}', [KelasController::class, 'update']);

// ===== AKUN & PERAN PENGGUNA =====
$router->get('/akun', [AkunController::class, 'index']);
$router->get('/akun/tambah', [AkunController::class, 'create']);
$router->post('/akun', [AkunController::class, 'store']);
$router->get('/akun/{id}/edit', [AkunController::class, 'edit']);
$router->put('/akun/{id}', [AkunController::class, 'update']);
$router->delete('/akun/{id}', [AkunController::class, 'destroy']);

// ===== JENIS PELANGGARAN =====
$router->get('/jenis-pelanggaran', [JenisPelanggaranController::class, 'index']);
$router->get('/jenis-pelanggaran/tambah', [JenisPelanggaranController::class, 'create']);        // baru
$router->get('/jenis-pelanggaran/{id}/edit', [JenisPelanggaranController::class, 'edit']);        // baru
$router->get('/jenis-pelanggaran/{id}/cek-penggunaan', [JenisPelanggaranController::class, 'cekPenggunaan']);
$router->post('/jenis-pelanggaran', [JenisPelanggaranController::class, 'store']);
$router->put('/jenis-pelanggaran/{id}', [JenisPelanggaranController::class, 'update']);
$router->delete('/jenis-pelanggaran/{id}', [JenisPelanggaranController::class, 'destroy']);

// ===== JENIS PENEBUSAN =====
$router->get('/jenis-penebusan', [JenisPenebusanController::class, 'index']);
$router->get('/jenis-penebusan/tambah', [JenisPenebusanController::class, 'create']);
$router->post('/jenis-penebusan', [JenisPenebusanController::class, 'store']);
$router->get('/jenis-penebusan/{id}/edit', [JenisPenebusanController::class, 'edit']);
$router->put('/jenis-penebusan/{id}', [JenisPenebusanController::class, 'update']);

// ===== AKUMULASI POIN =====
$router->get('/rekapitulasi-pelanggaran', [RekapitulasiPelanggaranController::class, 'index']);
$router->get('/rekapitulasi-pelanggaran/export', [RekapitulasiPelanggaranController::class, 'export']);

// ===== LAINNYA =====
$router->get('/lainnya', [LainnyaController::class, 'index']);