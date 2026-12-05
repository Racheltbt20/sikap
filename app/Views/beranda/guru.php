<?php
// app/Views/beranda/guru.php
$user        = $user ?? ['nama' => '', 'role' => ''];
$pelanggaran = $pelanggaran ?? [];
$title = 'Beranda';
include __DIR__ . '/../partials/head.php';
?>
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

    <section class="section">
      <h2 class="section__title">Aksi Cepat</h2>
      <div class="quick">
        <a class="quick__card" href="/pelanggaran/catat">
          <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 7v14"/><path d="M3 18a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h5a4 4 0 0 1 4 4 4 4 0 0 1 4-4h5a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1h-6a3 3 0 0 0-3 3 3 3 0 0 0-3-3z"/></svg>
          Catat Pelanggaran
        </a>
        <a class="quick__card" href="/siswa">
          <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12.5 22H18a2 2 0 0 0 2-2V7l-5-5H6a2 2 0 0 0-2 2v9.5"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M13.378 15.626a1 1 0 1 0-3.004-3.004l-5.01 5.012a2 2 0 0 0-.506.854l-.837 2.87a.5.5 0 0 0 .62.62l2.87-.837a2 2 0 0 0 .854-.506z"/></svg>
          Kelola Siswa
        </a>
      </div>
    </section>

    <section class="section">
      <h2 class="section__title">5 Pelanggaran Terbaru</h2>
      <?php if (empty($pelanggaran)): ?>
        <p class="empty">Belum ada pelanggaran.</p>
      <?php else: ?>
        <ul class="record-list">
          <?php foreach ($pelanggaran as $p): ?>
            <li class="record">
              <span class="avatar" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($p['nama_siswa'], 0, 1))) ?></span>
              <div class="record__body">
                <p class="record__name"><?= e($p['nama_siswa']) ?> - <?= e($p['nama_kelas']) ?></p>
                <p class="record__desc"><?= e($p['nama_pelanggaran']) ?></p>
                <p class="record__desc"><?= e(tgl_indo($p['tanggal'])) ?> &bull; <?= e($p['nama_pencatat']) ?></p>
              </div>
              <span class="record__points">+ <?= format_poin($p['poin_pelanggaran']) ?></span>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </section>

    <?php $active = 'beranda';
    include __DIR__ . '/../partials/bottom_nav.php'; ?>
  </div>
  <?php include __DIR__ . '/../partials/toast.php'; ?>
</body>
</html>