// Filter kategori dan pagination di sisi tampilan, untuk daftar tetap
(function () {
  var daftar = document.querySelector('[data-daftar]');
  var nav = document.querySelector('[data-halaman]');
  if (!daftar || !nav) return;

  var per = parseInt(daftar.dataset.per, 10) || 10;
  var baris = Array.prototype.slice.call(daftar.children);
  var tombol = document.querySelectorAll('[data-filter]');
  var kategori = '';
  var halaman = 1;

  function nomor(cur, total) {
    var hasil = [], prev = null;
    for (var i = 1; i <= total; i++) {
      if (i === 1 || i === total || Math.abs(i - cur) <= 1) {
        if (prev !== null && i - prev > 1) hasil.push('...');
        hasil.push(i);
        prev = i;
      }
    }
    return hasil;
  }

  function item(teks, label, aktif, mati, tujuan) {
    var b = document.createElement('button');
    b.type = 'button';
    b.className = 'pagination__item' + (aktif ? ' is-active' : '');
    b.textContent = teks;
    if (label) b.setAttribute('aria-label', label);
    if (aktif) b.setAttribute('aria-current', 'page');
    if (mati) b.setAttribute('aria-disabled', 'true');
    else if (!aktif) b.addEventListener('click', function () { halaman = tujuan; render(true); });
    return b;
  }

  function render(gulir) {
    var cocok = baris.filter(function (li) { return !kategori || li.dataset.kategori === kategori; });
    var total = Math.max(1, Math.ceil(cocok.length / per));
    if (halaman > total) halaman = total;

    baris.forEach(function (li) { li.hidden = true; });
    cocok.slice((halaman - 1) * per, halaman * per).forEach(function (li) { li.hidden = false; });

    nav.innerHTML = '';
    nav.hidden = total <= 1;
    if (total > 1) {
      nav.appendChild(item('\u2039', 'Halaman sebelumnya', false, halaman === 1, halaman - 1));
      nomor(halaman, total).forEach(function (n) {
        if (n === '...') {
          var s = document.createElement('span');
          s.className = 'pagination__ellipsis';
          s.textContent = '\u2026';
          nav.appendChild(s);
        } else {
          nav.appendChild(item(String(n), null, n === halaman, false, n));
        }
      });
      nav.appendChild(item('\u203A', 'Halaman berikutnya', false, halaman === total, halaman + 1));
    }
    if (gulir) window.scrollTo({ top: 0 });
  }

  tombol.forEach(function (t) {
    t.addEventListener('click', function () {
      kategori = t.dataset.filter;
      halaman = 1;
      tombol.forEach(function (x) { x.classList.toggle('is-active', x === t); });
      render(false);
    });
  });

  render(false);
})();