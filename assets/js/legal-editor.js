/* studio/legal: a contact value of the privacy notice follows the imprint or is an own one */
(function () {
  'use strict';

  var form = document.getElementById('privacy-form');
  if (!form) { return; }

  form.querySelectorAll('[data-wv-sync]').forEach(function (toggle) {
    var field = document.getElementById(toggle.dataset.wvSync);
    var source = document.getElementById(field.id + '-limit');
    var show = function () {
      if (toggle.checked) { field.value = toggle.dataset.sourceValue; }
      field.readOnly = toggle.checked;
      field.required = !toggle.checked && field.dataset.requiredWhenOwn !== undefined;
      source.textContent = toggle.checked ? form.dataset.sourceImprint : form.dataset.sourceCustom;
    };
    toggle.addEventListener('change', show);
    show();
  });
})();
