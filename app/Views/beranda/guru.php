<?php
// app/Views/beranda/kesiswaan.php (isi sama untuk guru.php dan kepala-sekolah.php)
$user        = $user ?? ['nama' => '', 'role' => ''];
$pelanggaran = $pelanggaran ?? [];
$title = 'Beranda';
include __DIR__ . '/../partials/head.php';
?>
  <div class="app beranda">

    <?php include __DIR__ . '/../partials/beranda_atas.php'; ?>

    <section class="section">
      <div class="section__head">
        <h2 class="section__title">Pelanggaran terbaru</h2>
        <a class="section__link" href="/pelanggaran">Lihat semua</a>
      </div>

      <?php if (empty($pelanggaran)): ?>
        <p class="empty">Belum ada riwayat pelanggaran.</p>
      <?php else: ?>
        <ul class="record-list">
          <?php foreach ($pelanggaran as $p): ?>
            <li>
              <a class="record" href="/pelanggaran/<?= (int) $p['id'] ?>">
                <span class="avatar" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($p['nama_siswa'], 0, 1))) ?></span>
                <div class="record__body">
                  <p class="record__name"><?= e($p['nama_siswa']) ?></p>
                  <p class="record__meta"><?= e($p['nama_kelas']) ?> &bull; <?= e($p['nama_pencatat']) ?></p>
                </div>
                <span class="record__points">+<?= format_poin($p['poin_pelanggaran']) ?></span>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </section>

    <?php $active = 'beranda';
    include __DIR__ . '/../partials/bottom_nav.php'; ?>
  </div>
  <?php include __DIR__ . '/../partials/toast.php'; ?>
</body>
</html>