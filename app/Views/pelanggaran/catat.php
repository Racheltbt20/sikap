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
      <a class="pagebar__back" href="/beranda" aria-label="Kembali">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
      </a>
      <h1 class="pagebar__title">Catat Pelanggaran</h1>
    </header>

    <form class="form" id="formPelanggaran" action="<?= e($action) ?>" method="post" enctype="multipart/form-data" novalidate>
      <?= \App\Core\Csrf::field() ?>
      <div class="form__body">

        <div class="field<?= $err('kelas_id') ?>">
          <label class="field__label" for="kelas_cari">Pilih Kelas</label>
          <div class="combobox" id="comboKelas">
            <input class="field__input" type="text" id="kelas_cari"
                   role="combobox" aria-expanded="false" aria-controls="kelas_list"
                   aria-autocomplete="list" autocomplete="off" placeholder="Cari / pilih kelas...">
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

        <div class="field<?= $err('kategori_id') ?>">
          <label class="field__label" for="kategori_cari">Kategori Pelanggaran</label>
          <div class="combobox" id="comboKategori">
            <input class="field__input" type="text" id="kategori_cari"
                   role="combobox" aria-expanded="false" aria-controls="kategori_list"
                   aria-autocomplete="list" autocomplete="off" placeholder="Cari / pilih kategori...">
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
                     aria-autocomplete="list" autocomplete="off" placeholder="Pilih kategori dulu">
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
    const KATEGORI_ITEMS = DATA.kategori.map(k => ({ id: k, nama: k }));

    const $ = (id) => document.getElementById(id);
    const poin = $('poin');

    function esc(teks) {
      return String(teks).replace(/[<>&]/g, c => ({ '<': '&lt;', '>': '&gt;', '&': '&amp;' }[c]));
    }

    function setError(targetId, errId, pesan) {
      const el = $(errId);
      el.textContent = pesan;
      el.parentElement.classList.toggle('has-error', pesan !== '');
      $(targetId).setAttribute('aria-invalid', pesan !== '');
    }

    // Builder combobox generik: sama persis kayak di Catat Penebusan
    function buatCombobox({ cariId, listId, renderItem, itemsFn, kosongTeksFn, onPilih }) {
      const cari = $(cariId), list = $(listId);
      let activeIndex = -1;

      function render(items) {
        list.innerHTML = '';
        activeIndex = -1;
        if (items.length === 0) {
          const li = document.createElement('li');
          li.className = 'combobox__empty';
          li.textContent = kosongTeksFn();
          list.appendChild(li);
          return;
        }
        items.forEach(item => {
          const li = document.createElement('li');
          li.className = 'combobox__item';
          li.setAttribute('role', 'option');
          li.innerHTML = renderItem(item);
          li.addEventListener('mousedown', (ev) => { ev.preventDefault(); pilih(item); });
          list.appendChild(li);
        });
      }

      function pilih(item) {
        cari.value = item ? item.nama : '';
        tutup();
        onPilih(item);
      }

      function buka() {
        if (cari.disabled) return;
        render(itemsFn(cari.value.trim().toLowerCase()));
        list.hidden = false;
        cari.setAttribute('aria-expanded', 'true');
      }

      function tutup() {
        list.hidden = true;
        cari.setAttribute('aria-expanded', 'false');
      }

      function pindahAktif(delta) {
        const items = [...list.querySelectorAll('.combobox__item')];
        if (items.length === 0) return;
        items[activeIndex]?.classList.remove('is-active');
        activeIndex = (activeIndex + delta + items.length) % items.length;
        items[activeIndex].classList.add('is-active');
        items[activeIndex].scrollIntoView({ block: 'nearest' });
      }

      cari.addEventListener('focus', buka);
      cari.addEventListener('input', buka);
      cari.addEventListener('blur', () => setTimeout(tutup, 150));
      cari.addEventListener('keydown', (ev) => {
        if (list.hidden && (ev.key === 'ArrowDown' || ev.key === 'ArrowUp')) { buka(); return; }
        if (ev.key === 'ArrowDown') { ev.preventDefault(); pindahAktif(1); }
        else if (ev.key === 'ArrowUp') { ev.preventDefault(); pindahAktif(-1); }
        else if (ev.key === 'Enter') {
          ev.preventDefault();
          const aktif = list.querySelector('.combobox__item.is-active');
          if (aktif) aktif.dispatchEvent(new MouseEvent('mousedown'));
        } else if (ev.key === 'Escape') tutup();
      });
      document.addEventListener('click', (ev) => {
        if (!ev.target.closest('#' + list.closest('.combobox').id)) tutup();
      });

      return { pilih };
    }

    function tampilkanPoin() {
      const j = DATA.jenis.find(x => String(x.id) === $('jenis_id').value);
      poin.value = j ? '+ ' + j.poin : '';
      poin.classList.toggle('is-filled', !!j);
    }

    // ===== Combobox Kelas: semua kelas ditampilin, nggak ada "default top-N" =====
    const comboKelas = buatCombobox({
      cariId: 'kelas_cari', listId: 'kelas_list',
      renderItem: item => '<span>' + esc(item.nama) + '</span>',
      itemsFn: (kata) => kata === '' ? DATA.kelas : DATA.kelas.filter(k => k.nama.toLowerCase().includes(kata)),
      kosongTeksFn: () => 'Kelas tidak ditemukan',
      onPilih: (item) => {
        $('kelas_id').value = item ? String(item.id) : '';
        resetSiswa(item !== null);
        setError('kelas_cari', 'err-kelas_id', '');
      },
    });

    // ===== Combobox Siswa: cuma siswa di kelas terpilih, diurutin NOMOR ABSEN =====
    const comboSiswa = buatCombobox({
      cariId: 'siswa_cari', listId: 'siswa_list',
      renderItem: item => '<span>' + esc(item.nama) + '</span><span class="combobox__item__poin">No. ' + String(item.no_absen).padStart(2, '0') + '</span>',
      itemsFn: (kata) => {
        const sekelas = DATA.siswa
          .filter(s => String(s.kelas_id) === $('kelas_id').value)
          .sort((a, b) => a.no_absen - b.no_absen);
        return kata === '' ? sekelas : sekelas.filter(s => s.nama.toLowerCase().includes(kata));
      },
      kosongTeksFn: () => $('kelas_id').value === '' ? 'Pilih kelas dulu' : 'Siswa tidak ditemukan',
      onPilih: (item) => {
        $('siswa_id').value = item ? String(item.id) : '';
        setError('siswa_cari', 'err-siswa_id', '');
      },
    });

    // ===== Combobox Kategori: list pendek, semua ditampilin tanpa default top-N =====
    const comboKategori = buatCombobox({
      cariId: 'kategori_cari', listId: 'kategori_list',
      renderItem: item => '<span>' + esc(item.nama) + '</span>',
      itemsFn: (kata) => kata === '' ? KATEGORI_ITEMS : KATEGORI_ITEMS.filter(k => k.nama.toLowerCase().includes(kata)),
      kosongTeksFn: () => 'Kategori tidak ditemukan',
      onPilih: (item) => {
        $('kategori_id').value = item ? item.id : '';
        resetJenis(item !== null);
        setError('kategori_cari', 'err-kategori_id', '');
      },
    });

    // ===== Combobox Jenis Pelanggaran: cuma jenis di kategori terpilih =====
    const comboJenis = buatCombobox({
      cariId: 'jenis_cari', listId: 'jenis_list',
      renderItem: item => '<span>' + esc(item.nama) + '</span><span class="combobox__item__poin">+' + item.poin + '</span>',
      itemsFn: (kata) => {
        const sekategori = DATA.jenis.filter(j => j.kategori === $('kategori_id').value);
        return kata === '' ? sekategori : sekategori.filter(j => j.nama.toLowerCase().includes(kata));
      },
      kosongTeksFn: () => $('kategori_id').value === '' ? 'Pilih kategori dulu' : 'Jenis tidak ditemukan',
      onPilih: (item) => {
        $('jenis_id').value = item ? String(item.id) : '';
        tampilkanPoin();
        setError('jenis_cari', 'err-jenis_id', '');
      },
    });

    function resetSiswa(aktifkan) {
      $('siswa_cari').disabled = !aktifkan;
      $('siswa_cari').placeholder = aktifkan ? 'Cari / pilih siswa...' : 'Pilih kelas dulu';
      comboSiswa.pilih(null);
    }

    function resetJenis(aktifkan) {
      $('jenis_cari').disabled = !aktifkan;
      $('jenis_cari').placeholder = aktifkan ? 'Cari jenis pelanggaran...' : 'Pilih kategori dulu';
      comboJenis.pilih(null);
    }

    // Pulihin pilihan sebelumnya (kalau user gagal validasi & balik ke form ini)
    if (DATA.old.kelas_id) {
      const kLama = DATA.kelas.find(k => String(k.id) === String(DATA.old.kelas_id));
      if (kLama) comboKelas.pilih(kLama);
    }
    if (DATA.old.siswa_id) {
      const sLama = DATA.siswa.find(s => String(s.id) === String(DATA.old.siswa_id));
      if (sLama) comboSiswa.pilih(sLama);
    }
    if (DATA.old.kategori) {
      const katLama = KATEGORI_ITEMS.find(k => k.id === DATA.old.kategori);
      if (katLama) comboKategori.pilih(katLama);
    }
    if (DATA.old.jenis_pelanggaran_id) {
      const jLama = DATA.jenis.find(j => String(j.id) === String(DATA.old.jenis_pelanggaran_id));
      if (jLama) comboJenis.pilih(jLama);
    }

    $('formPelanggaran').addEventListener('submit', (ev) => {
      const aturan = [
        ['kelas_cari', 'err-kelas_id', $('kelas_id').value === '', 'Kelas wajib dipilih'],
        ['siswa_cari', 'err-siswa_id', $('siswa_id').value === '', 'Nama siswa wajib dipilih'],
        ['kategori_cari', 'err-kategori_id', $('kategori_id').value === '', 'Kategori wajib dipilih'],
        ['jenis_cari', 'err-jenis_id', $('kategori_id').value !== '' && $('jenis_id').value === '', 'Jenis pelanggaran wajib dipilih'],
      ];
      let salah = false;
      aturan.forEach(([targetId, errId, gagal, pesan]) => { setError(targetId, errId, gagal ? pesan : ''); salah = salah || gagal; });
      if (salah) {
        ev.preventDefault();
        const pertamaError = document.querySelector('.has-error input');
        if (pertamaError) pertamaError.focus();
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