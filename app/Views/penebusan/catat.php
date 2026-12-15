<?php
// app/Views/penebusan/catat.php
$kelas   = $kelas ?? [];
$siswa   = $siswa ?? [];
$jenis   = $jenis ?? [];
$errors  = $errors ?? [];
$old     = $old ?? [];
$action  = $action ?? '/penebusan';
$kembali = $kembali ?? '/beranda';

$err = fn($f) => isset($errors[$f]) ? ' has-error' : '';

$data = ['kelas' => $kelas, 'siswa' => $siswa, 'jenis' => $jenis, 'old' => $old];

$title = 'Catat Penebusan';
include __DIR__ . '/../partials/head.php';
?>
  <div class="app page">

    <header class="pagebar">
      <a class="pagebar__back" href="<?= e($kembali) ?>" aria-label="Kembali" onclick="return pagebarBack(event, '<?= e($kembali) ?>')">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
      </a>
      <h1 class="pagebar__title">Catat Penebusan</h1>
    </header>

    <form class="form" id="formPenebusan" action="<?= e($action) ?>" method="post" novalidate data-ajax-submit>
      <?= \App\Core\Csrf::field() ?>
      <div class="form__body">

        <div class="field<?= $err('kelas_id') ?>">
          <label class="field__label" for="kelas_cari">Pilih Kelas</label>
          <div class="combobox" id="comboKelas">
            <input class="field__input" type="text" id="kelas_cari"
                   role="combobox" aria-expanded="false" aria-controls="kelas_list"
                   aria-autocomplete="list" autocomplete="off" placeholder="Pilih kelas...">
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
                   aria-autocomplete="list" autocomplete="off" placeholder="Pilih kelas dulu">
            <input type="hidden" id="siswa_id" name="siswa_id">
            <ul class="combobox__list" id="siswa_list" role="listbox" hidden></ul>
          </div>
          <p class="field__error" id="err-siswa_id"><?= e($errors['siswa_id'] ?? '') ?></p>
        </div>

        <div class="field-row">
          <div class="field<?= $err('jenis_penebusan_id') ?>">
            <label class="field__label" for="jenis_cari">Tugas Penebusan</label>
            <div class="combobox" id="comboJenis">
              <input class="field__input" type="text" id="jenis_cari" disabled
                     role="combobox" aria-expanded="false" aria-controls="jenis_list"
                     aria-autocomplete="list" autocomplete="off" placeholder="Pilih siswa dulu">
              <input type="hidden" id="jenis_id" name="jenis_penebusan_id">
              <ul class="combobox__list" id="jenis_list" role="listbox" hidden></ul>
            </div>
            <p class="field__error" id="err-jenis_id"><?= e($errors['jenis_penebusan_id'] ?? '') ?></p>
          </div>
          <div class="field field--poin">
            <label class="field__label" for="poin">Poin</label>
            <input class="poin-box poin-box--ok" type="text" id="poin" placeholder="Poin" readonly tabindex="-1" aria-readonly="true">
          </div>
        </div>

      </div>

      <div class="form__actions">
        <button class="btn" type="submit">Simpan</button>
      </div>
    </form>
  </div>

  <script type="application/json" id="data-penebusan"><?= json_encode($data, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?></script>
  <script src="/assets/js/combobox.js"></script>
  <script src="/assets/js/penebusan-catat.js"></script>
</body>
</html>