// Halaman Catat Pelanggaran (butuh combobox.js dimuat lebih dulu)

const DATA = JSON.parse($('data-pelanggaran').textContent);
const KATEGORI_ITEMS = DATA.kategori.map(k => ({ id: k, nama: k }));
const poin = $('poin');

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
  renderItem: item => '<span>' + esc(item.nama) + '</span>',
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
  $('siswa_cari').placeholder = aktifkan ? 'Pilih siswa' : 'Pilih kelas dulu';
  comboSiswa.pilih(null);
}

function resetJenis(aktifkan) {
  $('jenis_cari').disabled = !aktifkan;
  $('jenis_cari').placeholder = aktifkan ? 'Pilih jenis pelanggaran' : 'Pilih kategori dulu';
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