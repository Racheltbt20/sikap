// Panel menu dari tombol burger (partials/drawer.php)
(function () {
  var drawer = document.getElementById('drawer');
  var buka = document.getElementById('drawerBuka');
  var tutupBtn = document.getElementById('drawerTutup');
  if (!drawer || !buka || !tutupBtn) return;

  function bukaPanel() {
    drawer.classList.add('is-open');
    buka.setAttribute('aria-expanded', 'true');
    tutupBtn.focus();
  }
  function tutupPanel() {
    drawer.classList.remove('is-open');
    buka.setAttribute('aria-expanded', 'false');
    buka.focus();
  }

  buka.addEventListener('click', bukaPanel);
  tutupBtn.addEventListener('click', tutupPanel);
  drawer.querySelector('.drawer__backdrop').addEventListener('click', tutupPanel);
  document.addEventListener('keydown', function (ev) {
    if (ev.key === 'Escape' && drawer.classList.contains('is-open')) tutupPanel();
  });
})();