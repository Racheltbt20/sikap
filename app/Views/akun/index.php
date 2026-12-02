<?php
// app/Views/akun/index.php
$title = 'Kelola Akun';
include __DIR__ . '/../partials/head.php';
?>
  <div class="app page">

    <header class="pagebar">
      <a class="pagebar__back" href="/lainnya" aria-label="Kembali">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
      </a>
      <h1 class="pagebar__title">Kelola Akun</h1>
    </header>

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
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
              </button>
            </div>
          </li>
        <?php endforeach; ?>
      </ul>

      <p class="empty" id="kosong" <?= empty($daftarAkun) ? '' : 'hidden' ?>>
        <?= empty($daftarAkun) ? 'Belum ada akun' : 'Akun tidak ditemukan' ?>
      </p>
    </main>

    <?php if ($pesan): ?>
    <div class="toast-wrap toast-wrap--above-fab">
      <p class="toast" id="toast" role="status"><?= e($pesan) ?></p>
    </div>
    <?php endif; ?>

    <!-- Tombol tambah akun -->
    <div class="fab-wrap">
      <a class="fab" href="/akun/tambah" aria-label="Tambah akun">
        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
      </a>
    </div>

    <?php $active = 'lainnya';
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
      Akun <span id="namaAkun"></span> akan dihapus dari sistem.
      Riwayat pelanggaran yang pernah dicatat oleh akun ini tidak akan ikut terhapus.
    </p>
    <div class="btn-row">
      <button class="btn btn--outline" type="button" id="batal">Batal</button>
      <button class="btn btn--maroon" type="submit">Hapus</button>
    </div>
  </form>

  <?php include __DIR__ . '/../partials/search_script.php'; ?>
  <script>
    const sheet = document.getElementById('sheet');
    const backdrop = document.getElementById('backdrop');
    let pemicu = null;

    function buka(tombol) {
      pemicu = tombol;
      document.getElementById('namaAkun').textContent = tombol.dataset.username;
      sheet.action = '/akun/' + tombol.dataset.id;
      backdrop.hidden = false;
      sheet.hidden = false;
      document.getElementById('batal').focus();
    }

    function tutup() {
      sheet.hidden = true;
      backdrop.hidden = true;
      if (pemicu) pemicu.focus();
    }

    document.querySelectorAll('.js-hapus').forEach(t => t.addEventListener('click', () => buka(t)));
    document.getElementById('batal').addEventListener('click', tutup);
    backdrop.addEventListener('click', tutup);
    document.addEventListener('keydown', (ev) => { if (ev.key === 'Escape' && !sheet.hidden) tutup(); });
  </script>
  
  <?php if ($pesan): ?>
  <script>
    setTimeout(function () {
      var t = document.getElementById('toast');
      if (t) t.parentNode.remove();
    }, 3000);
  </script>
<?php endif; ?>
</body>
</html>