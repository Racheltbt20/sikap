// Tab navbar tidak menumpuk riwayat, supaya tombol Back HP kembali ke Beranda
(function () {
  var tabs = document.querySelectorAll('.bottom-nav__item');
  if (!tabs.length) return;
  var diBeranda = location.pathname === '/beranda';

  tabs.forEach(function (a) {
    a.addEventListener('click', function (e) {
      if (e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey) return;
      if (new URL(a.href).pathname === location.pathname) { e.preventDefault(); return; }
      if (diBeranda) return;            // dari Beranda: riwayat bertambah seperti biasa
      e.preventDefault();
      location.replace(a.href);         // dari tab lain: menggantikan, tidak menumpuk
    });
  });
})();