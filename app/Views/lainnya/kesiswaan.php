<?php
// app/Views/lainnya/kesiswaan.php
$title = 'Lainnya';

$menu = [
  'Kelola Data' => [
    ['Kelola Data Kelas', '/kelas'],
    ['Kelola Data Siswa', '/siswa'],
    ['Rekapitulasi Pelanggaran', '/rekapitulasi-pelanggaran'],
  ],
  'Pengaturan Sistem' => [
    ['Kelola Akun & Peran Pengguna', '/akun'],
    ['Kelola Jenis Pelanggaran',     '/jenis-pelanggaran'],
    ['Kelola Jenis Penebusan',       '/jenis-penebusan'],
  ],
];

include __DIR__ . '/../partials/head.php';
?>
<div class="app page">

  <header class="pagebar">
    <a class="pagebar__back" href="/beranda" aria-label="Kembali">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
    </a>
    <h1 class="pagebar__title">Lainnya</h1>
  </header>

  <main class="page__body page__body--no-nav">

    <?php foreach ($menu as $judul => $items): ?>
    <section class="menu-group">
      <h2 class="menu-group__title"><?= e($judul) ?></h2>
      <ul class="menu-list">
        <?php foreach ($items as [$label, $href]): ?>
        <li>
          <a class="menu-item" href="<?= e($href) ?>">
            <span><?= e($label) ?></span>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
          </a>
        </li>
        <?php endforeach; ?>
      </ul>
    </section>
    <?php endforeach; ?>

    <section class="menu-group">
      <h2 class="menu-group__title">Akun</h2>
      <form action="/auth/logout" method="post">
        <?= \App\Core\Csrf::field() ?>
        <button type="submit" class="menu-item menu-item--logout">Keluar</button>
      </form>
    </section>

  </main>

</div>
</body>
</html>