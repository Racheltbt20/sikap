// Notifikasi: hilang sendiri setelah 4 detik, atau saat tombol X ditekan
(function () {
  var n = document.getElementById('notif');
  if (!n) return;

  var timer;
  function tutup() {
    clearTimeout(timer);
    n.classList.add('is-leaving');
    setTimeout(function () { n.remove(); }, 250);
  }

  document.getElementById('notifClose').addEventListener('click', tutup);
  timer = setTimeout(tutup, 4000);
})();