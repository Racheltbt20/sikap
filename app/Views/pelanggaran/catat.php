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
$sel = fn($f, $id) => (isset($old[$f]) && (string)$old[$f] === (string)$id) ? ' selected' : '';

$data = [
  'siswa' => $siswa,
  'jenis' => $jenis,
  'old'   => $old,
];

$title = 'Catat Pelanggaran';
include __DIR__ . '/../partials/head.php';
?>
<div class="app page">

    <header class="pagebar">
      <a class="pagebar__back" href="/beranda" aria-label="Kembali">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
      </a>
      <h1 class="pagebar__title">Catat Pelanggaran</h1>
    </header>

    <form class="form" id="formPelanggaran" action="<?= e($action) ?>" method="post" enctype="multipart/form-data" novalidate>
      <?= \App\Core\Csrf::field() ?>
      <div class="form__body">

        <div class="field<?= $err('kelas_id') ?>">
          <label class="field__label" for="kelas_id">Kelas</label>
          <select class="field__select" id="kelas_id" name="kelas_id" required>
            <option value="">Pilih kelas siswa</option>
            <?php foreach ($kelas as $k): ?>
              <option value="<?= e($k['id']) ?>"<?= $sel('kelas_id', $k['id']) ?>><?= e($k['nama']) ?></option>
            <?php endforeach; ?>
          </select>
          <p class="field__error" id="err-kelas_id"><?= e($errors['kelas_id'] ?? '') ?></p>
        </div>

        <div class="field<?= $err('siswa_id') ?>">
          <label class="field__label" for="siswa_id">Nama Siswa</label>
          <select class="field__select" id="siswa_id" name="siswa_id" required>
            <option value="">Pilih nama siswa</option>
          </select>
          <p class="field__error" id="err-siswa_id"><?= e($errors['siswa_id'] ?? '') ?></p>
        </div>

        <div class="field<?= $err('kategori_id') ?>">
          <label class="field__label" for="kategori_id">Kategori Pelanggaran</label>
          <select class="field__select" id="kategori_id" name="kategori_id" required>
            <option value="">Pilih kategori</option>
            <?php foreach ($kategori as $k): ?>
              <option value="<?= e($k) ?>"<?= $sel('kategori', $k) ?>><?= e($k) ?></option>
            <?php endforeach; ?>
          </select>
          <p class="field__error" id="err-kategori_id"><?= e($errors['kategori_id'] ?? '') ?></p>
        </div>

        <div class="field-row">
          <div class="field<?= $err('jenis_pelanggaran_id') ?>">
            <label class="field__label" for="jenis_id">Jenis Pelanggaran</label>
            <select class="field__select" id="jenis_id" name="jenis_pelanggaran_id" required>
              <option value="">Pilih jenis</option>
            </select>
            <p class="field__error" id="err-jenis_id"><?= e($errors['jenis_pelanggaran_id'] ?? '') ?></p>
          </div>
          <div class="field field--poin">
            <label class="field__label" for="poin">Poin</label>
            <input class="poin-box" type="text" id="poin" placeholder="Poin" readonly tabindex="-1" aria-readonly="true">
          </div>
        </div>

        <div class="field<?= $err('foto_bukti') ?>">
          <span class="field__label" id="lbl-bukti">Foto Bukti (opsional)</span>
          <label class="upload" id="upload" aria-labelledby="lbl-bukti">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 5h6"/><path d="M19 2v6"/><path d="M21 11.5V19a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h7.5"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/><circle cx="9" cy="9" r="2"/></svg>
            <input type="file" name="foto_bukti" id="bukti" accept="image/*">
            <img class="upload__preview" id="preview" alt="Pratinjau foto bukti" hidden>
          </label>
          <p class="field__error" id="err-foto_bukti"><?= e($errors['foto_bukti'] ?? '') ?></p>
        </div>

      </div>

      <div class="form__actions">
        <button class="btn" type="submit">Simpan</button>
      </div>
    </form>
  </div>

  <script>
    const DATA = <?= json_encode($data, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?>;

    const $ = (id) => document.getElementById(id);
    const kelas = $('kelas_id'), siswa = $('siswa_id'), kategori = $('kategori_id'),
          jenis = $('jenis_id'), poin = $('poin');

    function isi(select, items, placeholder, terpilih) {
      select.innerHTML = '';
      select.add(new Option(placeholder, ''));
      items.forEach(i => select.add(new Option(i.nama, i.id)));
      select.value = terpilih ? String(terpilih) : '';
    }

    function tampilkanPoin() {
      const j = DATA.jenis.find(x => String(x.id) === jenis.value);
      poin.value = j ? '+ ' + j.poin : '';
      poin.classList.toggle('is-filled', !!j);
    }

    function setError(id, pesan) {
      const el = $('err-' + id), kolom = $(id);
      el.textContent = pesan;
      el.parentElement.classList.toggle('has-error', pesan !== '');
      kolom.setAttribute('aria-invalid', pesan !== '');
    }

    kelas.addEventListener('change', () => {
      isi(siswa, DATA.siswa.filter(s => String(s.kelas_id) === kelas.value), 'Pilih nama siswa');
      setError('kelas_id', ''); setError('siswa_id', '');
    });
    siswa.addEventListener('change', () => setError('siswa_id', ''));

    kategori.addEventListener('change', () => {
      isi(jenis, DATA.jenis.filter(j => j.kategori === kategori.value), 'Pilih jenis');
      tampilkanPoin();
      setError('kategori_id', ''); setError('jenis_id', '');
    });
    jenis.addEventListener('change', () => { tampilkanPoin(); setError('jenis_id', ''); });

    isi(siswa, DATA.siswa.filter(s => String(s.kelas_id) === kelas.value), 'Pilih nama siswa', DATA.old.siswa_id);
    isi(jenis, DATA.jenis.filter(j => j.kategori === kategori.value), 'Pilih jenis', DATA.old.jenis_pelanggaran_id);
    tampilkanPoin();

    $('formPelanggaran').addEventListener('submit', (ev) => {
      const aturan = [
        ['kelas_id',    kelas.value === '',                         'Kelas wajib dipilih'],
        ['siswa_id',    siswa.value === '',                         'Nama siswa wajib dipilih'],
        ['kategori_id', kategori.value === '',                      'Kategori wajib dipilih'],
        ['jenis_id',    kategori.value !== '' && jenis.value === '', 'Jenis pelanggaran wajib dipilih'],
      ];
      let salah = false;
      aturan.forEach(([id, gagal, pesan]) => { setError(id, gagal ? pesan : ''); salah = salah || gagal; });
      if (salah || jenis.value === '') {
        ev.preventDefault();
        const pertama = document.querySelector('.has-error select');
        if (pertama) pertama.focus();
      }
    });

    $('bukti').addEventListener('change', (ev) => {
      const file = ev.target.files[0], img = $('preview');
      if (file) {
        img.src = URL.createObjectURL(file);
        img.hidden = false;
      } else {
        img.hidden = true;
      }
    });
  </script>
</body>
</html>