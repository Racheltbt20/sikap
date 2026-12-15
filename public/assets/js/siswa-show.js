// Pindah antara Riwayat Pelanggaran dan Riwayat Penebusan (dipakai oleh siswa/show.php)
const tabs = document.querySelectorAll('.tab');
tabs.forEach(tab => {
  tab.addEventListener('click', () => {
    tabs.forEach(t => {
      const aktif = t === tab;
      t.classList.toggle('is-active', aktif);
      t.setAttribute('aria-selected', aktif);
      document.getElementById(t.getAttribute('aria-controls')).hidden = !aktif;
    });
  });
});