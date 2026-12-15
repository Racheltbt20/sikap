<?php
// app/Views/penebusan/index.php
$daftarPenebusan = $daftarPenebusan ?? [];
$totalPages      = $totalPages ?? 1;
$currentPage     = $currentPage ?? 1;
$status          = $status ?? 'pending';
$tanpaAnimasi = isset($_GET['status']) || isset($_GET['page']);

$bisaKelola = \App\Core\Auth::role() === 'kesiswaan';

$pill = [
  'pending' => 'Menunggu',
  'selesai' => 'Selesai',
  'ditolak' => 'Ditolak',
];
$kosong = [
  'pending' => 'Tidak ada penebusan yang menunggu verifikasi.',
  'selesai' => 'Belum ada penebusan yang selesai.',
  'ditolak' => 'Belum ada penebusan yang ditolak.',
];
$url = fn(int $hal) => '/penebusan?status=' . $status . '&page=' . $hal;

$title = 'Penebusan';
include __DIR__ . '/../partials/head.php';
?>
<div class="app page">

  <?php $judul = 'Penebusan'; include __DIR__ . '/../partials/header_utama.php'; ?>

  <main class="page__body">

    <nav class="pills" aria-label="Filter status penebusan">
      <?php foreach ($pill as $kode => $label): ?>
        <a class="pill<?= $status === $kode ? ' is-active' : '' ?>"
           href="/penebusan?status=<?= $kode ?>"
           <?= $status === $kode ? 'aria-current="true"' : '' ?>><?= $label ?></a>
      <?php endforeach; ?>
    </nav>

    <?php if (empty($daftarPenebusan)): ?>
      <p class="empty"><?= e($kosong[$status]) ?></p>
    <?php else: ?>
      <ul class="record-list<?= $tanpaAnimasi ? ' tanpa-animasi' : '' ?>">
        <?php foreach ($daftarPenebusan as $r):
          $poinTampil = ($r['status'] === 'selesai' && $r['poin_terpakai'] !== null)
              ? $r['poin_terpakai']
              : $r['poin_penebusan'];
          $bisaVerifikasi = $bisaKelola && $r['status'] === 'pending';
        ?>
        <li>
          <button type="button" class="record record--btn"
                  data-sheet
                  data-id="<?= (int) $r['id'] ?>"
                  data-nama="<?= e($r['nama_siswa']) ?>"
                  data-kelas="<?= e($r['nama_kelas']) ?>"
                  data-tugas="<?= e($r['nama_tugas']) ?>"
                  data-poin="-<?= format_poin($poinTampil) ?>"
                  data-status="<?= e($r['status']) ?>"
                  data-aksi="<?= $bisaVerifikasi ? '1' : '0' ?>">
            <div class="avatar" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($r['nama_siswa'], 0, 1))) ?></div>
            <div class="record__body">
              <p class="record__name"><?= e($r['nama_siswa']) ?></p>
              <p class="record__meta"><?= e($r['nama_kelas']) ?> &bull; <?= e(tgl_indo($r['tanggal_awal'])) ?></p>
            </div>
            <span class="record__points record__points--ok">-<?= format_poin($poinTampil) ?></span>
          </button>
        </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>

    <?php if ($totalPages > 1): ?>
      <nav class="pagination" aria-label="Navigasi halaman">
        <?php if ($currentPage > 1): ?>
          <a class="pagination__item" href="<?= $url($currentPage - 1) ?>" aria-label="Halaman sebelumnya">&lsaquo;</a>
        <?php else: ?>
          <span class="pagination__item" aria-disabled="true" aria-label="Halaman sebelumnya">&lsaquo;</span>
        <?php endif; ?>

        <?php foreach (pagination_pages($currentPage, $totalPages) as $p): ?>
          <?php if ($p === '...'): ?>
            <span class="pagination__ellipsis">&hellip;</span>
          <?php elseif ($p === $currentPage): ?>
            <span class="pagination__item is-active" aria-current="page"><?= $p ?></span>
          <?php else: ?>
            <a class="pagination__item" href="<?= $url($p) ?>"><?= $p ?></a>
          <?php endif; ?>
        <?php endforeach; ?>

        <?php if ($currentPage < $totalPages): ?>
          <a class="pagination__item" href="<?= $url($currentPage + 1) ?>" aria-label="Halaman berikutnya">&rsaquo;</a>
        <?php else: ?>
          <span class="pagination__item" aria-disabled="true" aria-label="Halaman berikutnya">&rsaquo;</span>
        <?php endif; ?>
      </nav>
    <?php endif; ?>
  </main>

  <!-- Detail penebusan: dibuka dari semua baris, untuk semua peran -->
  <div class="sheet-backdrop" id="sheetBackdrop" hidden></div>
  <form class="sheet" id="sheet" method="post" action=""
        role="dialog" aria-modal="true" aria-label="Detail penebusan" hidden>
    <?= \App\Core\Csrf::field() ?>
    <input type="hidden" name="_method" value="PUT">
    <div class="sheet__handle"></div>

    <dl class="info-card">
      <div class="info-row"><dt>Nama</dt><dd id="sheetNama"></dd></div>
      <div class="info-row"><dt>Kelas</dt><dd id="sheetKelas"></dd></div>
      <div class="info-row"><dt>Tugas</dt><dd id="sheetTugas"></dd></div>
      <div class="info-row"><dt>Poin ditebus</dt><dd class="info-row__ok" id="sheetPoin"></dd></div>
      <div class="info-row"><dt>Status</dt><dd id="sheetStatus"></dd></div>
    </dl>

    <div id="sheetAksi" hidden>
      <div class="btn-row">
        <button type="submit" name="keputusan" value="ditolak" class="btn btn--danger">Ditolak</button>
        <button type="submit" name="keputusan" value="selesai" class="btn btn--success">Selesai</button>
      </div>
    </div>

    <button type="button" class="btn btn--outline" id="sheetTutup" style="margin-top:0" hidden>Tutup</button>
  </form>

  <?php
  $active = 'penebusan';
  $navDiam = $tanpaAnimasi;
  if ($bisaKelola) {
      $cta = ['/penebusan/catat?dari=penebusan', 'Catat penebusan'];
  }
  include __DIR__ . '/../partials/bottom_nav.php'; ?>
</div>

<script src="<?= asset('/assets/js/penebusan-verifikasi.js') ?>"></script>
<?php include __DIR__ . '/../partials/toast.php'; ?>
<script src="<?= asset('/assets/js/sheet-handle.js') ?>"></script>
</body>
</html>