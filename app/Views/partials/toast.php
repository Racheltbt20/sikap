<?php
// app/Views/partials/toast.php
// Toast notifikasi, dipakai di halaman yang nampilin flash message.
// Sebelum di-include, isi $pesan dengan isi pesan (atau null/kosong kalau tidak ada).
// $toastClass opsional, menyesuaikan posisi toast sesuai elemen di halaman (lihat style.css):
//   ''                        -> halaman dengan bottom-nav, TANPA FAB
//   'toast-wrap--above-fab'   -> halaman dengan FAB (dengan atau tanpa bottom-nav)
//   'toast-wrap--no-nav'      -> halaman TANPA bottom-nav dan TANPA FAB
$pesan      = $pesan ?? null;
$toastClass = $toastClass ?? '';
?>
<?php if (!empty($pesan)): ?>
<div class="toast-wrap <?= e($toastClass) ?>" id="toastWrap">
  <p class="toast" id="toast" role="status"><?= e($pesan) ?></p>
</div>
<script>
  setTimeout(function () {
    var w = document.getElementById('toastWrap');
    if (w) w.remove();
  }, 3000);
</script>
<?php endif; ?>