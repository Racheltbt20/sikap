// Perbesar foto: gambar dengan atribut data-zoom dibuka layar penuh
(function () {
  var layer = null;

  function tutup() {
    if (!layer) return;
    layer.remove();
    layer = null;
    document.removeEventListener('keydown', saatKey);
  }
  function saatKey(e) { if (e.key === 'Escape') tutup(); }

  function buka(src, alt) {
    tutup();
    layer = document.createElement('div');
    layer.className = 'viewer';
    layer.setAttribute('role', 'dialog');
    layer.setAttribute('aria-modal', 'true');
    layer.setAttribute('aria-label', 'Foto bukti');
    layer.innerHTML =
      '<img class="viewer__img" alt="">' +
      '<button type="button" class="viewer__close" aria-label="Tutup foto">' +
      '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>' +
      '</button>';
    var gambar = layer.querySelector('img');
    gambar.src = src;
    gambar.alt = alt || '';
    layer.addEventListener('click', tutup);
    document.body.appendChild(layer);
    document.addEventListener('keydown', saatKey);
    layer.querySelector('button').focus();
  }

  document.addEventListener('click', function (e) {
    var t = e.target.closest('[data-zoom]');
    if (t && t.getAttribute('src')) buka(t.getAttribute('src'), t.alt);
  });
  document.addEventListener('keydown', function (e) {
    var t = e.target;
    if ((e.key === 'Enter' || e.key === ' ') && t.matches && t.matches('[data-zoom]')) {
      e.preventDefault();
      t.click();
    }
  });
})();