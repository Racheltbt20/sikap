<?php
// app/Views/pelanggaran/catat.php
$kelas    = $kelas ?? [];
$siswa    = $siswa ?? [];
$kategori = $kategori ?? [];
$jenis    = $jenis ?? [];
$errors   = $errors ?? [];
$old      = $old ?? [];
$action   = $action ?? '/pelanggaran';

$err = fn($f) => isset($errors[$f]) ? ' has-error' : '';

$data = ['kelas' => $kelas, 'siswa' => $siswa, 'kategori' => $kategori, 'jenis' => $jenis, 'old' => $old];

$title = 'Catat Pelanggaran';
include __DIR__ . '/../partials/head.php';
?>
  <div class="app page">

    <header class="pagebar">
      <a class="pagebar__back" href="/beranda" aria-label="Kembali" onclick="return pagebarBack(event, '/beranda')">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
      </a>
      <h1 class="pagebar__title">Catat Pelanggaran</h1>
    </header>

    <form class="form" id="formPelanggaran" action="<?= e($action) ?>" method="post" enctype="multipart/form-data" novalidate data-ajax-submit>
      <?= \App\Core\Csrf::field() ?>
      <div class="form__body">

        <div class="field<?= $err('kelas_id') ?>">
          <label class="field__label" for="kelas_cari">Pilih Kelas</label>
          <div class="combobox" id="comboKelas">
            <input class="field__input" type="text" id="kelas_cari"
                   role="combobox" aria-expanded="false" aria-controls="kelas_list"
                   aria-autocomplete="list" autocomplete="off" placeholder="Pilih kelas">
            <input type="hidden" id="kelas_id" name="kelas_id">
            <ul class="combobox__list" id="kelas_list" role="listbox" hidden></ul>
          </div>
          <p class="field__error" id="err-kelas_id"><?= e($errors['kelas_id'] ?? '') ?></p>
        </div>

        <div class="field<?= $err('siswa_id') ?>">
          <label class="field__label" for="siswa_cari">Pilih Siswa</label>
          <div class="combobox" id="comboSiswa">
            <input class="field__input" type="text" id="siswa_cari" disabled
                   role="combobox" aria-expanded="false" aria-controls="siswa_list"
                   aria-autocomplete="list" autocomplete="off" placeholder="Pilih kelas">
            <input type="hidden" id="siswa_id" name="siswa_id">
            <ul class="combobox__list" id="siswa_list" role="listbox" hidden></ul>
          </div>
          <p class="field__error" id="err-siswa_id"><?= e($errors['siswa_id'] ?? '') ?></p>
        </div>

        <div class="field<?= $err('kategori_id') ?>">
          <label class="field__label" for="kategori_cari">Kategori Pelanggaran</label>
          <div class="combobox" id="comboKategori">
            <input class="field__input" type="text" id="kategori_cari"
                   role="combobox" aria-expanded="false" aria-controls="kategori_list"
                   aria-autocomplete="list" autocomplete="off" placeholder="Pilih kategori">
            <input type="hidden" id="kategori_id" name="kategori_id">
            <ul class="combobox__list" id="kategori_list" role="listbox" hidden></ul>
          </div>
          <p class="field__error" id="err-kategori_id"><?= e($errors['kategori_id'] ?? '') ?></p>
        </div>

        <div class="field-row">
          <div class="field<?= $err('jenis_pelanggaran_id') ?>">
            <label class="field__label" for="jenis_cari">Jenis Pelanggaran</label>
            <div class="combobox" id="comboJenis">
              <input class="field__input" type="text" id="jenis_cari" disabled
                     role="combobox" aria-expanded="false" aria-controls="jenis_list"
                     aria-autocomplete="list" autocomplete="off" placeholder="Pilih kategori">
              <input type="hidden" id="jenis_id" name="jenis_pelanggaran_id">
              <ul class="combobox__list" id="jenis_list" role="listbox" hidden></ul>
            </div>
            <p class="field__error" id="err-jenis_id"><?= e($errors['jenis_pelanggaran_id'] ?? '') ?></p>
          </div>
          <div class="field field--poin">
            <label class="field__label" for="poin">Poin</label>
            <input class="poin-box" type="text" id="poin" placeholder="Poin" readonly tabindex="-1" aria-readonly="true">
          </div>
        </div>

        <div class="field<?= $err('foto_bukti') ?>">
          <span class="field__label" id="lbl-bukti">Foto Bukti (opsional)</span>
          <div class="upload" id="upload">
<input class="upload__input" type="file" name="foto_bukti" id="bukti" accept="image/jpeg,image/png">
            <label class="upload__pick" for="bukti">
              <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 8h4l2-3h6l2 3h4v12H3z"/><circle cx="12" cy="13" r="4"/></svg>
              <span>Ambil atau pilih foto</span>
              <small>JPG atau PNG, maksimal 5 MB</small>
            </label>
            <div class="upload__result" id="uploadResult" hidden>
              <img class="upload__img" id="preview" alt="Pratinjau foto bukti" data-zoom tabindex="0" role="button">
              <span class="upload__hint">Ketuk foto untuk memperbesar</span>
              <button type="button" class="upload__hapus" id="uploadHapus" aria-label="Hapus foto">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><path d="M10 11v6"/><path d="M14 11v6"/></svg>
              </button>
            </div>
          </div>

      </div>

      <div class="form__actions">
        <button class="btn" type="submit">Simpan</button>
      </div>
    </form>
  </div>

  <script type="application/json" id="data-pelanggaran"><?= json_encode($data, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?></script>
  <script src="/assets/js/combobox.js"></script>
  <script src="/assets/js/pelanggaran-catat.js"></script>
  <script src="/assets/js/foto-bukti.js?v=2"></script>
  <script src="/assets/js/foto-viewer.js?v=1"></script>
</body>
</html>