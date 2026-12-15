<?php
// views/partials/head.php
// Dipakai di semua halaman setelah login.
// Sebelum di-include, isi $title dengan judul halaman, misalnya: $title = 'Pelanggaran';
// File ini membuka <html>, <head>, dan <body>. Halaman yang memakainya
// harus menutup dengan </body></html> di akhir.
$title = $title ?? 'SIKAP';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#FBF6F4">
  <title><?= htmlspecialchars((string) $title, ENT_QUOTES, 'UTF-8') ?> - SIKAP</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= asset('/assets/css/style.css') ?>">
  <link rel="stylesheet" href="<?= asset('/assets/css/theme.css') ?>">
  <link rel="manifest" href="/manifest.json">
  <link rel="apple-touch-icon" href="/assets/img/icons/icon-maskable-512.png">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-status-bar-style" content="default">
  <meta name="apple-mobile-web-app-title" content="SIKAP">
  <script src="<?= asset('/assets/js/sw-register.js') ?>" defer></script>
  <script src="<?= asset('/assets/js/pagebar-back.js') ?>" defer></script>
  <script src="<?= asset('/assets/js/form-simpan.js') ?>" defer></script>
  <script src="<?= asset('/assets/js/sheet-handle.js') ?>" defer></script>
</head>
<body>
<?php include __DIR__ . '/intro.php'; ?>