<?php
// app/Views/kelas/index.php
$daftarKelas = $daftarKelas ?? [];
$title = 'Kelola Data Kelas';
$pesan = $pesan ?? null;

include __DIR__ . '/../partials/head.php';
?>
<div class="app page">

  <header class="pagebar">
    <a class="pagebar__back" href="/lainnya" aria-label="Kembali">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
    </a>
    <h1 class="pagebar__title">Kelola Data Kelas</h1>
  </header>

  <main class="page__body">
    <ul class="nav-list">
      <?php foreach ($daftarKelas as $k): ?>
      <li>
        <a class="nav-card" href="/kelas/<?= (int) $k['id'] ?>/edit">
          <div class="nav-card__body">
            <p class="nav-card__title"><?= e($k['nama_kelas']) ?></p>
            <p class="nav-card__sub">Wali Kelas : <?= e($k['nama_wali_kelas'] ?? 'Belum ada wali') ?></p>
          </div>
          <svg class="nav-card__chev" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
        </a>
      </li>
      <?php endforeach; ?>
    </ul>
  </main>

  <?php if ($pesan): ?>
  <div class="toast-wrap toast-wrap--above-fab">
    <p class="toast" id="toast" role="status"><?= e($pesan) ?></p>
  </div>
  <?php endif; ?>

  <?php if (\App\Core\Auth::role() === 'kesiswaan'): ?>
  <div class="fab-wrap">
    <a class="fab" href="/kelas/tambah" aria-label="Tambah kelas">
      <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
    </a>
  </div>
  <?php endif; ?>

  <?php $active = 'lainnya';
  include __DIR__ . '/../partials/bottom_nav.php'; ?>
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