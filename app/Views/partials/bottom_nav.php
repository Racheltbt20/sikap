<?php
// app/Views/partials/bottom_nav.php
// Navigasi bawah, dipakai di semua halaman setelah login.
// Sebelum di-include, isi $active dengan: 'beranda' | 'pelanggaran' | 'penebusan' | 'lainnya'
$active = $active ?? 'beranda';
$cls = fn($name) => 'bottom-nav__item' . ($active === $name ? ' is-active' : '');
$svg = 'width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"';
?>
<nav class="bottom-nav" aria-label="Menu utama">
  <a class="<?= $cls('beranda') ?>" href="/beranda">
    <svg <?= $svg ?>><path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8"/><path d="M3 10a2 2 0 0 1 .709-1.528l7-5.999a2 2 0 0 1 2.582 0l7 5.999A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
    <span>Beranda</span>
  </a>
  <a class="<?= $cls('pelanggaran') ?>" href="/pelanggaran">
    <svg <?= $svg ?>><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>
    <span>Pelanggaran</span>
  </a>
  <a class="<?= $cls('penebusan') ?>" href="/penebusan">
    <svg <?= $svg ?>><path d="M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.375 2.625a1 1 0 0 1 3 3l-9.013 9.014a2 2 0 0 1-.853.505l-2.873.84a.5.5 0 0 1-.62-.62l.84-2.873a2 2 0 0 1 .506-.852z"/></svg>
    <span>Penebusan</span>
  </a>
  <a class="<?= $cls('lainnya') ?>" href="/lainnya">
    <svg <?= $svg ?>><circle cx="12" cy="12" r="1" fill="currentColor"/><circle cx="19" cy="12" r="1" fill="currentColor"/><circle cx="5" cy="12" r="1" fill="currentColor"/></svg>
    <span>Lainnya</span>
  </a>
</nav>