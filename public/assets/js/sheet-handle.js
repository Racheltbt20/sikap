// Semua sheet bisa ditarik ke bawah untuk menutup (mouse maupun sentuhan), dari bagian mana pun
// kecuali tombol dan kolom isian. Garis di atas sheet juga bisa diketuk untuk menutup.
// Cukup dipanggil sekali di head.php: berlaku untuk semua halaman yang punya .sheet.
(function () {
  if (window.sheetTarikAktif) return;   // aman walau file ini terpanggil dua kali
  window.sheetTarikAktif = true;

  var gaya = document.createElement('style');
  gaya.textContent = '.sheet, .sheet__handle { touch-action: none; }';
  document.head.appendChild(gaya);

  var aktif = null;   // { sheet, y0, dy, dariGaris }

  function cariLatar(sheet) {
    var sebelum = sheet.previousElementSibling;
    if (sebelum && sebelum.classList.contains('sheet-backdrop')) return sebelum;
    return sheet.parentElement.querySelector('.sheet-backdrop');
  }
  function bersihkan(sheet) {
    sheet.style.animation = '';
    sheet.style.transition = '';
    sheet.style.transform = '';
  }
  function tutup(sheet) {
    var latar = cariLatar(sheet);
    if (latar) latar.click();
    bersihkan(sheet);
  }

  document.addEventListener('pointerdown', function (e) {
    if (e.button !== 0) return;
    var sheet = e.target.closest('.sheet');
    if (!sheet || e.target.closest('button, a, input, select, textarea, label')) return;
    aktif = { sheet: sheet, y0: e.clientY, dy: 0, dariGaris: !!e.target.closest('.sheet__handle') };
    sheet.setPointerCapture(e.pointerId);
    sheet.style.animation = 'none';
    sheet.style.transition = 'none';
  });
  document.addEventListener('pointermove', function (e) {
    if (!aktif) return;
    aktif.dy = Math.max(0, e.clientY - aktif.y0);
    aktif.sheet.style.transform = 'translate(-50%, ' + aktif.dy + 'px)';
  });
  document.addEventListener('pointerup', function () {
    if (!aktif) return;
    var a = aktif;
    aktif = null;
    if (a.dy > 90 || (a.dariGaris && a.dy < 6)) { tutup(a.sheet); return; }
    a.sheet.style.transition = 'transform .2s ease';
    a.sheet.style.transform = 'translate(-50%, 0)';
    setTimeout(function () { bersihkan(a.sheet); }, 220);
  });
  document.addEventListener('pointercancel', function () {
    if (!aktif) return;
    bersihkan(aktif.sheet);
    aktif = null;
  });

  // Keyboard
  function siapkanGaris() {
    document.querySelectorAll('.sheet__handle').forEach(function (h) {
      h.setAttribute('role', 'button');
      h.setAttribute('tabindex', '0');
      h.setAttribute('aria-label', 'Tutup');
    });
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', siapkanGaris);
  else siapkanGaris();
  document.addEventListener('keydown', function (e) {
    var h = e.target.closest && e.target.closest('.sheet__handle');
    if (h && (e.key === 'Enter' || e.key === ' ')) { e.preventDefault(); tutup(h.closest('.sheet')); }
  });
})();