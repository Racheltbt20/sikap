<?php
// app/Views/siswa/index.php
// Dipanggil dari SiswaController::indexByKelas() -> GET /kelas/{idKelas}/siswa
// Variabel dari controller:
//   $kelas  = ['id','nama']
//   $daftar = [ ['id','nama','absen'], ... ]
//   $pesan  = flash message (opsional)
$title = 'Siswa';

$kelas  = $kelas ?? ['id' => 0, 'nama' => ''];
$daftar = $daftar ?? [];
$role   = label_role(\App\Core\Auth::role() ?? '');
$bisaEdit = in_array($role, ['Kesiswaan', 'Guru'], true);

include __DIR__ . '/../partials/head.php';
?>
<div class="app page">

  <header class="pagebar">
    <a class="pagebar__back" href="/siswa" aria-label="Kembali">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
    </a>
    <h1 class="pagebar__title">Siswa - <?= e($kelas['nama']) ?></h1>
  </header>

  <main class="page__body">
    <input class="search" type="search" id="cari" placeholder="Cari nama siswa..." autocomplete="off">

    <ul class="nav-list" id="daftar">
      <?php foreach ($daftar as $s): ?>
      <li data-search="<?= e(mb_strtolower($s['nama'] . ' ' . sprintf('%02d', (int) $s['absen']))) ?>">
        <div class="nav-card nav-card--row">
          <a class="nav-card__link" href="/siswa/<?= urlencode((string) $s['id']) ?>">
            <div class="avatar" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($s['nama'], 0, 1))) ?></div>
            <div class="nav-card__body">
              <p class="nav-card__title"><?= e($s['nama']) ?></p>
              <p class="nav-card__sub">No. Absen : <?= sprintf('%02d', (int) $s['absen']) ?></p>
            </div>
          </a>
          <?php if ($bisaEdit): ?>
            <button type="button" class="icon-btn" aria-label="Hapus <?= e($s['nama']) ?>"
                    data-hapus data-id="<?= e($s['id']) ?>" data-nama="<?= e($s['nama']) ?>">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
          <?php endif; ?>
        </div>
      </li>
      <?php endforeach; ?>
    </ul>

    <p class="empty" id="kosong" <?= empty($daftar) ? '' : 'hidden' ?>>
      <?= empty($daftar) ? 'Belum ada siswa pada kelas ini.' : 'Siswa tidak ditemukan.' ?>
    </p>
  </main>

  <?php if ($bisaEdit): ?>
  <!-- Tombol tambah siswa -->
  <div class="fab-wrap">
    <a class="fab" href="/kelas/<?= urlencode((string) $kelas['id']) ?>/siswa/tambah" aria-label="Tambah siswa">
      <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
    </a>
  </div>

  <!-- Bottom sheet konfirmasi hapus -->
  <div class="sheet-backdrop" id="sheetBackdrop" hidden></div>
  <form class="sheet" id="sheet" method="post" action="/siswa"
        role="dialog" aria-modal="true" aria-labelledby="sheetJudul" hidden>
    <?= \App\Core\Csrf::field() ?>
    <input type="hidden" name="_method" value="DELETE">
    <input type="hidden" name="kelas_id" value="<?= e($kelas['id']) ?>">
    <div class="sheet__handle sheet__handle--maroon"></div>

    <h2 class="sheet__title" id="sheetJudul">Hapus Data Siswa?</h2>
    <p class="sheet__text">
      Data <b id="sheetNama"></b> beserta seluruh riwayat pelanggaran dan penebusannya akan dihapus secara permanen dan tidak dapat dikembalikan.
    </p>
    <p class="sheet__warn">Disarankan untuk melakukan ekspor data terlebih dahulu sebelum menghapus.</p>

    <div class="btn-row">
      <button type="button" class="btn btn--outline" id="btnBatal">Batal</button>
      <button type="submit" class="btn btn--maroon">Hapus</button>
    </div>
  </form>
  <?php endif; ?>

  <!-- Bottom sheet konfirmasi hapus -->
  <div class="sheet-backdrop" id="sheetBackdrop" hidden></div>
  <form class="sheet" id="sheet" method="post" action="/siswa"
        role="dialog" aria-modal="true" aria-labelledby="sheetJudul" hidden>
    <?= \App\Core\Csrf::field() ?>
    <input type="hidden" name="_method" value="DELETE">
    <input type="hidden" name="kelas_id" value="<?= e($kelas['id']) ?>">
    <div class="sheet__handle sheet__handle--maroon"></div>

    <h2 class="sheet__title" id="sheetJudul">Hapus Data Siswa?</h2>
    <p class="sheet__text">
      Data <b id="sheetNama"></b> beserta seluruh riwayat pelanggaran dan penebusannya akan dihapus secara permanen dan tidak dapat dikembalikan.
    </p>
    <p class="sheet__warn">Disarankan untuk melakukan ekspor data terlebih dahulu sebelum menghapus.</p>

    <div class="btn-row">
      <button type="button" class="btn btn--outline" id="btnBatal">Batal</button>
      <button type="submit" class="btn btn--maroon">Hapus</button>
    </div>
  </form>

  <?php $active = ($role === 'Kesiswaan') ? 'lainnya' : 'beranda';
  include __DIR__ . '/../partials/bottom_nav.php'; ?>
</div>

<?php include __DIR__ . '/../partials/search_script.php'; ?>
<?php if ($bisaEdit): ?>
<script>
(function () {
  var sheet = document.getElementById('sheet');
  var backdrop = document.getElementById('sheetBackdrop');

  function buka(btn) {
    // id siswa yang mau dihapus disisipkan ke action form, bukan ke hidden input,
    // karena rute DELETE-nya /siswa/{id} (id ada di URL, bukan di body)
    sheet.action = '/siswa/' + encodeURIComponent(btn.dataset.id);
    document.getElementById('sheetNama').textContent = btn.dataset.nama;
    sheet.hidden = false;
    backdrop.hidden = false;
  }
  function tutup() { sheet.hidden = true; backdrop.hidden = true; }

  document.querySelectorAll('[data-hapus]').forEach(function (btn) {
    btn.addEventListener('click', function () { buka(btn); });
  });
  document.getElementById('btnBatal').addEventListener('click', tutup);
  backdrop.addEventListener('click', tutup);
  document.addEventListener('keydown', function (ev) {
    if (ev.key === 'Escape') tutup();
  });
})();
</script>
<?php endif; ?>
<?php $toastClass = 'toast-wrap--above-fab'; // halaman ini ada bottom-nav + FAB
include __DIR__ . '/../partials/toast.php'; ?>
</body>
</html>