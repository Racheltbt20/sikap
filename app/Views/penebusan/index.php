<?php
// app/Views/penebusan/index.php
$daftarPenebusan = $daftarPenebusan ?? [];
$totalPages      = $totalPages ?? 1;
$currentPage     = $currentPage ?? 1;
$totalData       = $totalData ?? 0;

$bisaKelola = \App\Core\Auth::role() === 'kesiswaan';

$title = 'Penebusan';
include __DIR__ . '/../partials/head.php';

$badge = [
  'pending' => ['badge--wait',   'Menunggu'],
  'selesai' => ['badge--done',   'Selesai'],
  'ditolak' => ['badge--reject', 'Ditolak'],
];
?>
<div class="app page">

  <header class="pagebar">
    <h1 class="pagebar__title">Penebusan</h1>
  </header>

  <main class="page__body">
    <input type="search" id="cari" class="search" placeholder="Cari nama siswa..."
           aria-label="Cari nama siswa" autocomplete="off">

    <?php if (empty($daftarPenebusan)): ?>
      <p class="empty">Belum ada data penebusan.</p>
    <?php else: ?>
      <ul class="record-list" id="daftar">
        <?php foreach ($daftarPenebusan as $r):
          [$badgeClass, $badgeText] = $badge[$r['status']] ?? $badge['pending'];
          $isi = '
            <div class="avatar" aria-hidden="true">' . e(mb_strtoupper(mb_substr($r['nama_siswa'], 0, 1))) . '</div>
            <div class="record__body">
              <p class="record__name">' . e($r['nama_siswa']) . ' - ' . e($r['nama_kelas']) . '</p>
              <p class="record__desc">Tugas: ' . e($r['nama_tugas']) . '</p>
            </div>
            <div class="record__side">
              <span class="badge ' . $badgeClass . '">' . $badgeText . '</span>
              <span class="record__points record__points--ok">-' . format_poin($r['poin_penebusan']) . '</span>
            </div>';
        ?>
        <li data-search="<?= e(mb_strtolower($r['nama_siswa'])) ?>">
          <?php if ($bisaKelola && $r['status'] === 'pending'): ?>
            <button type="button" class="record record--btn"
                    data-sheet
                    data-id="<?= (int) $r['id'] ?>"
                    data-nama="<?= e($r['nama_siswa']) ?>"
                    data-kelas="<?= e($r['nama_kelas']) ?>"
                    data-poin="-<?= format_poin($r['poin_penebusan']) ?>"><?= $isi ?></button>
          <?php else: ?>
            <div class="record"><?= $isi ?></div>
          <?php endif; ?>
        </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>

    <p class="empty" id="kosong" hidden>Siswa tidak ditemukan.</p>

    <?php if ($totalPages > 1): ?>
      <nav class="pagination" aria-label="Navigasi halaman">
        <?php if ($currentPage > 1): ?>
          <a class="pagination__item" href="/penebusan?page=<?= $currentPage - 1 ?>" aria-label="Halaman sebelumnya">&lsaquo;</a>
        <?php else: ?>
          <span class="pagination__item" aria-disabled="true" aria-label="Halaman sebelumnya">&lsaquo;</span>
        <?php endif; ?>

        <?php foreach (pagination_pages($currentPage, $totalPages) as $p): ?>
          <?php if ($p === '...'): ?>
            <span class="pagination__ellipsis">&hellip;</span>
          <?php elseif ($p === $currentPage): ?>
            <span class="pagination__item is-active" aria-current="page"><?= $p ?></span>
          <?php else: ?>
            <a class="pagination__item" href="/penebusan?page=<?= $p ?>"><?= $p ?></a>
          <?php endif; ?>
        <?php endforeach; ?>

        <?php if ($currentPage < $totalPages): ?>
          <a class="pagination__item" href="/penebusan?page=<?= $currentPage + 1 ?>" aria-label="Halaman berikutnya">&rsaquo;</a>
        <?php else: ?>
          <span class="pagination__item" aria-disabled="true" aria-label="Halaman berikutnya">&rsaquo;</span>
        <?php endif; ?>
      </nav>
      <p class="pagination__info">Menampilkan halaman <?= $currentPage ?> dari <?= $totalPages ?> (<?= $totalData ?> data)</p>
    <?php endif; ?>
  </main>

  <?php if ($bisaKelola): ?>
  <div class="fab-wrap">
    <a class="fab" href="/penebusan/catat?dari=penebusan" aria-label="Catat penebusan">
      <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
    </a>
  </div>

  <div class="sheet-backdrop" id="sheetBackdrop" hidden></div>
  <form class="sheet" id="sheet" method="post" action=""
        role="dialog" aria-modal="true" aria-label="Verifikasi penebusan" hidden>
    <?= \App\Core\Csrf::field() ?>
    <input type="hidden" name="_method" value="PUT">
    <div class="sheet__handle"></div>
    <p class="sheet__text">Sebelum mengonfirmasi, pastikan bahwa siswa benar-benar sudah menyelesaikan tugas.</p>

    <dl class="info-card">
      <div class="info-row"><dt>Nama</dt><dd id="sheetNama"></dd></div>
      <div class="info-row"><dt>Kelas</dt><dd id="sheetKelas"></dd></div>
      <div class="info-row"><dt>Poin ditebus</dt><dd class="info-row__ok" id="sheetPoin"></dd></div>
    </dl>

    <div class="btn-row">
      <button type="submit" name="keputusan" value="ditolak" class="btn btn--danger">Ditolak</button>
      <button type="submit" name="keputusan" value="selesai" class="btn btn--success">Selesai</button>
    </div>
  </form>
  <?php endif; ?>

  <?php $active = 'penebusan';
  include __DIR__ . '/../partials/bottom_nav.php'; ?>
</div>

<?php include __DIR__ . '/../partials/search_script.php'; ?>

<?php if ($bisaKelola): ?>
<script>
(function () {
  var sheet = document.getElementById('sheet');
  var backdrop = document.getElementById('sheetBackdrop');

  function buka(btn) {
    sheet.action = '/penebusan/' + btn.dataset.id + '/verifikasi';
    document.getElementById('sheetNama').textContent = btn.dataset.nama;
    document.getElementById('sheetKelas').textContent = btn.dataset.kelas;
    document.getElementById('sheetPoin').textContent = btn.dataset.poin;
    sheet.hidden = false;
    backdrop.hidden = false;
  }
  function tutup() {
    sheet.hidden = true;
    backdrop.hidden = true;
  }

  document.querySelectorAll('[data-sheet]').forEach(function (btn) {
    btn.addEventListener('click', function () { buka(btn); });
  });
  backdrop.addEventListener('click', tutup);
  document.addEventListener('keydown', function (ev) {
    if (ev.key === 'Escape') tutup();
  });
})();
</script>
<?php endif; ?>
<?php include __DIR__ . '/../partials/toast.php'; ?>
</body>
</html>