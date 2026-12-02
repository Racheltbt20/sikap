<?php
// app/Views/kelas/edit.php
$title = 'Edit Kelas';

include __DIR__ . '/../partials/head.php';
?>
<div class="app page">

  <header class="pagebar">
    <a class="pagebar__back" href="/kelas" aria-label="Kembali">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
    </a>
    <h1 class="pagebar__title">Edit Kelas</h1>
  </header>

  <form class="form" method="post" action="/kelas/<?= (int) $kelas['id'] ?>">
    <?= \App\Core\Csrf::field() ?>
    <input type="hidden" name="_method" value="PUT">

    <div class="form__body">
      <div class="field">
        <label class="field__label" for="nama">Nama Kelas</label>
        <input class="field__input" type="text" id="nama" name="nama"
               value="<?= e($kelas['nama']) ?>" required>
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
    </div>

    <div class="form__actions form__actions--plain">
      <button type="submit" class="btn btn--success">Simpan Perubahan</button>
    </div>
  </form>

</div>
</body>
</html>