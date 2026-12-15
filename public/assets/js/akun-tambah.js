// Cek password & verifikasi sama sebelum dikirim (dipakai oleh akun/tambah.php)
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