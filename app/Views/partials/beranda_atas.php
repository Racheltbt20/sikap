<?php
// app/Views/partials/beranda_atas.php
// Header + kartu statistik, dipakai Beranda semua peran.
// Butuh: $user (nama, role) dan $statistik (total, bulan_ini, hari_ini, menunggu?)
$user      = $user ?? ['nama' => '', 'role' => ''];
$statistik = $statistik ?? ['total' => 0, 'bulan_ini' => 0, 'hari_ini' => 0];
$fmt = fn($n) => number_format((int) $n, 0, ',', '.');
?>
    <header class="topbar">
      <div class="topbar__row">
        <button type="button" class="topbar__menu" id="drawerBuka"
                aria-label="Buka menu" aria-expanded="false" aria-controls="drawer">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16M4 12h12M4 17h16"/></svg>
        </button>
        <h1 class="topbar__title">Beranda</h1>
        <img class="topbar__logo" src="/assets/img/logo.png" alt="Logo madrasah">
      </div>
      <p class="topbar__hello">Selamat datang,</p>
      <p class="topbar__name"><?= e($user['nama']) ?></p>
    </header>

    <section class="section">
      <div class="hero">
        <p class="hero__label">Pelanggaran tercatat</p>
        <p class="hero__num" data-count="<?= (int) $statistik['total'] ?>"><?= $fmt($statistik['total']) ?></p>
        <div class="hero__chips">
          <div class="hero__chip">
            <b data-count="<?= (int) $statistik['bulan_ini'] ?>"><?= $fmt($statistik['bulan_ini']) ?></b>
            <span>Bulan ini</span>
          </div>
          <?php if (isset($statistik['menunggu'])): ?>
          <a class="hero__chip" href="/penebusan">
            <b data-count="<?= (int) $statistik['menunggu'] ?>"><?= $fmt($statistik['menunggu']) ?></b>
            <span>Penebusan menunggu</span>
          </a>
          <?php else: ?>
          <div class="hero__chip">
            <b data-count="<?= (int) $statistik['hari_ini'] ?>"><?= $fmt($statistik['hari_ini']) ?></b>
            <span>Hari ini</span>
          </div>
          <?php endif; ?>
        </div>
      </div>
    </section>

    <?php include __DIR__ . '/drawer.php'; ?>
    <script src="/assets/js/count-up.js?v=1"></script>