<?php
// app/Views/akun/tambah.php
$roles  = $roles ?? ['kesiswaan' => 'Kesiswaan', 'guru' => 'Guru', 'kepala_sekolah' => 'Kepala Sekolah'];
$old    = $old ?? [];
$errors = $errors ?? [];
$kepsekSudahAda = $kepsekSudahAda ?? false;

$err = fn($k) => isset($errors[$k]) ? ' has-error' : '';

$title = 'Tambah Akun';
include __DIR__ . '/../partials/head.php';
?>
<div class="app page">

    <header class="pagebar">
      <a href="/akun" class="pagebar__back" aria-label="Kembali">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
      </a>
      <h1 class="pagebar__title">Tambah Akun</h1>
    </header>

    <form class="form form--edit" id="form-akun" method="post" action="/akun">
      <?= \App\Core\Csrf::field() ?>
      <div class="form__body">

        <div class="field<?= $err('nama') ?>">
          <label class="field__label" for="nama">Nama</label>
          <div class="field__control">
            <input class="field__input" type="text" id="nama" name="nama"
                   placeholder="Masukkan nama lengkap"
                   value="<?= e($old['nama'] ?? '') ?>" required>
          </div>
          <p class="field__error"><?= e($errors['nama'] ?? '') ?></p>
        </div>

        <div class="field<?= $err('username') ?>">
          <label class="field__label" for="username">Username</label>
          <div class="field__control">
            <input class="field__input" type="text" id="username" name="username"
                   placeholder="Masukkan username" autocomplete="off"
                   autocapitalize="none" spellcheck="false"
                   value="<?= e($old['username'] ?? '') ?>" required>
          </div>
          <p class="field__error"><?= e($errors['username'] ?? '') ?></p>
        </div>

        <div class="field<?= $err('password') ?>">
          <label class="field__label" for="password">Password</label>
          <div class="field__control">
            <input class="field__input" type="password" id="password" name="password"
                   placeholder="Masukkan password" autocomplete="new-password" required>
          </div>
          <p class="field__error"><?= e($errors['password'] ?? '') ?></p>
        </div>

        <div class="field<?= $err('verifikasi') ?>" id="field-verifikasi">
          <label class="field__label" for="verifikasi">Verifikasi Password</label>
          <div class="field__control">
            <input class="field__input" type="password" id="verifikasi" name="verifikasi"
                   placeholder="Masukkan ulang password" autocomplete="new-password" required>
          </div>
          <p class="field__error" id="error-verifikasi"><?= e($errors['verifikasi'] ?? '') ?></p>
        </div>

        <div class="field<?= $err('role') ?>">
          <label class="field__label" for="role">Role</label>
          <div class="field__control">
            <select class="field__select" id="role" name="role" required>
              <option value="" disabled <?= empty($old['role']) ? 'selected' : '' ?>>-- Pilih role --</option>
              <?php foreach ($roles as $value => $label): ?>
                <?php $kunci = $value === 'kepala_sekolah' && $kepsekSudahAda; ?>
                <option value="<?= e($value) ?>"
                        <?= ($old['role'] ?? '') === $value ? 'selected' : '' ?>
                        <?= $kunci ? 'disabled' : '' ?>>
                  <?= e($label) ?><?= $kunci ? ' (sudah terisi)' : '' ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <p class="field__error"><?= e($errors['role'] ?? '') ?></p>
        </div>

      </div>

      <div class="form__actions form__actions--plain">
        <button type="submit" class="btn">Buat Akun</button>
      </div>
    </form>
</div>

<script>
// Cek password & verifikasi sama sebelum dikirim
document.getElementById('form-akun').addEventListener('submit', function (ev) {
  var pass = document.getElementById('password').value;
  var verif = document.getElementById('verifikasi');
  var field = document.getElementById('field-verifikasi');
  var error = document.getElementById('error-verifikasi');

  if (pass !== verif.value) {
    ev.preventDefault();
    field.classList.add('has-error');
    error.textContent = 'Verifikasi password tidak sama.';
    verif.focus();
  } else {
    field.classList.remove('has-error');
    error.textContent = '';
  }
});
</script>
</body>
</html>