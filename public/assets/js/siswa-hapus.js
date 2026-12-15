// Konfirmasi hapus siswa (dipakai oleh siswa/index.php)
(function () {
  var sheet = document.getElementById('sheet');
  var backdrop = document.getElementById('sheetBackdrop');

  function buka(btn) {
    // id siswa yang mau dihapus disisipkan ke action form, bukan ke hidden input,
    // karena rute DELETE-nya /siswa/{id} (id ada di URL, bukan di body)
    sheet.action = '/siswa/' + encodeURIComponent(btn.dataset.id);
    document.getElementById('sheetNama').textContent = btn.dataset.nama;
    sheet.hidden = false;
    backdrop.hidden = false;
  }
  function tutup() { sheet.hidden = true; backdrop.hidden = true; }

  document.querySelectorAll('[data-hapus]').forEach(function (btn) {
    btn.addEventListener('click', function () { buka(btn); });
  });
  document.getElementById('btnBatal').addEventListener('click', tutup);
  backdrop.addEventListener('click', tutup);
  document.addEventListener('keydown', function (ev) {
    if (ev.key === 'Escape') tutup();
  });
})();