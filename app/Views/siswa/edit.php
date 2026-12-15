<?php
// app/Views/siswa/edit.php
// Dipanggil dari SiswaController::edit() -> GET /siswa/{id}/edit
// Variabel dari controller:
//   $siswa     = ['id','nama','kelas_id','absen']
//   $kelasList = [ ['id','nama'], ... ]
//   $errors    = ['nama' => '...', 'kelas_id' => '...', 'absen' => '...'] (opsional)
$siswa     = $siswa ?? ['id' => 0, 'nama' => '', 'kelas_id' => 0, 'absen' => 0];
$kelasList = $kelasList ?? [];
$errors    = $errors ?? [];

$err = fn($k) => isset($errors[$k]) ? ' has-error' : '';

$title = 'Edit Data Siswa';
include __DIR__ . '/../partials/head.php';
?>
<div class="app page">

  <header class="pagebar">
    <a class="pagebar__back" href="/kelas/<?= urlencode((string) $siswa['kelas_id']) ?>/siswa" aria-label="Kembali" onclick="return pagebarBack(event, '/kelas/<?= urlencode((string) $siswa['kelas_id']) ?>/siswa')">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
    </a>
    <h1 class="pagebar__title">Edit Data Siswa</h1>
  </header>

  <form class="form" method="post" action="/siswa/<?= (int) $siswa['id'] ?>" data-ajax-submit>
    <?= \App\Core\Csrf::field() ?>
    <input type="hidden" name="_method" value="PUT">

    <div class="form__body">
      <div class="field<?= $err('nama') ?>">
        <label class="field__label" for="nama">Nama Siswa</label>
        <input class="field__input" type="text" id="nama" name="nama"
               value="<?= e($siswa['nama']) ?>" required>
        <p class="field__error"><?= e($errors['nama'] ?? '') ?></p>
      </div>

      <div class="field<?= $err('kelas_id') ?>">
        <label class="field__label" for="kelas">Kelas</label>
        <select class="field__select" id="kelas" name="kelas_id" required>
          <?php foreach ($kelasList as $k): ?>
            <option value="<?= e($k['id']) ?>" <?= (string) $k['id'] === (string) $siswa['kelas_id'] ? 'selected' : '' ?>>
              <?= e($k['nama']) ?>
            </option>
          <?php endforeach; ?>
        </select>
        <p class="field__error"><?= e($errors['kelas_id'] ?? '') ?></p>
      </div>

      <div class="field<?= $err('absen') ?>">
        <label class="field__label" for="absen">Nomor Absen</label>
        <input class="field__input" type="number" id="absen" name="absen"
               min="1" step="1" inputmode="numeric" value="<?= (int) $siswa['absen'] ?>" required>
        <p class="field__error"><?= e($errors['absen'] ?? '') ?></p>
      </div>
    </div>

    <div class="form__actions form__actions--plain">
      <button type="submit" class="btn">Simpan</button>
    </div>
  </form>

</div>
</body>
</html> 