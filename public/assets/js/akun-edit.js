// Halaman edit akun (dipakai oleh akun/edit.php)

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