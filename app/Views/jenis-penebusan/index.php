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

    <header class="pagebar">
      <a href="/lainnya" class="pagebar__back" aria-label="Kembali">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
      </a>
      <h1 class="pagebar__title">Jenis Penebusan</h1>
    </header>

    <main class="page__body page__body--fab">
      <?php if (empty($penebusan)): ?>
        <p class="empty">Belum ada jenis penebusan. Tekan tombol + untuk menambah.</p>
      <?php else: ?>
        <ul class="menu-list">
          <?php foreach ($penebusan as $p): ?>
            <li>
              <a class="jenis-card" href="/jenis-penebusan/<?= urlencode((string) $p['id']) ?>/edit">
                <span class="jenis-card__nama"><?= e($p['nama']) ?></span>
                <span class="jenis-card__poin jenis-card__poin--ok"><?= format_poin($p['poin']) ?> poin</span>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </main>

    <?php if ($pesan): ?>
    <div class="toast-wrap toast-wrap--no-nav toast-wrap--above-fab">
      <p class="toast" id="toast" role="status"><?= e($pesan) ?></p>
    </div>
    <?php endif; ?>

    <div class="fab-wrap fab-wrap--no-nav">
      <a href="/jenis-penebusan/tambah" class="fab" aria-label="Tambah jenis penebusan">
        <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
      </a>
    </div>
  </div>
</div>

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