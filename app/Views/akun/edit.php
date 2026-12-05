<?php
// app/Views/akun/edit.php
$akun           = $akun ?? ['id' => 0, 'nama' => '', 'username' => '', 'role' => ''];
$kepsekSudahAda = $kepsekSudahAda ?? false;
$title = 'Edit Akun';
include __DIR__ . '/../partials/head.php';

$roles = ['kesiswaan' => 'Kesiswaan', 'guru' => 'Guru', 'kepala_sekolah' => 'Kepala Sekolah'];
?>
<div class="app">
  <div class="page">

    <header class="pagebar">
      <a href="/akun" class="pagebar__back" aria-label="Kembali">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
      </a>
      <h1 class="pagebar__title">Edit Akun</h1>
    </header>

    <form class="page__body page__body--no-nav" method="post" action="/akun/<?= (int) $akun['id'] ?>">
      <?= \App\Core\Csrf::field() ?>
      <input type="hidden" name="_method" value="PUT">

      <div class="field">
        <label class="field__label" for="nama">Nama</label>
        <div class="field__control">
          <input class="field__input" type="text" id="nama" name="nama"
                 value="<?= e($akun['nama'] ?? '') ?>" required>
        </div>
      </div>

      <div class="field">
        <label class="field__label" for="username">Username</label>
        <div class="field__control">
          <input class="field__input" type="text" id="username" name="username"
                 value="<?= e($akun['username'] ?? '') ?>" autocomplete="username" required>
        </div>
      </div>

      <div class="field">
        <label class="field__label" for="password">Password</label>
        <div class="field__control field__control--password">
          <input class="field__input" type="password" id="password" name="password"
                 placeholder="Masukkan password baru" autocomplete="new-password">
          <button type="button" class="field__toggle" aria-label="Tampilkan password" aria-pressed="false">
            <svg class="icon-eye" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/><circle cx="12" cy="12" r="3"/></svg>
            <svg class="icon-eye-off" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10.733 5.076a10.744 10.744 0 0 1 11.205 6.575 1 1 0 0 1 0 .696 10.747 10.747 0 0 1-1.444 2.49"/><path d="M14.084 14.158a3 3 0 0 1-4.242-4.242"/><path d="M17.479 17.499a10.75 10.75 0 0 1-15.417-5.151 1 1 0 0 1 0-.696 10.75 10.75 0 0 1 4.446-5.143"/><path d="m2 2 20 20"/></svg>
          </button>
        </div>
        <p class="field__hint">Kosongkan jika tidak ingin mengubah password.</p>
      </div>

      <div class="field" id="field-verifikasi">
        <label class="field__label" for="verifikasi">Verifikasi Password</label>
        <div class="field__control field__control--password">
          <input class="field__input" type="password" id="verifikasi" name="verifikasi"
                 placeholder="Masukkan ulang password baru" autocomplete="new-password">
          <button type="button" class="field__toggle" aria-label="Tampilkan password" aria-pressed="false">
            <svg class="icon-eye" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/><circle cx="12" cy="12" r="3"/></svg>
            <svg class="icon-eye-off" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10.733 5.076a10.744 10.744 0 0 1 11.205 6.575 1 1 0 0 1 0 .696 10.747 10.747 0 0 1-1.444 2.49"/><path d="M14.084 14.158a3 3 0 0 1-4.242-4.242"/><path d="M17.479 17.499a10.75 10.75 0 0 1-15.417-5.151 1 1 0 0 1 0-.696 10.75 10.75 0 0 1 4.446-5.143"/><path d="m2 2 20 20"/></svg>
          </button>
        </div>
        <p class="field__error" id="error-verifikasi"></p>
      </div>

      <div class="field">
        <label class="field__label" for="role">Role</label>
        <div class="field__control">
          <select class="field__select" id="role" name="role" required>
            <?php foreach ($roles as $value => $label): ?>
              <?php $kunci = $value === 'kepala_sekolah' && $kepsekSudahAda; ?>
              <option value="<?= e($value) ?>"
                      <?= ($akun['role'] ?? '') === $value ? 'selected' : '' ?>
                      <?= $kunci ? 'disabled' : '' ?>>
                <?= e($label) ?><?= $kunci ? ' (sudah terisi)' : '' ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <button type="submit" class="btn">Simpan</button>
    </form>
  </div>
</div>

<script>
// Tombol mata: tampil/sembunyikan password
document.querySelectorAll('.field__toggle').forEach(function (btn) {
  btn.addEventListener('click', function () {
    var input = btn.closest('.field__control').querySelector('.field__input');
    var show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    btn.setAttribute('aria-pressed', show ? 'true' : 'false');
    btn.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
  });
});

// Cek password & verifikasi sama sebelum dikirim
document.querySelector('form').addEventListener('submit', function (ev) {
  var pass = document.getElementById('password').value;
  var verif = document.getElementById('verifikasi').value;
  var field = document.getElementById('field-verifikasi');
  var error = document.getElementById('error-verifikasi');

  if (pass !== verif) {
    ev.preventDefault();
    field.classList.add('has-error');
    error.textContent = 'Verifikasi password tidak sama.';
    document.getElementById('verifikasi').focus();
  } else {
    field.classList.remove('has-error');
    error.textContent = '';
  }
});
</script>
</body>
</html>