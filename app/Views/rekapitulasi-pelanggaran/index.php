<?php
// app/Views/rekapitulasi-pelanggaran/index.php
$bisaEkspor = \App\Core\Auth::role() === 'kesiswaan';

$daftarRekap   = $daftarRekap ?? [];
$sudahFilter   = $sudahFilter ?? false;
$filterTingkat = $filterTingkat ?? '';
$tanggalAwal   = $tanggalAwal ?? '';
$tanggalAkhir  = $tanggalAkhir ?? '';

$title = 'Rekapitulasi Pelanggaran';
include __DIR__ . '/../partials/head.php';
?>
<div class="app page">

  <header class="pagebar">
    <a class="pagebar__back" href="/lainnya" aria-label="Kembali">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
    </a>
    <h1 class="pagebar__title">Rekapitulasi Pelanggaran</h1>
  </header>

  <form class="page__body page__body--no-nav" method="get" action="/rekapitulasi-pelanggaran">

    <div class="field-row">
      <div class="field">
        <label class="field__label" for="tanggal_awal">Tanggal Awal</label>
        <input class="field__input" type="date" id="tanggal_awal" name="tanggal_awal"
               value="<?= e($tanggalAwal) ?>" required>
      </div>
      <div class="field">
        <label class="field__label" for="tanggal_akhir">Tanggal Akhir</label>
        <input class="field__input" type="date" id="tanggal_akhir" name="tanggal_akhir"
               value="<?= e($tanggalAkhir) ?>" required>
      </div>
    </div>

    <div class="field">
      <label class="field__label" for="tingkat">Tingkat</label>
      <select class="field__select" id="tingkat" name="tingkat">
        <option value="" <?= $filterTingkat === '' ? 'selected' : '' ?>>Semua Tingkat</option>
        <?php foreach (\App\Models\Kelas::DAFTAR_TINGKAT as $t): ?>
          <option value="<?= e($t) ?>" <?= $filterTingkat === $t ? 'selected' : '' ?>><?= e($t) ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <button type="submit" class="btn btn--soft">Tampilkan</button>

    <h2 class="section__title section__title--lg">Rekapitulasi Pelanggaran</h2>

    <?php if (!$sudahFilter): ?>
      <p class="empty">Pilih rentang tanggal, lalu tekan Tampilkan.</p>
    <?php elseif (empty($daftarRekap)): ?>
      <p class="empty">Tidak ada data pelanggaran pada periode ini.</p>
    <?php else: ?>
      <?php foreach ($daftarRekap as $siswa): ?>
      <details class="rekap-card">
        <summary class="record">
          <div class="avatar avatar--blank" aria-hidden="true"></div>
          <div class="record__body">
            <p class="record__name"><?= e($siswa['nama_siswa']) ?> - <?= e($siswa['nama_kelas']) ?></p>
            <p class="record__desc"><?= (int) $siswa['jumlah_pelanggaran'] ?> Pelanggaran tercatat</p>
          </div>
          <span class="record__points record__points--maroon"><?= format_poin($siswa['total_poin']) ?> poin</span>
          <svg class="rekap-chev" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
        </summary>
        <div class="rekap-card__body">
          <?php foreach ($siswa['rincian'] as $r): ?>
          <div class="rekap-detail-row">
            <div>
              <p class="rekap-detail-row__jenis"><?= e($r['nama_pelanggaran']) ?></p>
              <p class="rekap-detail-row__tanggal"><?= e(format_tanggal_kejadian($r['tanggal'])) ?></p>
            </div>
            <span class="rekap-detail-row__poin">+<?= format_poin($r['total_poin']) ?></span>
          </div>
          <?php endforeach; ?>
        </div>
      </details>
      <?php endforeach; ?>

      <?php if ($bisaEkspor): ?>
        <button type="submit" class="btn btn--export"
                formaction="/rekapitulasi-pelanggaran/export">Ekspor ke Excel</button>
      <?php endif; ?>
    <?php endif; ?>
  </form>

</div>
<?php
$toastClass = 'toast-wrap--no-nav';
include __DIR__ . '/../partials/toast.php';
?>
</body>
</html>