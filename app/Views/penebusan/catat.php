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
      <a class="pagebar__back" href="<?= e($kembali) ?>" aria-label="Kembali">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
      </a>
      <h1 class="pagebar__title">Catat Penebusan</h1>
    </header>

    <form class="form" id="formPenebusan" action="<?= e($action) ?>" method="post" novalidate>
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

  <script>
    const DATA = <?= json_encode($data, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?>;
    const JUMLAH_DEFAULT_TUGAS = 5; // berapa tugas paling sering dipakai yang ditampilin pas combobox baru dibuka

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

    // Builder combobox generik: dipakai ulang buat Kelas, Siswa, dan Tugas Penebusan,
    // biar nggak nulis logic yang sama 3 kali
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

    function poinSiswaTerpilih() {
      const s = DATA.siswa.find(x => String(x.id) === $('siswa_id').value);
      return s ? Number(s.poin_tersedia) : 0;
    }

    function tampilkanPoin() {
      const j = DATA.jenis.find(x => String(x.id) === $('jenis_id').value);
      poin.value = j ? '-' + j.poin : '';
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
        resetJenis(item !== null);
        setError('siswa_cari', 'err-siswa_id', '');
      },
    });

    // ===== Combobox Tugas Penebusan: default 5 paling sering dipakai, nyaring saat diketik =====
    const comboJenis = buatCombobox({
      cariId: 'jenis_cari', listId: 'jenis_list',
      renderItem: item => '<span>' + esc(item.nama) + '</span><span class="combobox__item__poin">-' + item.poin + '</span>',
      itemsFn: (kata) => {
        const bolehPilih = poinSiswaTerpilih() > 0 ? DATA.jenis : [];
        if (bolehPilih.length === 0) return [];
        if (kata === '') {
          return [...bolehPilih].sort((a, b) => (b.pakai - a.pakai) || a.nama.localeCompare(b.nama)).slice(0, JUMLAH_DEFAULT_TUGAS);
        }
        return bolehPilih.filter(j => j.nama.toLowerCase().includes(kata));
      },
      kosongTeksFn: () => poinSiswaTerpilih() <= 0 ? 'Siswa ini tidak memiliki sisa poin' : 'Tugas tidak ditemukan',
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
      $('jenis_cari').placeholder = aktifkan ? 'Cari tugas penebusan...' : 'Pilih siswa dulu';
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
    if (DATA.old.jenis_penebusan_id) {
      const jLama = DATA.jenis.find(j => String(j.id) === String(DATA.old.jenis_penebusan_id));
      if (jLama) comboJenis.pilih(jLama);
    }

    $('formPenebusan').addEventListener('submit', (ev) => {
      const aturan = [
        ['kelas_cari', 'err-kelas_id', $('kelas_id').value === '', 'Kelas wajib dipilih'],
        ['siswa_cari', 'err-siswa_id', $('siswa_id').value === '', 'Nama siswa wajib dipilih'],
        ['jenis_cari', 'err-jenis_id', $('jenis_id').value === '', 'Tugas penebusan wajib dipilih'],
      ];
      let salah = false;
      aturan.forEach(([targetId, errId, gagal, pesan]) => { setError(targetId, errId, gagal ? pesan : ''); salah = salah || gagal; });
      if (salah) {
        ev.preventDefault();
        const pertama = document.querySelector('.has-error input');
        if (pertama) pertama.focus();
      }
    });
  </script>
</body>
</html>