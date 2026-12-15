<?php
// app/Views/rekapitulasi-pelanggaran/index.php
$bisaEkspor = \App\Core\Auth::role() === 'kesiswaan';

$daftarRekap   = $daftarRekap ?? [];
$sudahFilter   = $sudahFilter ?? false;
$filterTingkat = $filterTingkat ?? '';
$tanggalAwal   = $tanggalAwal ?? '';
$tanggalAkhir  = $tanggalAkhir ?? '';
$currentPage   = $currentPage ?? 1;
$totalPages    = $totalPages ?? 1;

// Link halaman membawa filter yang sedang dipakai
$url = fn(int $hal) => '/rekapitulasi-pelanggaran?' . http_build_query([
    'tanggal_awal'  => $tanggalAwal,
    'tanggal_akhir' => $tanggalAkhir,
    'tingkat'       => $filterTingkat,
    'page'          => $hal,
]);

$title = 'Rekapitulasi Pelanggaran';
include __DIR__ . '/../partials/head.php';
?>
<div class="app page">

  <?php $judul = 'Rekapitulasi'; include __DIR__ . '/../partials/header_utama.php'; ?>

  <form class="page__body" method="get" action="/rekapitulasi-pelanggaran">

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

    <?php if ($sudahFilter): ?>
    <div class="rekap-head">
      <h2 class="rekap-head__title">Daftar siswa</h2>
      <?php if ($bisaEkspor && !empty($daftarRekap)): ?>
        <button type="submit" class="icon-act" formaction="/rekapitulasi-pelanggaran/export"
                aria-label="Unduh rekapitulasi">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3v12"/><path d="m7 11 5 5 5-5"/><path d="M4 21h16"/></svg>
        </button>
      <?php endif; ?>
    </div>
    <?php endif; ?>

    <?php if (!$sudahFilter): ?>
    <?php elseif (empty($daftarRekap)): ?>
      <p class="empty">Tidak ada data pelanggaran pada periode ini.</p>
    <?php else: ?>
      <?php foreach ($daftarRekap as $siswa): ?>
      <details class="rekap-card">
        <summary class="record">
          <div class="avatar" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($siswa['nama_siswa'], 0, 1))) ?></div>
          <div class="record__body">
            <p class="record__name"><?= e($siswa['nama_siswa']) ?> - <?= e($siswa['nama_kelas']) ?></p>
            <p class="record__desc"><?= (int) $siswa['jumlah_pelanggaran'] ?> pelanggaran tercatat</p>
          </div>
          <span class="record__points"><?= format_poin($siswa['total_poin']) ?> poin</span>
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

      <?php if ($totalPages > 1): ?>
        <nav class="pagination" aria-label="Navigasi halaman">
          <?php if ($currentPage > 1): ?>
            <a class="pagination__item" href="<?= e($url($currentPage - 1)) ?>" aria-label="Halaman sebelumnya">&lsaquo;</a>
          <?php else: ?>
            <span class="pagination__item" aria-disabled="true" aria-label="Halaman sebelumnya">&lsaquo;</span>
          <?php endif; ?>

          <?php foreach (pagination_pages($currentPage, $totalPages) as $p): ?>
            <?php if ($p === '...'): ?>
              <span class="pagination__ellipsis">&hellip;</span>
            <?php elseif ($p === $currentPage): ?>
              <span class="pagination__item is-active" aria-current="page"><?= $p ?></span>
            <?php else: ?>
              <a class="pagination__item" href="<?= e($url($p)) ?>"><?= $p ?></a>
            <?php endif; ?>
          <?php endforeach; ?>

          <?php if ($currentPage < $totalPages): ?>
            <a class="pagination__item" href="<?= e($url($currentPage + 1)) ?>" aria-label="Halaman berikutnya">&rsaquo;</a>
          <?php else: ?>
            <span class="pagination__item" aria-disabled="true" aria-label="Halaman berikutnya">&rsaquo;</span>
          <?php endif; ?>
        </nav>
      <?php endif; ?>
    <?php endif; ?>
  </form>

  <?php $active = 'rekap';
  include __DIR__ . '/../partials/bottom_nav.php'; ?>
</div>
<?php include __DIR__ . '/../partials/toast.php'; ?>
</body>
</html>