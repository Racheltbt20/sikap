<?php
// app/Views/jenis-penebusan/index.php
// Variabel dari controller: $penebusan = [ ['id','nama','poin'], ... ]
$penebusan = $penebusan ?? [];
$pesan       = $pesan ?? null; 

$title = 'Jenis Penebusan';
include __DIR__ . '/../partials/head.php';
?>
<div class="app">
  <div class="page page--full">

    <?php $judul = 'Jenis Penebusan'; include __DIR__ . '/../partials/header_utama.php'; ?>

    <main class="page__body">
      <?php if (empty($penebusan)): ?>
        <p class="empty">Belum ada jenis penebusan.</p>
      <?php else: ?>
        <ul class="menu-list" data-daftar data-per="10">
          <?php foreach ($penebusan as $p): ?>
            <li>
              <a class="jenis-card" href="/jenis-penebusan/<?= urlencode((string) $p['id']) ?>/edit">
                <span class="jenis-card__nama"><?= e($p['nama']) ?></span>
                <span class="jenis-card__poin jenis-card__poin--ok"><?= format_poin($p['poin']) ?> poin</span>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
        <nav class="pagination" data-halaman aria-label="Navigasi halaman"></nav>
      <?php endif; ?>
    </main>

    <?php
    $toastClass = 'toast-wrap--no-nav toast-wrap--above-fab';
    include __DIR__ . '/../partials/toast.php';
    ?>

    <?php
    $active = '';
    $cta = ['/jenis-penebusan/tambah', 'Tambah jenis penebusan'];
    include __DIR__ . '/../partials/bottom_nav.php'; ?>
<script src="/assets/js/daftar-halaman.js?v=1"></script>
</body>
</html>