<?php
// app/Views/kelas/index.php
$daftarKelas = $daftarKelas ?? [];
$title = 'Kelola Data Kelas';
$pesan = $pesan ?? null;

include __DIR__ . '/../partials/head.php';
?>
<div class="app page">

  <?php $judul = 'Kelola Data Kelas'; include __DIR__ . '/../partials/header_utama.php'; ?>

  <main class="page__body">
    <ul class="nav-list">
      <?php foreach ($daftarKelas as $k): ?>
      <li>
        <a class="nav-card<?= empty($k['aktif']) ? ' is-nonaktif' : '' ?>" href="/kelas/<?= (int) $k['id'] ?>/edit">
          <div class="nav-card__body">
            <p class="nav-card__title"><?= e($k['nama_kelas']) ?><?php if (empty($k['aktif'])): ?><span class="tag-nonaktif">Nonaktif</span><?php endif; ?></p>
            <p class="nav-card__sub"><?= empty($k['aktif']) ? 'Tidak digunakan' : 'Wali Kelas : ' . e($k['nama_wali_kelas'] ?? 'Belum ada wali') ?></p>
          </div>
          <svg class="nav-card__chev" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
        </a>
      </li>
      <?php endforeach; ?>
    </ul>
  </main>

  <?php
  $toastClass = 'toast-wrap--above-fab';
  include __DIR__ . '/../partials/toast.php';
  ?>

  <?php
  $active = '';
  if (\App\Core\Auth::role() === 'kesiswaan') {
      $cta = ['/kelas/tambah', 'Tambah kelas'];
  }
  include __DIR__ . '/../partials/bottom_nav.php'; ?>

</div>
</body>
</html>