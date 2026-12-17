<?php
// app/Controllers/SiswaController.php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Request;
use App\Core\Response;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\Pelanggaran;
use App\Models\Penebusan;
use App\Models\AkumulasiPoin;

class SiswaController
{
    // Use case (9): lihat daftar kelas sebagai titik masuk "Kelola Data Siswa".
    // Kartu per kelas ditampilkan dulu (bukan langsung semua siswa), baru
    // setelah salah satu kelas dipilih, indexByKelas() di bawah yang jalan.
    public function pilihKelas(Request $request): void
    {
        Auth::requireRole(['kesiswaan', 'guru', 'kepala_sekolah']);

        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        $daftarKelas = array_map(fn($k) => [
            'id'     => $k['id'],
            'nama'   => $k['nama_kelas'],
            'jumlah' => (int) $k['jumlah_siswa'],
            'wali'   => $k['nama_wali_kelas'] ?? 'Belum ada wali',
            'aktif'  => (int) $k['aktif'],
        ], Kelas::allWithJumlahSiswa());

        Response::view('siswa/pilih-kelas', [
            'kelas'  => $daftarKelas,
            'kelola' => true,
            'pesan'  => $flash['message'] ?? null,
        ]);
    }

    // Dipakai use case (9) lanjutan, dan (12)/(13)/(14) sebagai titik masuk
    // sebelum pilih siswa yang mau ditambah/diubah/dihapus
    public function indexByKelas(Request $request, string $idKelas): void
    {
        Auth::requireRole(['kesiswaan', 'guru', 'kepala_sekolah']);

        $kelas = Kelas::findById((int) $idKelas);
        if ($kelas === null) {
            Response::notFound();
            return;
        }

        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        $daftarSiswa = array_map(fn($s) => [
            'id'    => $s['id'],
            'nama'  => $s['nama'],
            'absen' => $s['no_absen'],
        ], Siswa::byKelas((int) $idKelas));

        Response::view('siswa/index', [
            'kelas'  => ['id' => $kelas['id'], 'nama' => $kelas['nama_kelas'], 'wali' => $kelas['nama_wali_kelas'] ?? null],
            'daftar' => $daftarSiswa,
            'pesan'  => $flash['message'] ?? null,
        ]);
    }

    // Form tambah data siswa (use case 12), kelas sudah fix dari kartu yang diklik
    // di halaman kelola_siswa_perkelas, jadi di form-nya kelas itu readonly.
    public function create(Request $request, string $idKelas): void
    {
        Auth::requireRole(['kesiswaan', 'guru']);

        $kelas = Kelas::findById((int) $idKelas);
        if ($kelas === null) {
            Response::notFound();
            return;
        }

        $errors = $_SESSION['errors'] ?? [];
        $old    = $_SESSION['old'] ?? [];
        unset($_SESSION['errors'], $_SESSION['old']);

        Response::view('siswa/tambah', [
            'kelas'  => ['id' => $kelas['id'], 'nama' => $kelas['nama_kelas']],
            'old'    => $old,
            'errors' => $errors,
        ]);
    }

    public function show(Request $request, string $id): void
    {
        Auth::requireRole(['kesiswaan', 'guru', 'kepala_sekolah']);

        $siswa = Siswa::findById((int) $id);

        if ($siswa === null) {
            Response::notFound();
            return;
        }

        // Flash message dari update() (PUT /siswa/{id}) ditampilkan di sini,
        // karena setelah berhasil edit, user diarahkan balik ke halaman detail ini.
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        // Detail siswa nampilin riwayat pelanggaran DAN penebusan sekaligus
        // (dua tab di halaman yang sama), jadi dua-duanya disiapkan di sini.
        $riwayatPelanggaran = array_map(fn($r) => [
            'judul'   => $r['nama_pelanggaran'],
            'tanggal' => $r['tanggal'],
            'pelapor' => $r['nama_pencatat'],
            'poin'    => (float) $r['poin_pelanggaran'],
        ], Pelanggaran::bySiswa((int) $id));

        $riwayatPenebusan = array_map(fn($r) => [
            'judul'   => $r['nama_tugas'],
            'tanggal' => $r['tanggal_awal'],
            'pelapor' => $r['nama_pencatat'],
            'poin'    => (float) $r['poin_penebusan'],
            // Istilah di database 'pending', di View 'menunggu'. Nggak manggil
            // helpers.php di sini karena file itu baru di-require di Response::view(),
            // jadi dipetakan langsung aja biar nggak "Call to undefined function".
            'status'  => $r['status'] === 'pending' ? 'menunggu' : $r['status'],
        ], Penebusan::bySiswa((int) $id));

        Response::view('siswa/show', [
            'siswa' => [
                'id'         => $siswa['id'],
                'nama'       => $siswa['nama'],
                'kelas'      => $siswa['nama_kelas'],
                'kelas_id'   => $siswa['kelas_id'],
                'absen'      => $siswa['no_absen'],
                'total_poin' => AkumulasiPoin::bySiswa((int) $id),
            ],
            'riwayat_pelanggaran' => $riwayatPelanggaran,
            'riwayat_penebusan'   => $riwayatPenebusan,
            'pesan'               => $flash['message'] ?? null,
        ]);
    }

