<?php
// app/Views/akun/index.php
$title = 'Kelola Akun';
include __DIR__ . '/../partials/head.php';
?>
  <div class="app page">

    <?php $judul = 'Kelola Akun'; include __DIR__ . '/../partials/header_utama.php'; ?>

    <main class="page__body">
      <input class="search" type="search" id="cari" placeholder="Cari nama akun..." autocomplete="off">

      <ul class="nav-list" id="daftar">
        <?php foreach ($daftarAkun as $a): ?>
          <li data-search="<?= e(mb_strtolower($a['nama'] . ' ' . label_role($a['role']))) ?>">
            <div class="nav-card nav-card--row">
              <a class="nav-card__link" href="/akun/<?= (int) $a['id'] ?>/edit">
                <span class="avatar" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($a['nama'], 0, 1))) ?></span>
                <div class="nav-card__body">
                  <p class="nav-card__title"><?= e($a['nama']) ?></p>
                  <p class="nav-card__sub"><?= e(label_role($a['role'])) ?></p>
                </div>
              </a>
              <button class="icon-btn js-hapus" type="button"
                      data-id="<?= (int) $a['id'] ?>" data-username="<?= e($a['username']) ?>"
                      aria-label="Hapus akun <?= e($a['nama']) ?>">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><path d="M10 11v6"/><path d="M14 11v6"/></svg>
              </button>
            </div>
          </li>
        <?php endforeach; ?>
      </ul>

      <p class="empty" id="kosong" <?= empty($daftarAkun) ? '' : 'hidden' ?>>
        <?= empty($daftarAkun) ? 'Belum ada akun' : 'Akun tidak ditemukan' ?>
      </p>
    </main>

    <?php
    $toastClass = 'toast-wrap--above-fab';
    include __DIR__ . '/../partials/toast.php';
    ?>

    <?php
    $active = '';
    $cta = ['/akun/tambah', 'Tambah akun'];
    include __DIR__ . '/../partials/bottom_nav.php'; ?>
  </div>

  <!-- Konfirmasi hapus akun -->
  <div class="sheet-backdrop" id="backdrop" hidden></div>
  <form class="sheet" id="sheet" method="post" action="/akun" role="dialog" aria-modal="true" aria-labelledby="judulSheet" hidden>
    <?= \App\Core\Csrf::field() ?>
    <input type="hidden" name="_method" value="DELETE">
    <div class="sheet__handle sheet__handle--maroon"></div>
    <h2 class="sheet__title" id="judulSheet">Hapus Akun?</h2>
    <p class="sheet__text">
      Akun <span id="namaAkun"></span> akan dihapus. Riwayat pelanggaran yang pernah dicatat akun ini tetap tersimpan.
    </p>
    <div class="btn-row">
      <button class="btn btn--outline" type="button" id="batal">Batal</button>
      <button class="btn btn--maroon" type="submit">Hapus</button>
    </div>
  </form>

  <?php include __DIR__ . '/../partials/search_script.php'; ?>
  <script src="/assets/js/akun-hapus.js"></script>
<script src="/assets/js/sheet-handle.js?v=2"></script>
</body>
</html>