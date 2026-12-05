<?php
// app/Views/siswa/show.php
// Dipanggil dari SiswaController::show() -> GET /siswa/{id}
// Variabel dari controller:
//   $siswa               -> ['id', 'nama', 'kelas', 'kelas_id', 'absen', 'total_poin']
//   $riwayat_pelanggaran -> tiap item: judul, tanggal (Y-m-d), pelapor, poin
//   $riwayat_penebusan   -> tiap item: judul, tanggal (Y-m-d), pelapor, poin, status ('menunggu'|'selesai'|'ditolak')
$siswa               = $siswa ?? ['id' => 0, 'nama' => '', 'kelas' => '', 'kelas_id' => 0, 'absen' => 0, 'total_poin' => 0];
$riwayat_pelanggaran = $riwayat_pelanggaran ?? [];
$riwayat_penebusan   = $riwayat_penebusan ?? [];
$pesan               = $pesan ?? null;

$role     = label_role(\App\Core\Auth::role() ?? '');
$back_url = '/kelas/' . urlencode((string) $siswa['kelas_id']) . '/siswa';

// Kesiswaan dan Guru boleh mengedit data siswa
$bisaEdit = in_array($role, ['Kesiswaan', 'Guru'], true);

$badge = [
  'menunggu' => ['badge--wait',   'Menunggu'],
  'selesai'  => ['badge--done',   'Selesai'],
  'ditolak'  => ['badge--reject', 'Ditolak'],
];

$title = 'Detail Siswa';
include __DIR__ . '/../partials/head.php';
?>
  <div class="app page">

    <header class="pagebar">
      <a class="pagebar__back" href="<?= e($back_url) ?>" aria-label="Kembali">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
      </a>
      <h1 class="pagebar__title">Detail Siswa</h1>
    </header>

    <main class="page__body page__body--no-nav">

      <dl class="info-card">
        <div class="info-row"><dt>Nama</dt><dd><?= e($siswa['nama']) ?></dd></div>
        <div class="info-row"><dt>Kelas</dt><dd><?= e($siswa['kelas']) ?></dd></div>
        <div class="info-row"><dt>No. Absen</dt><dd><?= (int) $siswa['absen'] ?></dd></div>
        <div class="info-row"><dt>Total Poin</dt><dd class="info-row__danger"><?= format_poin($siswa['total_poin']) ?> poin</dd></div>
      </dl>

      <?php if ($bisaEdit): ?>
        <a class="btn btn--outline btn--edit" href="/siswa/<?= urlencode((string) $siswa['id']) ?>/edit">Edit Data Siswa</a>
      <?php endif; ?>

      <div class="tabs" role="tablist" aria-label="Riwayat">
        <button class="tab is-active" type="button" role="tab" id="tab-pelanggaran"
                aria-selected="true" aria-controls="panel-pelanggaran">Riwayat Pelanggaran</button>
        <button class="tab" type="button" role="tab" id="tab-penebusan"
                aria-selected="false" aria-controls="panel-penebusan">Riwayat Penebusan</button>
      </div>

      <section id="panel-pelanggaran" role="tabpanel" aria-labelledby="tab-pelanggaran">
        <?php if (empty($riwayat_pelanggaran)): ?>
          <p class="empty">Belum ada riwayat pelanggaran</p>
        <?php else: ?>
          <ul class="record-list">
            <?php foreach ($riwayat_pelanggaran as $r): ?>
              <li class="record">
                <div class="record__body">
                  <p class="record__name"><?= e($r['judul']) ?></p>
                  <p class="record__desc"><?= e(tgl_panjang($r['tanggal'])) ?> &bull; <?= e($r['pelapor']) ?></p>
                </div>
                <span class="record__points">+<?= format_poin($r['poin']) ?></span>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </section>

      <section id="panel-penebusan" role="tabpanel" aria-labelledby="tab-penebusan" hidden>
        <?php if (empty($riwayat_penebusan)): ?>
          <p class="empty">Belum ada riwayat penebusan</p>
        <?php else: ?>
          <ul class="record-list">
            <?php foreach ($riwayat_penebusan as $r):
              [$badgeClass, $badgeText] = $badge[$r['status'] ?? 'menunggu'] ?? $badge['menunggu']; ?>
              <li class="record">
                <div class="record__body">
                  <p class="record__name"><?= e($r['judul']) ?></p>
                  <p class="record__desc"><?= e(tgl_panjang($r['tanggal'])) ?> &bull; <?= e($r['pelapor']) ?></p>
                </div>
                <div class="record__side">
                  <span class="badge <?= $badgeClass ?>"><?= $badgeText ?></span>
                  <span class="record__points record__points--ok">-<?= format_poin($r['poin']) ?></span>
                </div>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </section>

    </main>
  </div>

  <script>
    // Pindah antara Riwayat Pelanggaran dan Riwayat Penebusan
    const tabs = document.querySelectorAll('.tab');
    tabs.forEach(tab => {
      tab.addEventListener('click', () => {
        tabs.forEach(t => {
          const aktif = t === tab;
          t.classList.toggle('is-active', aktif);
          t.setAttribute('aria-selected', aktif);
          document.getElementById(t.getAttribute('aria-controls')).hidden = !aktif;
        });
      });
    });
  </script>
<?php $toastClass = 'toast-wrap--no-nav'; // halaman ini tanpa bottom-nav dan tanpa FAB
include __DIR__ . '/../partials/toast.php'; ?>
</body>
</html>