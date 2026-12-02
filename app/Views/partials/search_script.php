<?php // views/partials/search_script.php
// Filter daftar saat mengetik. Butuh: #cari (input), #daftar (ul), #kosong (pesan kosong).
// Tiap <li> harus punya atribut data-search="teks huruf kecil".
?>
<script>
(function () {
  var input = document.getElementById('cari');
  var list = document.getElementById('daftar');
  var kosong = document.getElementById('kosong');
  if (!input || !list) return;

  input.addEventListener('input', function () {
    var q = input.value.trim().toLowerCase();
    var jumlah = 0;
    list.querySelectorAll('li[data-search]').forEach(function (li) {
      var cocok = li.dataset.search.indexOf(q) !== -1;
      li.hidden = !cocok;
      if (cocok) jumlah++;
    });
    if (kosong) kosong.hidden = jumlah !== 0;
  });
})();
</script>