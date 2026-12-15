// Bottom sheet detail & verifikasi penebusan (dipakai oleh penebusan/index.php)
(function () {
  var sheet = document.getElementById('sheet');
  var backdrop = document.getElementById('sheetBackdrop');
  var aksi = document.getElementById('sheetAksi');
  var tutupBtn = document.getElementById('sheetTutup');
  var statusEl = document.getElementById('sheetStatus');

  var labelStatus = { pending: 'Menunggu', selesai: 'Selesai', ditolak: 'Ditolak' };

  function isi(id, teks) {
    document.getElementById(id).textContent = teks;
  }

  function buka(btn) {
    var d = btn.dataset;
    var bisaAksi = d.aksi === '1';

    sheet.action = '/penebusan/' + d.id + '/verifikasi';
    isi('sheetNama', d.nama);
    isi('sheetKelas', d.kelas);
    isi('sheetTugas', d.tugas);
    isi('sheetPoin', d.poin);

    statusEl.textContent = labelStatus[d.status] || d.status;
    statusEl.className = d.status === 'selesai' ? 'info-row__ok'
                       : d.status === 'ditolak' ? 'info-row__danger' : '';

    aksi.hidden = !bisaAksi;
    tutupBtn.hidden = bisaAksi;

    sheet.hidden = false;
    backdrop.hidden = false;
  }

  function tutup() {
    sheet.hidden = true;
    backdrop.hidden = true;
  }

  document.querySelectorAll('[data-sheet]').forEach(function (btn) {
    btn.addEventListener('click', function () { buka(btn); });
  });
  tutupBtn.addEventListener('click', tutup);
  backdrop.addEventListener('click', tutup);
  document.addEventListener('keydown', function (ev) {
    if (ev.key === 'Escape') tutup();
  });
})();