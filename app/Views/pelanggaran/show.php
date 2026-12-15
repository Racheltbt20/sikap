<?php
// app/Views/pelanggaran/show.php
$pelanggaran = $pelanggaran ?? [];
$p = $pelanggaran;

$title = 'Detail Pelanggaran';
include __DIR__ . '/../partials/head.php';
?>
<div class="app page">

  <header class="pagebar">
    <a class="pagebar__back" href="/pelanggaran" aria-label="Kembali" onclick="return pagebarBack(event, '/pelanggaran')">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
    </a>
    <h1 class="pagebar__title">Detail Pelanggaran</h1>
  </header>

  <main class="page__body page__body--no-nav">
    <dl class="info-card">
      <div class="info-row"><dt>Nama Siswa</dt><dd><?= e($p['nama_siswa']) ?></dd></div>
      <div class="info-row"><dt>Kelas</dt><dd><?= e($p['nama_kelas']) ?></dd></div>
      <div class="info-row"><dt>Kategori</dt><dd><?= e($p['nama_kategori']) ?></dd></div>
      <div class="info-row"><dt>Jenis Pelanggaran</dt><dd><?= e($p['nama_pelanggaran']) ?></dd></div>
      <div class="info-row"><dt>Poin</dt><dd class="info-row__danger">+<?= format_poin($p['poin_pelanggaran']) ?></dd></div>
      <div class="info-row"><dt>Tanggal</dt><dd><?= e(tgl_indo($p['tanggal'])) ?></dd></div>
      <div class="info-row"><dt>Dicatat oleh</dt><dd><?= e($p['nama_pencatat']) ?></dd></div>
    </dl>

    <h2 class="section__title section__title--flush">Foto Bukti</h2>
    <div class="photo-box">
      <?php if (!empty($p['foto_bukti'])): ?>
        <img src="/uploads/bukti/<?= e($p['foto_bukti']) ?>" alt="Foto bukti pelanggaran"
             data-zoom tabindex="0" role="button">
      <?php else: ?>
        <span>Foto bukti pelanggaran</span>
      <?php endif; ?>
    </div>
  </main>

</div>
<script src="/assets/js/foto-viewer.js?v=1"></script>
</body>
</html>