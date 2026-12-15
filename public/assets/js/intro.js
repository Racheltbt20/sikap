// Layar pembuka: tampil sekitar 1,5 detik, hanya sekali per sesi
(function () {
  var el = document.getElementById('intro');
  if (!el) return;
  var sudah = document.documentElement.classList.contains('tanpa-intro');
  try { sessionStorage.setItem('intro', '1'); } catch (e) {}
  if (sudah) { el.remove(); return; }
  setTimeout(function () {
    el.classList.add('is-selesai');
    setTimeout(function () { el.remove(); }, 450);
  }, 1500);
})();