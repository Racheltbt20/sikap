// Foto bukti: pratinjau, tombol hapus, dan pengecilan otomatis foto besar (Catat Pelanggaran)
(function () {
  var box = document.getElementById('upload');
  var input = document.getElementById('bukti');
  var img = document.getElementById('preview');
  var hasil = document.getElementById('uploadResult');
  var hapus = document.getElementById('uploadHapus');
  if (!box || !input || !img || !hasil || !hapus) return;

  var BATAS = 1.8 * 1024 * 1024;
  var MAKS_SISI = 1600;
  var url = null;

  function reset() {
    input.value = '';
    if (url) { URL.revokeObjectURL(url); url = null; }
    img.removeAttribute('src');
    hasil.hidden = true;
    box.classList.remove('has-file');
  }

  function kecilkan(file) {
    if (file.size <= BATAS || !window.createImageBitmap) return Promise.resolve(file);
    return createImageBitmap(file).then(function (bmp) {
      var skala = Math.min(1, MAKS_SISI / Math.max(bmp.width, bmp.height));
      var c = document.createElement('canvas');
      c.width = Math.round(bmp.width * skala);
      c.height = Math.round(bmp.height * skala);
      c.getContext('2d').drawImage(bmp, 0, 0, c.width, c.height);
      return new Promise(function (selesai) {
        c.toBlob(function (b) {
          selesai(b ? new File([b], 'bukti.jpg', { type: 'image/jpeg' }) : file);
        }, 'image/jpeg', 0.82);
      });
    }).catch(function () { return file; });
  }

  function tampil(file) {
    if (url) URL.revokeObjectURL(url);
    url = URL.createObjectURL(file);
    img.src = url;
    hasil.hidden = false;
    box.classList.add('has-file');
  }

  input.addEventListener('change', function () {
    var f = input.files && input.files[0];
    if (!f) { reset(); return; }
    kecilkan(f).then(function (baru) {
      if (baru !== f) {
        try {
          var dt = new DataTransfer();
          dt.items.add(baru);
          input.files = dt.files;
        } catch (e) { /* peramban lama: pakai file asli */ }
      }
      tampil(input.files[0]);
    });
  });

  hapus.addEventListener('click', reset);
})();