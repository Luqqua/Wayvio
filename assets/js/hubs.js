/* Hub administration: opens the form for a new hub, counts characters and shows the future address.
   Markup: resources/views/agency/hubs.blade.php */
(function () {
  'use strict';

  var toggle = document.querySelector('[data-wv-hub-create]');
  var form = document.getElementById('hub-create');
  if (!toggle || !form) { return; }

  toggle.addEventListener('click', function () {
    form.hidden = !form.hidden;
    toggle.setAttribute('aria-expanded', String(!form.hidden));
    if (!form.hidden) { form.querySelector('input:not([type="hidden"])').focus(); }
  });

  form.querySelectorAll('[data-wv-count]').forEach(function (input) {
    var counter = document.getElementById(input.dataset.wvCount);
    input.addEventListener('input', function () { counter.textContent = input.value.length + ' / ' + input.maxLength; });
  });

  var preview = form.querySelector('[data-wv-slug-preview]');
  form.querySelector('[data-wv-slug]').addEventListener('input', function (event) {
    preview.textContent = event.target.value || 'deine-endung';
  });
})();
