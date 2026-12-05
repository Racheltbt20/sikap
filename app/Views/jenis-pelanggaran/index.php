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

    <header class="pagebar">
      <a href="/lainnya" class="pagebar__back" aria-label="Kembali">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
      </a>
      <h1 class="pagebar__title">Jenis Pelanggaran</h1>
    </header>

    <main class="page__body page__body--fab">
      <?php if (empty($grup)): ?>
        <p class="empty">Belum ada jenis pelanggaran. Tekan tombol + untuk menambah.</p>
      <?php endif; ?>

      <?php foreach ($grup as $kategori => $items): ?>
        <section class="menu-group">
          <h2 class="menu-group__title"><?= e($kategori) ?></h2>
          <ul class="menu-list">
            <?php foreach ($items as $j): ?>
              <li>
                <div class="jenis-card jenis-card--row">
                <a class="jenis-card__link" href="/jenis-pelanggaran/<?= urlencode((string) $j['id']) ?>/edit">
                    <span class="jenis-card__nama"><?= e($j['nama']) ?></span>
                    <span class="jenis-card__poin"><?= format_poin($j['poin']) ?> poin</span>
                </a>
                <button type="button" class="jenis-card__hapus js-hapus"
                        data-id="<?= (int) $j['id'] ?>" data-nama="<?= e($j['nama']) ?>"
                        aria-label="Hapus <?= e($j['nama']) ?>">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                </button>
                </div>
              </li>
            <?php endforeach; ?>
          </ul>
        </section>
      <?php endforeach; ?>
    </main>

    <?php if ($pesan): ?>
    <div class="toast-wrap toast-wrap--no-nav toast-wrap--above-fab">
      <p class="toast" id="toast" role="status"><?= e($pesan) ?></p>
    </div>
    <?php endif; ?>

    <div class="fab-wrap fab-wrap--no-nav">
      <a href="/jenis-pelanggaran/tambah" class="fab" aria-label="Tambah jenis pelanggaran">
        <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
      </a>
    </div>
  </div>
</div>

<!-- Bottom sheet konfirmasi hapus -->
<div class="sheet-backdrop" id="backdrop" hidden></div>
<form class="sheet" id="sheet" method="post" role="dialog" aria-modal="true" aria-labelledby="judulSheet" hidden>
  <?= \App\Core\Csrf::field() ?>
  <input type="hidden" name="_method" value="DELETE">
  <div class="sheet__handle sheet__handle--maroon"></div>
  <h2 class="sheet__title" id="judulSheet">Hapus Jenis Pelanggaran?</h2>
  <p class="sheet__text">
    Jenis pelanggaran <b class="sheet__strong" id="namaHapus"></b> akan dihapus dari sistem.
    Tindakan ini tidak dapat dibatalkan.
  </p>
  <div class="btn-row">
    <button type="button" class="btn btn--outline" id="batal">Batal</button>
    <button type="submit" class="btn btn--maroon">Hapus</button>
  </div>
</form>

<script>
(function () {
  var sheet = document.getElementById('sheet');
  var backdrop = document.getElementById('backdrop');
  var pemicu = null;

  function buka(tombol) {
    pemicu = tombol;
    document.getElementById('namaHapus').textContent = tombol.dataset.nama;
    sheet.action = '/jenis-pelanggaran/' + tombol.dataset.id;
    backdrop.hidden = false;
    sheet.hidden = false;
    document.getElementById('batal').focus();
  }

  function tutup() {
    sheet.hidden = true;
    backdrop.hidden = true;
    if (pemicu) pemicu.focus();
  }

  document.querySelectorAll('.js-hapus').forEach(function (t) {
    t.addEventListener('click', function () { buka(t); });
  });
  document.getElementById('batal').addEventListener('click', tutup);
  backdrop.addEventListener('click', tutup);
  document.addEventListener('keydown', function (ev) {
    if (ev.key === 'Escape' && !sheet.hidden) tutup();
  });
})();
</script>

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