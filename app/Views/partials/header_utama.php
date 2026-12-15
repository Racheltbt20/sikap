<?php
// app/Views/partials/header_utama.php
// Header halaman tab: burger, judul, logo. Isi $judul sebelum include.
$judul = $judul ?? '';
?>
  <header class="pagebar pagebar--utama">
    <button type="button" class="topbar__menu" id="drawerBuka"
            aria-label="Buka menu" aria-expanded="false" aria-controls="drawer">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16M4 12h12M4 17h16"/></svg>
    </button>
    <h1 class="pagebar__title"><?= e($judul) ?></h1>
    <img class="pagebar__logo" src="/assets/img/logo.png" alt="Logo madrasah">
  </header>
  <?php include __DIR__ . '/drawer.php'; ?>