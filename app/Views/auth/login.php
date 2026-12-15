<?php
// app/Views/auth/login.php

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
$old = $_SESSION['old'] ?? [];
unset($_SESSION['old']);

$error    = ($flash !== null && $flash['type'] === 'error') ? $flash['message'] : '';
$pesan    = ($flash !== null && $flash['type'] === 'success') ? $flash['message'] : '';
$old_user = $old['username'] ?? '';
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta name="theme-color" content="#8A2626">
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Masuk - SIKAP</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/assets/css/style.css?v=<?= filemtime(__DIR__ . '/../../../public/assets/css/style.css') ?>">
  <link rel="stylesheet" href="/assets/css/theme.css?v=<?= filemtime(__DIR__ . '/../../../public/assets/css/theme.css') ?>">
</head>
<body>
<body>
  <?php include __DIR__ . '/../partials/intro.php'; ?>
  <main class="app login">

    <div class="login__hero">
      <img class="login__logo" src="/assets/img/logo.png" alt="Logo madrasah">
      <h1 class="login__brand">SIKAP</h1>
      <p class="login__tagline">Sistem Informasi Kedisiplinan<br>dan Poin Siswa</p>
    </div>

    <form class="login__card" action="/auth/login" method="post">
      <?= \App\Core\Csrf::field() ?>

      <h2 class="login__heading">Masuk</h2>

      <div class="field">
        <label class="field__label" for="username">Username</label>
        <div class="field__control">
          <svg class="field__icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
               stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>
          </svg>
          <input class="field__input" type="text" id="username" name="username"
                 placeholder="Username" autocomplete="username"
                 autocapitalize="none" spellcheck="false"
                 value="<?= e($old_user) ?>" required>
        </div>
      </div>

      <div class="field">
        <label class="field__label" for="password">Password</label>
        <div class="field__control field__control--password">
          <svg class="field__icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
               stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/>
          </svg>
          <input class="field__input" type="password" id="password" name="password"
                 placeholder="Password" autocomplete="current-password" required>
          <button class="field__toggle" type="button" id="togglePassword"
                  aria-label="Tampilkan password" aria-pressed="false">
            <svg class="icon-eye" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/>
              <circle cx="12" cy="12" r="3"/>
            </svg>
            <svg class="icon-eye-off" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M10.733 5.076a10.744 10.744 0 0 1 11.205 6.575 1 1 0 0 1 0 .696 10.747 10.747 0 0 1-1.444 2.49"/>
              <path d="M14.084 14.158a3 3 0 0 1-4.242-4.242"/>
              <path d="M17.479 17.499a10.75 10.75 0 0 1-15.417-5.151 1 1 0 0 1 0-.696 10.75 10.75 0 0 1 4.446-5.143"/>
              <path d="m2 2 20 20"/>
            </svg>
          </button>
        </div>
      </div>

      <button class="btn" type="submit">Masuk</button>
    </form>

    <?php
    $pesan = $error !== '' ? $error : $pesan;
    $tipe  = $error !== '' ? 'error' : 'success';
    include __DIR__ . '/../partials/toast.php';
    ?>
  </main>

  <script src="/assets/js/login.js"></script>
</body>
</html>