    // Use case (12): tambah data siswa - Bidang Kesiswaan maupun Guru
    public function tambahSiswa(Request $request): void
    {
        Auth::requireRole(['kesiswaan', 'guru']);

        $nama    = trim((string) $request->input('nama', ''));
        $kelasId = (int) $request->input('kelas_id');
        $noAbsen = (int) $request->input('absen');

        // kelas_id datang dari hidden input yang readonly di form tambah_siswa,
        // tapi tetap divalidasi jaga-jaga ada yang utak-atik lewat DevTools
        $kelas = $kelasId > 0 ? Kelas::findById($kelasId) : null;
        if ($kelas === null) {
            Response::withMessage('/siswa', 'error', 'Kelas tidak ditemukan.');
            return;
        }

        $errors = [];

        if ($nama === '') {
            $errors['nama'] = 'Nama siswa wajib diisi.';
        } elseif (Siswa::isNamaTaken($nama)) {
            // Sesuai alur alternatif use case (12): nama sudah terdaftar
            $errors['nama'] = 'Nama siswa sudah terdaftar.';
        }

        if ($noAbsen <= 0) {
            $errors['absen'] = 'Nomor absen wajib diisi.';
        } elseif (Siswa::isNoAbsenTaken($kelasId, $noAbsen)) {
            // Nomor absen cuma perlu unik DALAM kelas yang sama, bukan unik global
            $errors['absen'] = 'Nomor absen sudah dipakai pada kelas ini.';
        }

        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old']    = ['nama' => $nama, 'absen' => $noAbsen ?: null];
            Response::redirect("/kelas/{$kelasId}/siswa/tambah");
            return;
        }

        Siswa::tambahSiswa($nama, $kelasId, $noAbsen);

        Response::withMessage("/kelas/{$kelasId}/siswa", 'success', 'Data siswa berhasil ditambahkan.');
    }

    // Form edit data siswa (use case 13)
    public function edit(Request $request, string $id): void
    {
        Auth::requireRole(['kesiswaan', 'guru']);

        $siswa = Siswa::findById((int) $id);
        if ($siswa === null) {
            Response::notFound();
            return;
        }

        $errors = $_SESSION['errors'] ?? [];
        $old    = $_SESSION['old'] ?? [];
        unset($_SESSION['errors'], $_SESSION['old']);

        Response::view('siswa/edit', [
            'siswa' => [
                'id'       => $siswa['id'],
                'nama'     => $old['nama'] ?? $siswa['nama'],
                'kelas_id' => $old['kelas_id'] ?? $siswa['kelas_id'],
                'absen'    => $old['absen'] ?? $siswa['no_absen'],
            ],
            'kelasList' => array_map(fn($k) => ['id' => $k['id'], 'nama' => $k['nama_kelas']], Kelas::aktif((int) $siswa['kelas_id'])),
            'errors'    => $errors,
        ]);
    }

    // Use case (13): simpan perubahan data siswa
    public function update(Request $request, string $id): void
    {
        Auth::requireRole(['kesiswaan', 'guru']);

        $siswaLama = Siswa::findById((int) $id);
        if ($siswaLama === null) {
            Response::notFound();
            return;
        }

        $nama    = trim((string) $request->input('nama', ''));
        $kelasId = (int) $request->input('kelas_id');
        $noAbsen = (int) $request->input('absen');

        $errors = [];

        if ($nama === '') {
            $errors['nama'] = 'Nama siswa wajib diisi.';
        } elseif (Siswa::isNamaTaken($nama, (int) $id)) {
            $errors['nama'] = 'Nama sudah dipakai siswa lain.';
        }

        if ($kelasId <= 0 || Kelas::findById($kelasId) === null) {
            $errors['kelas_id'] = 'Kelas wajib dipilih.';
        }

        if ($noAbsen <= 0) {
            $errors['absen'] = 'Nomor absen wajib diisi.';
        } elseif (empty($errors['kelas_id']) && Siswa::isNoAbsenTaken($kelasId, $noAbsen, (int) $id)) {
            $errors['absen'] = 'Nomor absen sudah dipakai pada kelas ini.';
        }

        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old']    = ['nama' => $nama, 'kelas_id' => $kelasId ?: null, 'absen' => $noAbsen ?: null];
            Response::redirect("/siswa/{$id}/edit");
            return;
        }

        Siswa::update((int) $id, $nama, $kelasId, $noAbsen);

        Response::withMessage("/siswa/{$id}", 'success', 'Data siswa berhasil diperbarui.');
    }

    // Use case (14): hapus data siswa
    public function destroy(Request $request, string $id): void
    {
        Auth::requireRole(['kesiswaan', 'guru']);

        $siswa = Siswa::findById((int) $id);
        if ($siswa === null) {
            Response::notFound();
            return;
        }

        $kelasId = (int) $siswa['kelas_id'];

        // ON DELETE CASCADE di schema otomatis bersihin riwayat pelanggaran & penebusan siswa ini
        Siswa::delete((int) $id);

        Response::withMessage("/kelas/{$kelasId}/siswa", 'success', 'Data siswa berhasil dihapus.');
    }
}