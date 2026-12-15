// Halaman Catat Penebusan (butuh combobox.js dimuat lebih dulu)

const DATA = JSON.parse($('data-penebusan').textContent);
const JUMLAH_DEFAULT_TUGAS = 5; // berapa tugas paling sering dipakai yang ditampilin pas combobox baru dibuka
const poin = $('poin');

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
  $('siswa_cari').placeholder = aktifkan ? 'Pilih siswa...' : 'Pilih kelas dulu';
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