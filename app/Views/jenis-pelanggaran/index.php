<?php
// app/Views/jenis-pelanggaran/index.php
// Variabel dari controller: $jenis = [ ['id','kategori','nama','poin'], ... ], $pesan (opsional)
$jenis = $jenis ?? [];
$pesan = $pesan ?? null;

// Kelompokkan per kategori (urutan mengikuti data / ORDER BY di Model)
$grup = [];
foreach ($jenis as $j) {
  $grup[$j['kategori']][] = $j;
}

$title = 'Jenis Pelanggaran';
include __DIR__ . '/../partials/head.php';
?>
<div class="app">
  <div class="page page--full">

    <?php $judul = 'Jenis Pelanggaran'; include __DIR__ . '/../partials/header_utama.php'; ?>

    <main class="page__body">
      <?php if (empty($jenis)): ?>
        <p class="empty">Belum ada jenis pelanggaran.</p>
      <?php else: ?>
        <nav class="pills pills--scroll" aria-label="Filter kategori">
          <button type="button" class="pill is-active" data-filter="">Semua</button>
          <?php foreach (array_keys($grup) as $kat): ?>
            <button type="button" class="pill" data-filter="<?= e($kat) ?>"><?= e($kat) ?></button>
          <?php endforeach; ?>
        </nav>

        <ul class="menu-list" data-daftar data-per="10">
          <?php foreach ($jenis as $j): ?>
            <li data-kategori="<?= e($j['kategori']) ?>">
              <div class="jenis-card jenis-card--row">
                <a class="jenis-card__link" href="/jenis-pelanggaran/<?= urlencode((string) $j['id']) ?>/edit">
                  <span class="jenis-card__nama"><?= e($j['nama']) ?><small class="jenis-card__kategori"><?= e($j['kategori']) ?></small></span>
                  <span class="jenis-card__poin"><?= format_poin($j['poin']) ?> poin</span>
                </a>
                <button type="button" class="jenis-card__hapus js-hapus"
                        data-id="<?= (int) $j['id'] ?>" data-nama="<?= e($j['nama']) ?>"
                        aria-label="Hapus <?= e($j['nama']) ?>">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><path d="M10 11v6"/><path d="M14 11v6"/></svg>
                </button>
              </div>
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
    $cta = ['/jenis-pelanggaran/tambah', 'Tambah jenis pelanggaran'];
    include __DIR__ . '/../partials/bottom_nav.php'; ?>

<!-- Bottom sheet konfirmasi hapus -->
<div class="sheet-backdrop" id="backdrop" hidden></div>
<form class="sheet" id="sheet" method="post" role="dialog" aria-modal="true" aria-labelledby="judulSheet" hidden>
  <?= \App\Core\Csrf::field() ?>
  <input type="hidden" name="_method" value="DELETE">
  <div class="sheet__handle sheet__handle--maroon"></div>
  <h2 class="sheet__title" id="judulSheet">Hapus Jenis Pelanggaran?</h2>
  <p class="sheet__text">
    Jenis pelanggaran <b class="sheet__strong" id="namaHapus"></b> akan dihapus.
  </p>
  <div class="btn-row">
    <button type="button" class="btn btn--outline" id="batal">Batal</button>
    <button type="submit" class="btn btn--maroon">Hapus</button>
  </div>
</form>

<script src="/assets/js/jenis-pelanggaran-hapus.js"></script>
<script src="/assets/js/sheet-handle.js?v=2"></script>
<script src="/assets/js/daftar-halaman.js?v=1"></script>
</body>
</html>