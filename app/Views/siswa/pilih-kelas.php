<?php
// app/Views/siswa/pilih-kelas.php
// Dipanggil dari SiswaController::pilihKelas() -> GET /siswa
// Variabel dari controller:
//   $kelas  = [ ['id','nama','jumlah','wali'], ... ]
//   $kelola = bool (true kalau ini mode "Kelola Data Siswa", false kalau cuma mode lihat)
//   $pesan  = flash message (opsional)
$kelas  = $kelas ?? [];
$kelola = $kelola ?? true;
$role   = label_role(\App\Core\Auth::role() ?? '');

$back_url = ($kelola && $role === 'Kesiswaan') ? '/lainnya' : '/beranda';
$judul    = $kelola ? 'Kelola Data Siswa' : 'Data Siswa';
$active   = ($kelola && $role === 'Kesiswaan') ? 'lainnya' : ($kelola ? 'beranda' : '');

$title = $judul;
include __DIR__ . '/../partials/head.php';
?>
<div class="app page">

  <header class="pagebar">
    <a class="pagebar__back" href="<?= e($back_url) ?>" aria-label="Kembali">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
    </a>
    <h1 class="pagebar__title"><?= e($judul) ?></h1>
  </header>

  <main class="page__body">
    <?php if (empty($kelas)): ?>
      <p class="empty">Belum ada data kelas.</p>
    <?php else: ?>
      <ul class="nav-list">
        <?php foreach ($kelas as $k): ?>
          <li>
            <a class="nav-card" href="/kelas/<?= urlencode((string) $k['id']) ?>/siswa">
              <div class="nav-card__body">
                <p class="nav-card__title"><?= e($k['nama']) ?></p>
                <p class="nav-card__sub"><?= (int) $k['jumlah'] ?> Siswa &bull; Wali Kelas : <?= e($k['wali']) ?></p>
              </div>
              <svg class="nav-card__chev" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </main>

  <?php include __DIR__ . '/../partials/bottom_nav.php'; ?>
</div>
<?php $toastClass = ''; // halaman ini ada bottom-nav, tapi tidak ada FAB
include __DIR__ . '/../partials/toast.php'; ?>
</body>
</html>