/* Address fields that show "https://" in front (components/https-field.blade.php).
   The visible field holds the address without scheme, the hidden one next to it the full address. */
(function () {
  'use strict';

  var sync = function (field) {
    var path = field.value.trim().replace(/^https?:\/\//i, '').replace(/^\/+/, '');
    var full = field.parentElement.querySelector('.js-https-url-full');
    if (field.value !== path) { field.value = path; }
    if (full) { full.value = path ? 'https://' + path : ''; }
  };

  var isPath = function (target) {
    return target instanceof HTMLInputElement && target.classList.contains('js-https-url-path');
  };

  /* While typing only the hidden field follows, so the cursor stays where it is */
  document.addEventListener('input', function (event) {
    if (!isPath(event.target)) { return; }
    if (/^\s*https?:\/\//i.test(event.target.value)) { sync(event.target); return; }
    var full = event.target.parentElement.querySelector('.js-https-url-full');
    var path = event.target.value.trim().replace(/^\/+/, '');
    if (full) { full.value = path ? 'https://' + path : ''; }
  });
  document.addEventListener('focusout', function (event) {
    if (isPath(event.target)) { sync(event.target); }
  });
  document.addEventListener('submit', function (event) {
    event.target.querySelectorAll('.js-https-url-path').forEach(sync);
  }, true);

  /* Chrome ignores autocomplete="off" on addresses, "new-password" keeps its suggestions away.
     Runs after layouts/autofill-strict-off has set its own value. */
  window.wvUrlFields = function (root) {
    root.querySelectorAll('.js-https-url-path, input[inputmode="url"]').forEach(function (field) {
      field.setAttribute('autocomplete', 'new-password');
      if (isPath(field)) { sync(field); }
    });
  };
  window.wvUrlFields(document);
})();
