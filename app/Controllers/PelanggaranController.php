<?php
// app/Controllers/PelanggaranController.php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Request;
use App\Core\Response;
use App\Models\Pelanggaran;
use App\Models\JenisPelanggaran;
use App\Models\Siswa;
use App\Models\AkumulasiPoin;
use App\Models\Kelas;

class PelanggaranController
{
    // Use case (2a): lihat riwayat pelanggaran seluruh siswa
    public function index(Request $request): void
    {
        Auth::requireRole(['kesiswaan', 'guru', 'kepala_sekolah']);

        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        $page = max(1, (int) $request->input('page', 1));

        $hasil = Pelanggaran::paginate($page, 20);

        Response::view('pelanggaran/index', [
            'daftarPelanggaran' => $hasil['data'],
            'currentPage'       => $hasil['page'],
            'totalPages'        => $hasil['totalPages'],
            'totalData'         => $hasil['total'],
            'pesan'             => $flash['message'] ?? null,
        ]);
    }

    // Use case (2b): lihat riwayat pelanggaran per siswa
    // (dipanggil dari tab "Riwayat Pelanggaran" di halaman detail siswa)
    public function riwayatSiswa(Request $request, string $idSiswa): void
    {
        Auth::requireRole(['kesiswaan', 'guru', 'kepala_sekolah']);

        $siswa = Siswa::findById((int) $idSiswa);
        if ($siswa === null) {
            Response::notFound();
            return;
        }

        $riwayat = Pelanggaran::bySiswa((int) $idSiswa);

        Response::view('pelanggaran/riwayat-siswa', [
            'siswa'   => $siswa,
            'riwayat' => $riwayat,
        ]);
    }

    public function show(Request $request, string $id): void
    {
        Auth::requireRole(['kesiswaan', 'guru', 'kepala_sekolah']);

        $pelanggaran = Pelanggaran::findById((int) $id);

        if ($pelanggaran === null) {
            Response::notFound();
            return;
        }

        Response::view('pelanggaran/show', [
            'pelanggaran' => $pelanggaran,
        ]);
    }

    public function create(Request $request): void
    {
        Auth::requireRole(['kesiswaan', 'guru', 'kepala_sekolah']);

        $errors = $_SESSION['errors'] ?? [];
        $old    = $_SESSION['old'] ?? [];
        unset($_SESSION['errors'], $_SESSION['old']);

        $daftarKelas = array_map(fn($k) => ['id' => $k['id'], 'nama' => $k['nama_kelas']], Kelas::all());
        $daftarSiswa = Siswa::all();
        $daftarKategori = JenisPelanggaran::daftarKategori();
        $daftarJenis = array_map(fn($j) => [
            'id'       => $j['id'],
            'nama'     => $j['nama_pelanggaran'],
            'poin'     => (float) $j['poin_pelanggaran'],
            'kategori' => $j['nama_kategori'],
        ], JenisPelanggaran::all());

        // Kalau ada old input (habis gagal validasi), turunin kelas & kategori-nya
        // dari siswa/jenis yang kepilih, biar dropdown induk ikut ke-restore juga
        if (!empty($old['siswa_id'])) {
            $siswaLama = Siswa::findById((int) $old['siswa_id']);
            if ($siswaLama !== null) {
                $old['kelas_id'] = $siswaLama['kelas_id'];
            }
        }
        if (!empty($old['jenis_pelanggaran_id'])) {
            $jenisLama = JenisPelanggaran::findById((int) $old['jenis_pelanggaran_id']);
            if ($jenisLama !== null) {
                $old['kategori'] = $jenisLama['nama_kategori'];
            }
        }

        Response::view('pelanggaran/catat', [
            'kelas'    => $daftarKelas,
            'siswa'    => $daftarSiswa,
            'kategori' => $daftarKategori,
            'jenis'    => $daftarJenis,
            'errors'   => $errors,
            'old'      => $old,
            'action'   => '/pelanggaran',
        ]);
    }

    // Use case (3): catat pelanggaran siswa
    public function store(Request $request): void
    {
        Auth::requireRole(['kesiswaan', 'guru', 'kepala_sekolah']);

        $siswaId            = (int) $request->input('siswa_id');
        $jenisPelanggaranId = (int) $request->input('jenis_pelanggaran_id');
        $fotoBukti          = $request->file('foto_bukti');

        $errors = [];

        if ($siswaId <= 0) {
            $errors['siswa_id'] = 'Nama siswa wajib dipilih.';
        }
        if ($jenisPelanggaranId <= 0) {
            $errors['jenis_pelanggaran_id'] = 'Jenis pelanggaran wajib dipilih.';
        }

        $siswa = $siswaId > 0 ? Siswa::findById($siswaId) : null;
        if ($siswaId > 0 && $siswa === null) {
            $errors['siswa_id'] = 'Data siswa tidak ditemukan.';
        }

        $jenisPelanggaran = $jenisPelanggaranId > 0 ? JenisPelanggaran::findById($jenisPelanggaranId) : null;
        if ($jenisPelanggaranId > 0 && $jenisPelanggaran === null) {
            $errors['jenis_pelanggaran_id'] = 'Jenis pelanggaran tidak ditemukan.';
        }

        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old']    = ['siswa_id' => $siswaId ?: null, 'jenis_pelanggaran_id' => $jenisPelanggaranId ?: null];
            Response::redirect('/pelanggaran/catat');
            return;
        }

        $fotoFileName = null;
        if ($fotoBukti !== null && $fotoBukti['error'] !== UPLOAD_ERR_NO_FILE) {
            $fotoFileName = $this->simpanFotoBukti($fotoBukti);
            if ($fotoFileName === null) {
                $_SESSION['errors'] = ['foto_bukti' => 'Foto bukti harus berformat JPG/PNG dan maksimal 2MB.'];
                $_SESSION['old']    = ['siswa_id' => $siswaId, 'jenis_pelanggaran_id' => $jenisPelanggaranId];
                Response::redirect('/pelanggaran/catat');
                return;
            }
        }

        // Tanggal otomatis hari ini - lihat poin 2 di atas, form tidak punya input tanggal manual
        $tanggal = date('Y-m-d');

        Pelanggaran::create(
            $siswaId,
            (int) Auth::id(),
            $jenisPelanggaranId,
            (float) $jenisPelanggaran['poin_pelanggaran'],
            $tanggal,
            $fotoFileName
        );

        AkumulasiPoin::tambahPoin($siswaId, (float) $jenisPelanggaran['poin_pelanggaran']);

        Response::withMessage('/pelanggaran', 'success', 'Pelanggaran berhasil dicatat.');
    }

    // Validasi & pindahkan file upload. Return nama file yang disimpan, atau null kalau invalid.
    private function simpanFotoBukti(array $file): ?string
    {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        $allowedTypes = ['image/jpeg', 'image/png'];
        $maxSize      = 2 * 1024 * 1024; // 2MB

        $mimeType = mime_content_type($file['tmp_name']);
        if (!in_array($mimeType, $allowedTypes, true)) {
            return null;
        }

        if ($file['size'] > $maxSize) {
            return null;
        }

        $extension = $mimeType === 'image/png' ? 'png' : 'jpg';
        $fileName  = uniqid('bukti_', true) . '.' . $extension;
        $destination = __DIR__ . '/../../public/uploads/bukti/' . $fileName;

        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            return null;
        }

        return $fileName;
    }
}