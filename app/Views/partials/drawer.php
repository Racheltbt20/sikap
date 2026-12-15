<?php
// app/Views/partials/drawer.php
// Panel menu dari burger. Isi menu mengikuti peran.
$role      = \App\Core\Auth::role() ?? '';
$namaUser  = $_SESSION['user_nama'] ?? '';
$labelRole = label_role($role);

$menu = match ($role) {
    'kesiswaan' => [
        ['Kelola Data Kelas',            '/kelas',              'school'],
        ['Kelola Data Siswa',            '/siswa',              'users'],
        ['Kelola Akun & Peran Pengguna', '/akun',               'key'],
        ['Kelola Jenis Pelanggaran',     '/jenis-pelanggaran',  'warn'],
        ['Kelola Jenis Penebusan',       '/jenis-penebusan',    'ok'],
    ],
    'guru' => [
        ['Kelola Data Siswa', '/siswa', 'users'],
    ],
    default => [
        ['Lihat Data Siswa', '/siswa', 'users'],
    ],
};

$ikon = [
    'school' => '<path d="M3 21h18M5 21V9l7-5 7 5v12M10 21v-6h4v6"/>',
    'users'  => '<circle cx="9" cy="8" r="3.5"/><path d="M2 20a7 7 0 0 1 14 0M17 4a3.5 3.5 0 0 1 0 7M22 20a7 7 0 0 0-4-6"/>',
    'key'    => '<circle cx="8" cy="15" r="4"/><path d="M11 12l9-9M17 6l3 3"/>',
    'warn'   => '<path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3"/><path d="M12 9v4"/><path d="M12 17h.01"/>',
    'ok'     => '<circle cx="12" cy="12" r="9"/><path d="M8 12l3 3 5-6"/>',
];
$svg = 'width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"';
?>
<div class="drawer" id="drawer">
  <div class="drawer__backdrop"></div>
  <aside class="drawer__panel" aria-label="Menu">
    <div class="drawer__head">
      <div class="drawer__top">
        <img class="drawer__logo" src="/assets/img/logo.png" alt="Logo madrasah">
        <button type="button" class="drawer__close" id="drawerTutup" aria-label="Tutup menu">
          <svg <?= $svg ?>><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
        </button>
      </div>
      <p class="drawer__name"><?= e($namaUser) ?></p>
      <p class="drawer__role"><?= e($labelRole) ?></p>
    </div>

    <nav class="drawer__nav">
      <?php foreach ($menu as [$label, $href, $nama]): ?>
        <a class="drawer__item" href="<?= e($href) ?>">
          <svg <?= $svg ?>><?= $ikon[$nama] ?></svg>
          <span><?= e($label) ?></span>
        </a>
      <?php endforeach; ?>
    </nav>

    <form class="drawer__foot" action="/auth/logout" method="post">
      <?= \App\Core\Csrf::field() ?>
      <button type="submit" class="drawer__item drawer__item--out">
        <svg <?= $svg ?>><path d="M9 21H4V3h5M16 17l5-5-5-5M21 12H9"/></svg>
        <span>Keluar</span>
      </button>
    </form>
  </aside>
</div>
<script src="/assets/js/drawer.js?v=1"></script>