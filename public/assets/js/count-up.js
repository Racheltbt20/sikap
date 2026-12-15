// Angka statistik naik dari 0 ke nilai akhir saat halaman dibuka
(function () {
  var els = document.querySelectorAll('[data-count]');
  if (!els.length) return;
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  var durasi = 800;
  var fmt = new Intl.NumberFormat('id-ID');

  els.forEach(function (el) {
    var akhir = parseInt(el.dataset.count, 10);
    if (isNaN(akhir) || akhir <= 0) return;

    var mulai = null;
    el.textContent = '0';

    function langkah(t) {
      if (mulai === null) mulai = t;
      var p = Math.min((t - mulai) / durasi, 1);
      var ease = 1 - Math.pow(1 - p, 3);
      el.textContent = fmt.format(Math.round(akhir * ease));
      if (p < 1) requestAnimationFrame(langkah);
    }
    requestAnimationFrame(langkah);
  });
})();