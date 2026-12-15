document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('form[data-ajax-submit]').forEach(function (form) {
    form.addEventListener('submit', function (ev) {
      if (ev.defaultPrevented) return;
      ev.preventDefault();

      fetch(form.action, {
        method: 'POST',
        body: new FormData(form),
        credentials: 'same-origin'
      })
      .then(function (res) {
        return res.text().then(function (html) {
          document.open();
          document.write(html);
          document.close();
          history.replaceState(null, '', res.url);
        });
      })
      .catch(function () { form.submit(); });
    });
  });
});