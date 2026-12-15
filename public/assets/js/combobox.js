// Fungsi bantu dan builder combobox generik
// Dipakai oleh halaman Catat Pelanggaran dan Catat Penebusan

const $ = (id) => document.getElementById(id);

// Pilihan lebih banyak dari ini baru boleh diketik untuk mencari. Daftar yang lebih
// pendek langsung tampil utuh, tanpa memunculkan keyboard HP.
const BATAS_KETIK = 7;

function esc(teks) {
  return String(teks).replace(/[<>&]/g, c => ({ '<': '&lt;', '>': '&gt;', '&': '&amp;' }[c]));
}

function setError(targetId, errId, pesan) {
  const el = $(errId);
  el.textContent = pesan;
  el.parentElement.classList.toggle('has-error', pesan !== '');
  $(targetId).setAttribute('aria-invalid', pesan !== '');
}

function buatCombobox({ cariId, listId, renderItem, itemsFn, kosongTeksFn, onPilih }) {
  const cari = $(cariId), list = $(listId);
  let activeIndex = -1;
  let namaDipilih = '';

  // Kolom hanya bisa diketik kalau pilihannya banyak
  function aturKetik() {
    cari.readOnly = itemsFn('').length <= BATAS_KETIK;
  }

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
    namaDipilih = item ? item.nama : '';
    cari.value = namaDipilih;
    tutup();
    onPilih(item);
  }

  function buka() {
    if (cari.disabled) return;
    aturKetik();
    // Setelah memilih, membuka lagi menampilkan daftar penuh, bukan hanya pilihan tadi
    const kata = (cari.readOnly || cari.value === namaDipilih) ? '' : cari.value.trim().toLowerCase();
    render(itemsFn(kata));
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

  // Diatur sebelum fokus, supaya keyboard tidak sempat muncul di daftar pendek
  cari.addEventListener('pointerdown', aturKetik);
  cari.addEventListener('focus', buka);
  cari.addEventListener('input', () => {
    // Mengetik ulang membatalkan pilihan sebelumnya
    if (namaDipilih !== '' && cari.value !== namaDipilih) {
      namaDipilih = '';
      onPilih(null);
    }
    buka();
  });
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