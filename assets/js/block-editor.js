/* Block editor in studio/edit-link: choose a type, load its form (blocks/<type>/form.blade.php), lists of entries.
   Needs jQuery, because .load() also runs the scripts inside a loaded form. */
(function ($) {
  'use strict';

  var form = document.getElementById('my-form');
  if (!form) { return; }
  var fields = document.getElementById('link_params');
  var picker = document.getElementById('wv-block-picker');
  var typeInput = form.elements.typename;
  var heading = form.querySelector('.wv-current-block h2');
  var headingIcon = form.querySelector('.wv-current-block .wv-block-icon');
  var loadedType = '';

  /* Entries that can be added and removed: [data-wv-repeat] holds [data-wv-repeat-list], a <template>,
     an add button and optionally a counter. __INDEX__ in the template becomes the next free number. */
  var updateRepeat = function (repeat) {
    var rows = repeat.querySelectorAll('[data-wv-repeat-row]');
    var max = Number(repeat.dataset.max || 0);
    var counter = repeat.querySelector('[data-wv-repeat-count]');
    rows.forEach(function (row, index) {
      row.querySelector('[data-wv-repeat-label]').textContent = repeat.dataset.label + ' ' + (index + 1);
    });
    if (counter) { counter.textContent = '(' + rows.length + '/' + max + ')'; }
    repeat.querySelector('[data-wv-repeat-add]').disabled = max > 0 && rows.length >= max;
  };
  var addRow = function (repeat) {
    var index = Number(repeat.dataset.nextIndex || 0);
    var holder = document.createElement('div');
    holder.innerHTML = repeat.querySelector('template').innerHTML.replaceAll('__INDEX__', index);
    var row = holder.firstElementChild;
    repeat.dataset.nextIndex = index + 1;
    repeat.querySelector('[data-wv-repeat-list]').append(row);
    window.wvUrlFields(row);
    updateRepeat(repeat);
    return row;
  };
  var focusField = function (scope) {
    var field = scope.querySelector('input:not([type="hidden"]), textarea, select');
    if (!field) { return; }
    /* layouts/autofill-strict-off keeps fields read-only until they are focused, Chrome needs it off before */
    field.removeAttribute('readonly');
    field.focus();
  };

  fields.addEventListener('click', function (event) {
    var repeat = event.target.closest('[data-wv-repeat]');
    if (!repeat) { return; }
    if (event.target.closest('[data-wv-repeat-add]')) {
      var row = addRow(repeat);
      /* After the autofill guard has seen the new fields, otherwise it locks the focused one again */
      Promise.resolve().then(function () { focusField(row); });
      return;
    }
    if (event.target.closest('[data-wv-repeat-remove]')) {
      event.target.closest('[data-wv-repeat-row]').remove();
      if (!repeat.querySelector('[data-wv-repeat-row]')) { addRow(repeat); }
      updateRepeat(repeat);
      repeat.querySelector('[data-wv-repeat-add]').focus();
    }
  });

  /* Browsers skip read-only fields when they check for missing entries, so the guard is lifted first.
     Pressing Enter in a field also arrives here, as a click on the first submit button. */
  form.addEventListener('click', function (event) {
    if (!event.target.closest('[type="submit"]')) { return; }
    fields.querySelectorAll('[readonly]').forEach(function (field) { field.removeAttribute('readonly'); });
  });

  /* Mail and phone: the stored value starts with the scheme, the field shows it without */
  form.addEventListener('submit', function () {
    fields.querySelectorAll('[data-wv-prefix]').forEach(function (field) {
      if (!field.value.toLowerCase().startsWith(field.dataset.wvPrefix)) { field.value = field.dataset.wvPrefix + field.value; }
    });
  });

  var loadForm = function (type, whenReady) {
    loadedType = type;
    typeInput.value = type;
    var url = form.dataset.formUrl + '/' + encodeURIComponent(type) + '/' + encodeURIComponent(form.elements.linkid.value);
    $(fields)
      .html($('<div class="spinner-border text-primary" role="status">').append($('<span class="visually-hidden">').text(form.dataset.loadingText)))
      .load(url, function (response, status, request) {
        if (status === 'error') {
          loadedType = '';
          $(fields).html($('<div class="alert alert-danger" role="alert">').text(form.dataset.errorText + (request.status ? ' (' + request.status + ')' : '') + '.'));
          return;
        }
        window.wvUrlFields(fields);
        fields.querySelectorAll('[data-wv-repeat]').forEach(updateRepeat);
        document.dispatchEvent(new Event('contentLoaded'));
        if (whenReady) { whenReady(); }
      });
  };

  if (picker) {
    picker.addEventListener('click', function (event) {
      var choice = event.target.closest('[data-typeid]');
      if (!choice) { return; }
      heading.textContent = choice.querySelector('strong').textContent;
      headingIcon.innerHTML = choice.querySelector('.wv-block-icon').innerHTML;
      picker.hidden = true;
      form.hidden = false;
      window.scrollTo(0, 0);
      heading.focus({ preventScroll: true });
      if (choice.dataset.typeid !== loadedType) { loadForm(choice.dataset.typeid); }
    });
    document.getElementById('btnLinkType').addEventListener('click', function () {
      form.hidden = true;
      picker.hidden = false;
      window.scrollTo(0, 0);
      var current = picker.querySelector('[data-typeid="' + CSS.escape(typeInput.value) + '"]');
      if (current) { current.focus(); }
    });
  }

  if (typeInput.value.trim() !== '') { loadForm(typeInput.value.trim()); }
})(window.jQuery);
