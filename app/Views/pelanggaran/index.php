<?php
// app/Views/pelanggaran/index.php
$daftarPelanggaran = $daftarPelanggaran ?? [];
$totalPages        = $totalPages ?? 1;
$currentPage       = $currentPage ?? 1;
$pesan             = $pesan ?? null;

// Kelompokkan per tanggal supaya tanggal tidak diulang di tiap baris
$labelTanggal = function (string $tgl): string {
    if ($tgl === date('Y-m-d')) {
        return 'Hari ini';
    }
    if ($tgl === date('Y-m-d', strtotime('-1 day'))) {
        return 'Kemarin';
    }
    return tgl_panjang($tgl);
};
$perTanggal = [];
foreach ($daftarPelanggaran as $r) {
    $perTanggal[$r['tanggal']][] = $r;
}

$title = 'Pelanggaran';

include __DIR__ . '/../partials/head.php';
?>
<div class="app page">

  <?php $judul = 'Pelanggaran'; include __DIR__ . '/../partials/header_utama.php'; ?>

  <main class="page__body">

    <?php if (empty($perTanggal)): ?>
      <p class="empty">Belum ada riwayat pelanggaran.</p>
    <?php else: ?>
      <?php foreach ($perTanggal as $tgl => $baris): ?>
        <h2 class="group-label"><?= e($labelTanggal((string) $tgl)) ?></h2>
        <ul class="record-list">
          <?php foreach ($baris as $r): ?>
          <li>
            <a class="record" href="/pelanggaran/<?= (int) $r['id'] ?>">
              <div class="avatar" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($r['nama_siswa'], 0, 1))) ?></div>
              <div class="record__body">
                <p class="record__name"><?= e($r['nama_siswa']) ?></p>
                <p class="record__meta"><?= e($r['nama_kelas']) ?> &bull; <?= e($r['nama_pencatat']) ?></p>
              </div>
              <span class="record__points">+<?= format_poin($r['poin_pelanggaran']) ?></span>
            </a>
          </li>
          <?php endforeach; ?>
        </ul>
      <?php endforeach; ?>
    <?php endif; ?>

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
    <?php endif; ?>
  </main>

  <?php $active = 'pelanggaran';
  include __DIR__ . '/../partials/bottom_nav.php'; ?>
</div>

<?php include __DIR__ . '/../partials/toast.php'; ?>

</body>
</html>