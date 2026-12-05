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
$sel = fn($f, $id) => (isset($old[$f]) && (string) $old[$f] === (string) $id) ? ' selected' : '';

$data = ['siswa' => $siswa, 'jenis' => $jenis, 'old' => $old];

$title = 'Catat Penebusan';
include __DIR__ . '/../partials/head.php';
?>
  <div class="app page">

    <header class="pagebar">
      <a class="pagebar__back" href="<?= e($kembali) ?>" aria-label="Kembali">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
      </a>
      <h1 class="pagebar__title">Catat Penebusan</h1>
    </header>

    <form class="form" id="formPenebusan" action="<?= e($action) ?>" method="post" novalidate>
      <?= \App\Core\Csrf::field() ?>
      <div class="form__body">

        <div class="field<?= $err('kelas_id') ?>">
          <label class="field__label" for="kelas_id">Pilih Kelas</label>
          <select class="field__select" id="kelas_id" name="kelas_id" required>
            <option value="">Pilih kelas siswa</option>
            <?php foreach ($kelas as $k): ?>
              <option value="<?= e($k['id']) ?>"<?= $sel('kelas_id', $k['id']) ?>><?= e($k['nama']) ?></option>
            <?php endforeach; ?>
          </select>
          <p class="field__error" id="err-kelas_id"><?= e($errors['kelas_id'] ?? '') ?></p>
        </div>

        <div class="field<?= $err('siswa_id') ?>">
          <label class="field__label" for="siswa_id">Pilih Siswa</label>
          <select class="field__select" id="siswa_id" name="siswa_id" required>
            <option value="">Pilih nama siswa</option>
          </select>
          <p class="field__error" id="err-siswa_id"><?= e($errors['siswa_id'] ?? '') ?></p>
        </div>

        <div class="field-row">
          <div class="field<?= $err('jenis_penebusan_id') ?>">
            <label class="field__label" for="jenis_id">Tugas Penebusan</label>
            <select class="field__select" id="jenis_id" name="jenis_penebusan_id" required>
              <option value="">Pilih tugas penebusan</option>
            </select>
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

  <script>
    const DATA = <?= json_encode($data, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?>;

    const $ = (id) => document.getElementById(id);
    const kelas = $('kelas_id'), siswa = $('siswa_id'), jenis = $('jenis_id'), poin = $('poin');

    function isi(select, items, placeholder, terpilih) {
      select.innerHTML = '';
      select.add(new Option(placeholder, ''));
      items.forEach(i => select.add(new Option(i.nama, i.id)));
      select.value = terpilih ? String(terpilih) : '';
    }

    // Poin siswa yang terpilih sekarang, buat nyaring tugas mana yang boleh dipilih
    // (lihat diskusi soal "nabung poin penebusan" - nggak boleh ada tugas yang
    // poinnya lebih besar dari poin yang beneran tersedia)
    function poinSiswaTerpilih() {
      const s = DATA.siswa.find(x => String(x.id) === siswa.value);
      return s ? Number(s.poin_tersedia) : 0;
    }

    function tampilkanPoin() {
      const j = DATA.jenis.find(x => String(x.id) === jenis.value);
      poin.value = j ? '-' + j.poin : '';
      poin.classList.toggle('is-filled', !!j);
    }

    // Dropdown tugas penebusan: SEMUA tugas ditampilin (berapapun poinnya), selama
    // siswa yang dipilih masih punya sisa poin. Kalau sisa poinnya 0, dropdown kosong.
    function filterJenis(terpilih) {
      const tersedia = poinSiswaTerpilih();
      const valid = tersedia > 0 ? DATA.jenis : [];
      isi(jenis, valid, 'Pilih tugas penebusan', terpilih);
      tampilkanPoin();
    }

    function setError(id, pesan) {
      const el = $('err-' + id);
      el.textContent = pesan;
      el.parentElement.classList.toggle('has-error', pesan !== '');
      $(id).setAttribute('aria-invalid', pesan !== '');
    }

    kelas.addEventListener('change', () => {
      isi(siswa, DATA.siswa.filter(s => String(s.kelas_id) === kelas.value), 'Pilih nama siswa');
      filterJenis();
      setError('kelas_id', ''); setError('siswa_id', '');
    });

    siswa.addEventListener('change', () => {
      filterJenis();
      setError('siswa_id', '');
    });

    jenis.addEventListener('change', () => { tampilkanPoin(); setError('jenis_id', ''); });

    isi(siswa, DATA.siswa.filter(s => String(s.kelas_id) === kelas.value), 'Pilih nama siswa', DATA.old.siswa_id);
    filterJenis(DATA.old.jenis_penebusan_id);

    $('formPenebusan').addEventListener('submit', (ev) => {
      const aturan = [
        ['kelas_id', kelas.value === '', 'Kelas wajib dipilih'],
        ['siswa_id', siswa.value === '', 'Nama siswa wajib dipilih'],
        ['jenis_id', jenis.value === '', 'Tugas penebusan wajib dipilih'],
      ];
      let salah = false;
      aturan.forEach(([id, gagal, pesan]) => { setError(id, gagal ? pesan : ''); salah = salah || gagal; });
      if (salah) {
        ev.preventDefault();
        const pertama = document.querySelector('.has-error select');
        if (pertama) pertama.focus();
      }
    });
  </script>
</body>
</html>