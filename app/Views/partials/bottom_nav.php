<?php
// app/Views/partials/bottom_nav.php
// Navigasi bawah, dipakai di semua halaman setelah login.
// $active : 'beranda' | 'pelanggaran' | 'penebusan' | 'rekap' | '' (tidak ada yang aktif)
// $cta    : opsional, [href, label] untuk tombol bulat di tengah.
//           Kalau tidak diisi, tombolnya menuju Catat Pelanggaran.
$active = $active ?? 'beranda';
$cta    = $cta ?? ['/pelanggaran/catat', 'Catat pelanggaran'];
$navDiam = $navDiam ?? false;
$cls = fn($name) => 'bottom-nav__item' . ($active === $name ? ' is-active' : '');
$svg = 'width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"';
?>
<nav class="bottom-nav<?= $navDiam ? ' bottom-nav--diam' : '' ?>" aria-label="Menu utama">
  <a class="<?= $cls('beranda') ?>" href="/beranda">
    <svg <?= $svg ?>><path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8"/><path d="M3 10a2 2 0 0 1 .709-1.528l7-5.999a2 2 0 0 1 2.582 0l7 5.999A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
    <span>Beranda</span>
  </a>
  <a class="<?= $cls('pelanggaran') ?>" href="/pelanggaran">
    <svg <?= $svg ?>><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>
    <span>Pelanggaran</span>
  </a>
  <?php if ($cta !== false): ?>
  <a class="bottom-nav__cta" href="<?= e($cta[0]) ?>" aria-label="<?= e($cta[1]) ?>">
    <svg <?= $svg ?> stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
  </a>
  <?php endif; ?>
  <a class="<?= $cls('penebusan') ?>" href="/penebusan">
    <svg <?= $svg ?>><path d="M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.375 2.625a1 1 0 0 1 3 3l-9.013 9.014a2 2 0 0 1-.853.505l-2.873.84a.5.5 0 0 1-.62-.62l.84-2.873a2 2 0 0 1 .506-.852z"/></svg>
    <span>Penebusan</span>
  </a>
  <a class="<?= $cls('rekap') ?>" href="/rekapitulasi-pelanggaran">
    <svg <?= $svg ?>><path d="M4 20V10M10 20V4M16 20v-8M22 20H2"/></svg>
    <span>Rekap</span>
  </a>
</nav>
<script src="/assets/js/nav-riwayat.js?v=1"></script>