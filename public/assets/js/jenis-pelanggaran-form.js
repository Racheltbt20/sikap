// Menampilkan input kategori baru
// Dipakai oleh jenis-pelanggaran/tambah.php dan jenis-pelanggaran/edit.php
(function () {
  var sel = document.getElementById('kategori');
  var box = document.getElementById('field-kategori-baru');
  var input = document.getElementById('kategori_baru');

  function sinkron() {
    var baru = sel.value === '__baru__';
    box.hidden = !baru;
    input.required = baru;
    if (!baru) input.value = '';
  }
  sel.addEventListener('change', sinkron);
  sinkron();
})();