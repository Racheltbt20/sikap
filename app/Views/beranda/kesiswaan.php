<?php
// app/Views/beranda/kesiswaan.php
$user        = $user ?? ['nama' => '', 'role' => ''];
$pelanggaran = $pelanggaran ?? [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#8A2626">
  <title>Beranda - SIKAP</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
  <div class="app beranda">

    <header class="topbar">
      <div class="topbar__row">
        <div class="topbar__brand">
          <span class="topbar__avatar" aria-hidden="true">S</span>
          <span>SIKAP - MA Darul ulum</span>
        </div>
        <form action="/auth/logout" method="post" class="topbar__logout-form">
          <?= \App\Core\Csrf::field() ?>
          <button type="submit" class="topbar__logout">Keluar</button>
        </form>
      </div>
      <p class="topbar__hello">Selamat datang,</p>
      <p class="topbar__name"><?= e($user['nama']) ?></p>
      <p class="topbar__role"><?= e($user['role']) ?></p>
    </header>

    <main class="section">
      <h2 class="section__title">Aksi Cepat</h2>
      <div class="quick">
        <a class="quick__card" href="/pelanggaran/catat">
          <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
          <span>Catat Pelanggaran</span>
        </a>
        <a class="quick__card" href="/penebusan/catat">
          <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.375 2.625a1 1 0 0 1 3 3l-9.013 9.014a2 2 0 0 1-.853.505l-2.873.84a.5.5 0 0 1-.62-.62l.84-2.873a2 2 0 0 1 .506-.852z"/></svg>
          <span>Catat Penebusan</span>
        </a>
      </div>

      <h2 class="section__title">5 Pelanggaran Terbaru</h2>
      <ul class="record-list">
        <?php foreach ($pelanggaran as $p): ?>
          <li class="record">
            <span class="avatar" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($p['nama_siswa'], 0, 1))) ?></span>
            <div class="record__body">
              <p class="record__name"><?= e($p['nama_siswa']) ?> - <?= e($p['nama_kelas']) ?></p>
              <p class="record__desc"><?= e($p['nama_pelanggaran']) ?></p>
              <p class="record__desc"><?= e(tgl_indo($p['tanggal'])) ?> • <?= e($p['nama_pencatat']) ?></p>
            </div>
            <span class="record__points">+ <?= format_poin($p['poin_pelanggaran']) ?></span>
          </li>
        <?php endforeach; ?>
      </ul>
    </main>

    <?php include __DIR__ . '/../partials/bottom_nav.php'; ?>
  </div>
</body>
</html>