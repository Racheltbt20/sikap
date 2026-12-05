<?php
// app/Views/pelanggaran/index.php
$daftarPelanggaran = $daftarPelanggaran ?? [];
$totalPages        = $totalPages ?? 1;
$currentPage       = $currentPage ?? 1;
$totalData         = $totalData ?? 0;
$pesan             = $pesan ?? null;

$title = 'Pelanggaran';

include __DIR__ . '/../partials/head.php';
?>
<div class="app page">

  <header class="pagebar">
    <h1 class="pagebar__title">Pelanggaran</h1>
  </header>

  <main class="page__body">
    <input type="search" id="cari" class="search" placeholder="Cari nama siswa..."
           aria-label="Cari nama siswa" autocomplete="off">

    <ul class="record-list" id="daftar">
      <?php foreach ($daftarPelanggaran as $r): ?>
      <li data-search="<?= e(strtolower($r['nama_siswa'])) ?>">
        <a class="record" href="/pelanggaran/<?= (int) $r['id'] ?>">
          <div class="avatar"><?= e(strtoupper(mb_substr($r['nama_siswa'], 0, 1))) ?></div>
          <div class="record__body">
            <p class="record__name"><?= e($r['nama_siswa']) ?> - <?= e($r['nama_kelas']) ?></p>
            <p class="record__desc"><?= e($r['nama_pelanggaran']) ?></p>
            <p class="record__desc"><?= e(tgl_indo($r['tanggal'])) ?> &bull; <b><?= e($r['nama_pencatat']) ?></b></p>
          </div>
          <span class="record__points record__points--maroon">+<?= format_poin($r['poin_pelanggaran']) ?></span>
        </a>
      </li>
      <?php endforeach; ?>
    </ul>

    <p class="empty" id="kosong" <?= empty($daftarPelanggaran) ? '' : 'hidden' ?>>Siswa tidak ditemukan.</p>

    <?php if ($totalPages > 1): ?>
      <nav class="pagination" aria-label="Navigasi halaman">
        <?php if ($currentPage > 1): ?>
          <a class="pagination__item" href="/pelanggaran?page=<?= $currentPage - 1 ?>" aria-label="Halaman sebelumnya">&lsaquo;</a>
        <?php else: ?>
          <span class="pagination__item" aria-disabled="true" aria-label="Halaman sebelumnya">&lsaquo;</span>
        <?php endif; ?>

        <?php foreach (pagination_pages($currentPage, $totalPages) as $p): ?>
          <?php if ($p === '...'): ?>
            <span class="pagination__ellipsis">&hellip;</span>
          <?php elseif ($p === $currentPage): ?>
            <span class="pagination__item is-active" aria-current="page"><?= $p ?></span>
          <?php else: ?>
            <a class="pagination__item" href="/pelanggaran?page=<?= $p ?>"><?= $p ?></a>
          <?php endif; ?>
        <?php endforeach; ?>

        <?php if ($currentPage < $totalPages): ?>
          <a class="pagination__item" href="/pelanggaran?page=<?= $currentPage + 1 ?>" aria-label="Halaman berikutnya">&rsaquo;</a>
        <?php else: ?>
          <span class="pagination__item" aria-disabled="true" aria-label="Halaman berikutnya">&rsaquo;</span>
        <?php endif; ?>
      </nav>
      <p class="pagination__info">Menampilkan halaman <?= $currentPage ?> dari <?= $totalPages ?> (<?= $totalData ?> data)</p>
    <?php endif; ?>
  </main>

  <?php if ($pesan): ?>
  <div class="toast-wrap toast-wrap--above-fab">
    <p class="toast" id="toast" role="status"><?= e($pesan) ?></p>
  </div>
  <?php endif; ?>

  <div class="fab-wrap">
    <a class="fab" href="/pelanggaran/catat" aria-label="Catat pelanggaran baru">
      <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
    </a>
  </div>

  <?php $active = 'pelanggaran';
  include __DIR__ . '/../partials/bottom_nav.php'; ?>
</div>

<?php include __DIR__ . '/../partials/search_script.php'; ?>

<?php if ($pesan): ?>
<script>
  setTimeout(function () {
    var t = document.getElementById('toast');
    if (t) t.parentNode.remove();
  }, 3000);
</script>
<?php endif; ?>

</body>
</html>