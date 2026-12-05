<?php
// app/Views/jenis-pelanggaran/edit.php
// Variabel dari controller:
//   $jenis        = ['id','kategori','nama','poin']
//   $kategoriList = ['Kedisiplinan', ...]
//   $old / $errors -> sama kayak tambah.php
$jenis        = $jenis ?? ['id' => 0, 'kategori' => '', 'nama' => '', 'poin' => 0];
$kategoriList = $kategoriList ?? [];
$old    = $old ?? [];
$errors = $errors ?? [];

$err = fn($k) => isset($errors[$k]) ? ' has-error' : '';

$kategoriTerpilih = $old['kategori'] ?? $jenis['kategori'];
$namaTampil       = $old['nama'] ?? $jenis['nama'];
$poinTampil       = $old['poin'] ?? $jenis['poin'];

$title = 'Edit Jenis Pelanggaran';
include __DIR__ . '/../partials/head.php';
?>
<div class="app">
  <div class="page page--full">

    <header class="pagebar">
      <a href="/jenis-pelanggaran" class="pagebar__back" aria-label="Kembali">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
      </a>
      <h1 class="pagebar__title">Edit Jenis Pelanggaran</h1>
    </header>

    <form class="form form--edit" method="post" action="/jenis-pelanggaran/<?= (int) $jenis['id'] ?>">
      <?= \App\Core\Csrf::field() ?>
      <input type="hidden" name="_method" value="PUT">
      <div class="form__body">

        <div class="field<?= $err('kategori') ?>">
          <label class="field__label" for="kategori">Kategori Pelanggaran</label>
          <div class="field__control">
            <select class="field__select" id="kategori" name="kategori" required>
              <?php foreach ($kategoriList as $k): ?>
                <option value="<?= e($k) ?>" <?= $kategoriTerpilih === $k ? 'selected' : '' ?>><?= e($k) ?></option>
              <?php endforeach; ?>
              <option value="__baru__" <?= $kategoriTerpilih === '__baru__' ? 'selected' : '' ?>>+ Tambah Kategori Baru</option>
            </select>
          </div>
          <p class="field__error"><?= e($errors['kategori'] ?? '') ?></p>
        </div>

        <div class="field<?= $err('kategori_baru') ?>" id="field-kategori-baru" hidden>
          <label class="field__label" for="kategori_baru">Nama Kategori Baru</label>
          <div class="field__control">
            <input class="field__input" type="text" id="kategori_baru" name="kategori_baru"
                   placeholder="Contoh: Kebersihan" value="<?= e($old['kategori_baru'] ?? '') ?>">
          </div>
          <p class="field__error"><?= e($errors['kategori_baru'] ?? '') ?></p>
        </div>

        <div class="field<?= $err('nama') ?>">
          <label class="field__label" for="nama">Nama Pelanggaran</label>
          <div class="field__control">
            <input class="field__input" type="text" id="nama" name="nama"
                   value="<?= e($namaTampil) ?>" required>
          </div>
          <p class="field__error"><?= e($errors['nama'] ?? '') ?></p>
        </div>

        <div class="field<?= $err('poin') ?>">
          <label class="field__label" for="poin">Poin</label>
          <div class="field__control">
            <input class="field__input" type="number" id="poin" name="poin"
                   min="0.01" step="0.01" inputmode="decimal"
                   value="<?= e($poinTampil) ?>" required>
          </div>
          <p class="field__error"><?= e($errors['poin'] ?? '') ?></p>
        </div>

      </div>

      <div class="form__actions form__actions--plain">
        <button type="submit" class="btn">Simpan</button>
      </div>
    </form>
  </div>
</div>

<script>
(function () {
  var sel = document.getElementById('kategori');
  var box = document.getElementById('field-kategori-baru');
  var input = document.getElementById('kategori_baru');

  function sinkron() {
    var baru = sel.value === '__baru__';
    box.hidden = !baru;
    input.required = baru;
    if (!baru) input.value = '';
  }
  sel.addEventListener('change', sinkron);
  sinkron();
})();
</script>
</body>
</html>