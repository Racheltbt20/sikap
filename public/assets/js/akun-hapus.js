// Konfirmasi hapus akun (dipakai oleh akun/index.php)
(function () {
  const sheet = document.getElementById('sheet');
  const backdrop = document.getElementById('backdrop');
  let pemicu = null;

  function buka(tombol) {
    pemicu = tombol;
    document.getElementById('namaAkun').textContent = tombol.dataset.username;
    sheet.action = '/akun/' + tombol.dataset.id;
    backdrop.hidden = false;
    sheet.hidden = false;
    document.getElementById('batal').focus();
  }

  function tutup() {
    sheet.hidden = true;
    backdrop.hidden = true;
    if (pemicu) pemicu.focus();
  }

  document.querySelectorAll('.js-hapus').forEach(t => t.addEventListener('click', () => buka(t)));
  document.getElementById('batal').addEventListener('click', tutup);
  backdrop.addEventListener('click', tutup);
  document.addEventListener('keydown', (ev) => { if (ev.key === 'Escape' && !sheet.hidden) tutup(); });
})();