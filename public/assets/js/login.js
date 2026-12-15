// Halaman login: tombol lihat password dan toast (dipakai oleh auth/login.php)
(function () {
  const input  = document.getElementById('password');
  const toggle = document.getElementById('togglePassword');
  toggle.addEventListener('click', () => {
    const show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    toggle.setAttribute('aria-pressed', show);
    toggle.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
  });

  const toast = document.getElementById('toast');
  if (toast) {
    setTimeout(() => toast.remove(), 3000);
  }
})();