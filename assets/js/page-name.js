/* Registration and studio/page: asks while typing whether the name of the page can be used.
   The field carries the address to ask (data-check-url) and the stored name (data-stored), the answer names the reason. */
(function () {
  'use strict';

  var field = document.getElementById('littlelink_name');
  if (!field) { return; }
  var note = document.getElementById('littlelink_name-error');
  var submit = field.form.querySelector('button[type="submit"]');
  var token = field.form.querySelector('input[name="_token"]').value;
  var timer = null;
  var asked = 0;

  /* Without an answer the form stays usable, the server checks the name again when it is sent */
  var show = function (state, message) {
    field.classList.toggle('is-valid', state === 'free');
    field.classList.toggle('is-invalid', state === 'refused');
    field.setAttribute('aria-invalid', String(state === 'refused'));
    note.className = state === 'unknown' ? 'form-text w-100' : 'invalid-feedback';
    note.textContent = message || '';
    submit.disabled = state === 'refused' || state === 'empty';
  };

  var check = function () {
    var number = asked += 1;
    fetch(field.dataset.checkUrl, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token, Accept: 'application/json' },
      body: JSON.stringify({ littlelink_name: field.value })
    }).then(function (response) {
      if (!response.ok) { throw new Error(response.statusText); }
      return response.json();
    }).then(function (answer) {
      if (number === asked) { show(answer.valid ? 'free' : 'refused', answer.message); }
    }).catch(function () {
      if (number === asked) { show('unknown', note.dataset.unchecked); }
    });
  };

  field.addEventListener('input', function () {
    var name = field.value.trim();
    clearTimeout(timer);
    asked += 1;
    if (name === '') { show('empty'); return; }
    show('');
    if (name !== field.dataset.stored) { timer = setTimeout(check, 400); }
  });

  /* A name that is already filled in, from the landing page or after an error, is checked right away */
  if (field.value.trim() !== '' && field.value.trim() !== field.dataset.stored) { check(); }
})();
