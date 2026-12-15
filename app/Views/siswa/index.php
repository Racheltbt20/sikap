
<?php
// app/Views/siswa/index.php
// Dipanggil dari SiswaController::indexByKelas()
// GET /kelas/{idKelas}/siswa
//
// Variabel dari controller:
// $kelas  = ['id', 'nama', 'wali']
// $daftar = [['id', 'nama', 'absen'], ...]
// $pesan  = flash message (opsional)

$title = 'Siswa';

$kelas  = $kelas ?? ['id' => 0, 'nama' => ''];
$daftar = $daftar ?? [];

$role = label_role(\App\Core\Auth::role() ?? '');
$bisaEdit = in_array($role, ['Kesiswaan', 'Guru'], true);

include __DIR__ . '/../partials/head.php';
?>

<div class="app page">

  <!-- Header -->
  <header class="pagebar">
    <a class="pagebar__back" href="/siswa" aria-label="Kembali" onclick="return pagebarBack(event, '/siswa')">
      <svg width="22" height="22" viewBox="0 0 24 24"
           fill="none" stroke="currentColor"
           stroke-width="2.5" stroke-linecap="round"
           stroke-linejoin="round" aria-hidden="true">
        <path d="m15 18-6-6 6-6"/>
      </svg>
    </a>

    <h1 class="pagebar__title">
      <?= e($kelas['nama']) ?>
    </h1>
  </header>

  <!-- Konten utama -->
  <main class="page__body">

  <div class="kelas-meta">
    <div class="kelas-meta__heading">
      <h2>Daftar siswa</h2>
      <span><?= count($daftar) ?> siswa</span>
    </div>

    <p>
      Wali kelas:
      <strong><?= e($kelas['wali'] ?? 'Belum ada wali') ?></strong>
    </p>
  </div>

    <!-- Pencarian siswa -->
    <input
      class="search"
      type="search"
      id="cari"
      placeholder="Cari nama siswa..."
      autocomplete="off"
    >

    <!-- Daftar siswa -->
<ul class="nav-list" id="daftar">
  <?php foreach ($daftar as $s): ?>
    <li data-search="<?= e(mb_strtolower($s['nama'] . ' ' . sprintf('%02d', (int) $s['absen']))) ?>">

      <div class="nav-card nav-card--row">

        <a class="nav-card__link" href="/siswa/<?= (int) $s['id'] ?>">
          <div class="nav-card__body">
            <p class="nav-card__title">
              <?= e($s['nama']) ?>
            </p>

            <p class="nav-card__sub">
              Nomor absen: <?= sprintf('%02d', (int) $s['absen']) ?>
            </p>
          </div>

        </a>

        <?php if ($bisaEdit): ?>
          <button
            type="button"
            class="icon-btn"
            aria-label="Hapus <?= e($s['nama']) ?>"
            data-hapus
            data-id="<?= e($s['id']) ?>"
            data-nama="<?= e($s['nama']) ?>">

            <svg width="22" height="22"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="2"
                 stroke-linecap="round"
                 stroke-linejoin="round"
                 aria-hidden="true">
              <path d="M3 6h18"/>
              <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/>
              <path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
              <path d="M10 11v6"/>
              <path d="M14 11v6"/>
            </svg>

          </button>
        <?php endif; ?>

      </div>
    </li>
  <?php endforeach; ?>
</ul>

    <!-- Kondisi daftar kosong -->
    <p class="empty" id="kosong" <?= empty($daftar) ? '' : 'hidden' ?>>
      <?= empty($daftar)
        ? 'Belum ada siswa pada kelas ini.'
        : 'Siswa tidak ditemukan.' ?>
    </p>

  </main>

  <!-- Konfirmasi hapus siswa -->
  <?php if ($bisaEdit): ?>

    <div
      class="sheet-backdrop"
      id="sheetBackdrop"
      hidden
    ></div>

    <form
      class="sheet"
      id="sheet"
      method="post"
      action="/siswa"
      role="dialog"
      aria-modal="true"
      aria-labelledby="sheetJudul"
      hidden
    >

      <?= \App\Core\Csrf::field() ?>

      <input
        type="hidden"
        name="_method"
        value="DELETE"
      >

      <input
        type="hidden"
        name="kelas_id"
        value="<?= e($kelas['id']) ?>"
      >

      <div class="sheet__handle sheet__handle--maroon"></div>

      <h2 class="sheet__title" id="sheetJudul">
        Hapus Data Siswa?
      </h2>

      <p class="sheet__text">
        Data <b id="sheetNama"></b> beserta seluruh riwayat
        pelanggaran dan penebusannya akan dihapus permanen.
      </p>

      <p class="sheet__warn">
        Sebaiknya ekspor datanya dulu.
      </p>

      <div class="btn-row">

        <button
          type="button"
          class="btn btn--outline"
          id="btnBatal"
        >
          Batal
        </button>

        <button
          type="submit"
          class="btn btn--maroon"
        >
          Hapus
        </button>

      </div>

    </form>

  <?php endif; ?>

  <!-- Bottom navigation -->
  <?php
  $active = '';

  if ($bisaEdit) {
      $cta = [
          '/kelas/' . urlencode((string) $kelas['id']) . '/siswa/tambah',
          'Tambah siswa'
      ];
  }

  include __DIR__ . '/../partials/bottom_nav.php';
  ?>

</div>

<!-- Script pencarian -->
<?php include __DIR__ . '/../partials/search_script.php'; ?>

<!-- Script hapus siswa -->
<?php if ($bisaEdit): ?>
  <script src="/assets/js/siswa-hapus.js"></script>
<?php endif; ?>

<!-- Toast notification -->
<?php
$toastClass = 'toast-wrap--above-fab';
include __DIR__ . '/../partials/toast.php';
?>

<!-- Bottom sheet handler -->
<script src="/assets/js/sheet-handle.js?v=2"></script>

</body>
</html>
