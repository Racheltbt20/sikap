// Konfirmasi hapus jenis pelanggaran (dipakai oleh jenis-pelanggaran/index.php)
(function () {
  var sheet = document.getElementById('sheet');
  var backdrop = document.getElementById('backdrop');
  var pemicu = null;

  function buka(tombol) {
    pemicu = tombol;
    document.getElementById('namaHapus').textContent = tombol.dataset.nama;
    sheet.action = '/jenis-pelanggaran/' + tombol.dataset.id;
    backdrop.hidden = false;
    sheet.hidden = false;
    document.getElementById('batal').focus();
  }

  function tutup() {
    sheet.hidden = true;
    backdrop.hidden = true;
    if (pemicu) pemicu.focus();
  }

  document.querySelectorAll('.js-hapus').forEach(function (t) {
    t.addEventListener('click', function () { buka(t); });
  });
  document.getElementById('batal').addEventListener('click', tutup);
  backdrop.addEventListener('click', tutup);
  document.addEventListener('keydown', function (ev) {
    if (ev.key === 'Escape' && !sheet.hidden) tutup();
  });
})();