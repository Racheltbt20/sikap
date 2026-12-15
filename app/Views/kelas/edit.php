<?php
// app/Views/kelas/edit.php
$kelas         = $kelas ?? ['id' => 0, 'nama' => '', 'wali_id' => null];
$guru          = $guru ?? [];
$daftarTingkat = $daftarTingkat ?? [];

$title = 'Edit Kelas';
include __DIR__ . '/../partials/head.php';
?>
<div class="app page">

  <header class="pagebar">
    <a class="pagebar__back" href="/kelas" aria-label="Kembali" onclick="return pagebarBack(event, '/kelas')">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
    </a>
    <h1 class="pagebar__title">Edit Kelas</h1>
  </header>

  <form class="form" method="post" action="/kelas/<?= (int) $kelas['id'] ?>" data-ajax-submit>
    <?= \App\Core\Csrf::field() ?>
    <input type="hidden" name="_method" value="PUT">

    <div class="form__body">
      <div class="field-row">
        <div class="field field--tingkat">
          <label class="field__label" for="tingkat">Tingkat</label>
          <select class="field__select" id="tingkat" name="tingkat" required>
            <?php foreach ($daftarTingkat as $t): ?>
              <option value="<?= e($t) ?>" <?= $kelas['tingkat'] === $t ? 'selected' : '' ?>><?= e($t) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="field">
          <label class="field__label" for="nama_sisa">Nama Kelas</label>
          <input class="field__input" type="text" id="nama_sisa" name="nama_sisa"
                 value="<?= e($kelas['nama_sisa']) ?>" required>
        </div>
      </div>

      <div class="field">
        <label class="field__label" for="wali">Wali Kelas</label>
        <select class="field__select" id="wali" name="wali_id" required>
          <option value="0" <?= $kelas['wali_id'] === null ? 'selected' : '' ?>>-- Kosongkan wali kelas --</option>
          <?php foreach ($guru as $g): ?>
          <option value="<?= (int) $g['id'] ?>" <?= (int) $g['id'] === (int) $kelas['wali_id'] ? 'selected' : '' ?>>
            <?= e($g['nama']) ?>
          </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="field">
        <label class="switch">
          <input type="checkbox" name="aktif" value="1" <?= !empty($kelas['aktif']) ? 'checked' : '' ?>>
          <span class="switch__track" aria-hidden="true"></span>
          <span class="switch__text">Kelas aktif</span>
        </label>
        <p class="field__hint">Nonaktifkan jika kelas ini sudah tidak digunakan. Wali kelas akan dilepas dari kelas ini.</p>
      </div>
    </div>

    <div class="form__actions form__actions--plain">
      <button type="submit" class="btn">Simpan</button>
    </div>
  </form>

</div>
</body>
</html>