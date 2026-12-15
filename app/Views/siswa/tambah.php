<?php
// app/Views/siswa/tambah.php
// Dipanggil dari SiswaController::create() -> GET /kelas/{idKelas}/siswa/tambah
// Variabel dari controller:
//   $kelas  = ['id','nama']
//   $old    = ['nama','absen']  (opsional, kalau validasi gagal)
//   $errors = ['nama' => '...', 'absen' => '...'] (opsional)
$kelas  = $kelas ?? ['id' => 0, 'nama' => ''];
$old    = $old ?? [];
$errors = $errors ?? [];

$err = fn($k) => isset($errors[$k]) ? ' has-error' : '';

$title = 'Tambah Siswa';
include __DIR__ . '/../partials/head.php';
?>
<div class="app">
  <div class="page page--full">

    <header class="pagebar">
      <a href="/kelas/<?= urlencode((string) $kelas['id']) ?>/siswa" class="pagebar__back" aria-label="Kembali" onclick="return pagebarBack(event, '/kelas/<?= urlencode((string) $kelas['id']) ?>/siswa')">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
      </a>
      <h1 class="pagebar__title">Tambah Siswa</h1>
    </header>

    <form class="form form--edit" method="POST" action="/siswa" data-ajax-submit>
      <?= \App\Core\Csrf::field() ?>
      <input type="hidden" name="kelas_id" value="<?= e($kelas['id']) ?>">
      <div class="form__body">

        <div class="field">
          <span class="field__label" id="label-kelas">Kelas</span>
          <div class="field__static" aria-labelledby="label-kelas"><?= e($kelas['nama']) ?></div>
        </div>

        <div class="field<?= $err('nama') ?>">
          <label class="field__label" for="nama">Nama</label>
          <div class="field__control">
            <input class="field__input" type="text" id="nama" name="nama"
                   placeholder="Masukkan nama siswa"
                   value="<?= e($old['nama'] ?? '') ?>" required>
          </div>
          <p class="field__error"><?= e($errors['nama'] ?? '') ?></p>
        </div>

        <div class="field<?= $err('absen') ?>">
          <label class="field__label" for="absen">Nomor Absen</label>
          <div class="field__control">
            <input class="field__input" type="number" id="absen" name="absen"
                   placeholder="Contoh: 35" min="1" step="1" inputmode="numeric"
                   value="<?= e($old['absen'] ?? '') ?>" required>
          </div>
          <p class="field__error"><?= e($errors['absen'] ?? '') ?></p>
        </div>

      </div>

      <div class="form__actions form__actions--plain">
        <button type="submit" class="btn">Simpan</button>
      </div>
    </form>
  </div>
</div>
</body>
</html>