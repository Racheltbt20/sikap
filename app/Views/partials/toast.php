<?php
// app/Views/partials/toast.php
// Notifikasi di atas layar. Sebelum di-include, isi $pesan (atau biarkan kosong).
// Jenis (sukses/error) diambil otomatis dari Response::withMessage().
$pesan = $pesan ?? null;
$tipe  = $tipe ?? ($_SESSION['flash_tipe'] ?? 'success');
unset($_SESSION['flash_tipe']);
$ok = $tipe !== 'error';
?>
<?php if (!empty($pesan)): ?>
<div class="notif <?= $ok ? 'notif--ok' : 'notif--error' ?>" id="notif" role="<?= $ok ? 'status' : 'alert' ?>">
  <span class="notif__icon" aria-hidden="true">
    <?php if ($ok): ?>
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>
    <?php else: ?>
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 6v7"/><path d="M12 18h.01"/></svg>
    <?php endif; ?>
  </span>
  <p class="notif__text"><?= e($pesan) ?></p>
  <button type="button" class="notif__close" id="notifClose" aria-label="Tutup notifikasi">
    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
  </button>
</div>
<script src="/assets/js/toast.js?v=2"></script>
<?php endif; ?>