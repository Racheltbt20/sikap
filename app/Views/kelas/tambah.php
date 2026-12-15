<?php
// app/Views/kelas/tambah.php
$guruList      = $guruList ?? [];
$daftarTingkat = $daftarTingkat ?? [];
$old           = $old ?? [];
$errors        = $errors ?? [];

$err = fn($k) => isset($errors[$k]) ? ' has-error' : '';
$waliLama    = (string) ($old['wali_id'] ?? '');
$tingkatLama = (string) ($old['tingkat'] ?? '');

$title = 'Tambah Kelas';
include __DIR__ . '/../partials/head.php';
?>
<div class="app page">

  <header class="pagebar">
    <a href="/kelas" class="pagebar__back" aria-label="Kembali" onclick="return pagebarBack(event, '/kelas')">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
    </a>
    <h1 class="pagebar__title">Tambah Kelas</h1>
  </header>

  <form class="form form--edit" method="post" action="/kelas" data-ajax-submit>
    <?= \App\Core\Csrf::field() ?>
    <div class="form__body">

      <div class="field-row">
        <div class="field field--tingkat<?= $err('tingkat') ?>">
          <label class="field__label" for="tingkat">Tingkat</label>
          <div class="field__control">
            <select class="field__select" id="tingkat" name="tingkat" required>
              <option value="" disabled <?= $tingkatLama === '' ? 'selected' : '' ?>>--</option>
              <?php foreach ($daftarTingkat as $t): ?>
                <option value="<?= e($t) ?>" <?= $tingkatLama === $t ? 'selected' : '' ?>><?= e($t) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <p class="field__error"><?= e($errors['tingkat'] ?? '') ?></p>
        </div>

        <div class="field<?= $err('nama_sisa') ?>">
          <label class="field__label" for="nama_sisa">Nama Kelas</label>
          <div class="field__control">
            <input class="field__input" type="text" id="nama_sisa" name="nama_sisa"
                   placeholder="Contoh: IPA 2"
                   value="<?= e($old['nama_sisa'] ?? '') ?>" required>
          </div>
          <p class="field__error"><?= e($errors['nama_sisa'] ?? '') ?></p>
        </div>
      </div>

      <div class="field<?= $err('wali_id') ?>">
        <label class="field__label" for="wali_id">Wali Kelas</label>
        <div class="field__control">
          <select class="field__select" id="wali_id" name="wali_id" required>
            <option value="" disabled <?= $waliLama === '' ? 'selected' : '' ?>>-- Pilih wali kelas --</option>
            <?php foreach ($guruList as $g): ?>
              <option value="<?= e($g['id']) ?>" <?= $waliLama === (string) $g['id'] ? 'selected' : '' ?>><?= e($g['nama']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <p class="field__error"><?= e($errors['wali_id'] ?? '') ?></p>
      </div>

    </div>

    <div class="form__actions form__actions--plain">
      <button type="submit" class="btn">Simpan</button>
    </div>
  </form>
</div>
</body>
</html>