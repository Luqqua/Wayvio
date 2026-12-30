/* Colour picker and hex field side by side (components/color-field.blade.php).
   wvColorFields.sync() after setting values by script, wvColorFields.hex(value) reads #abc, abc123 and rgb(). */
(function () {
  'use strict';

  var hex = function (value) {
    var text = String(value === null || value === undefined ? '' : value).trim();
    var short = text.match(/^#?([0-9a-f])([0-9a-f])([0-9a-f])$/i);
    if (short) { return ('#' + short[1] + short[1] + short[2] + short[2] + short[3] + short[3]).toUpperCase(); }
    if (/^#?[0-9a-f]{6}$/i.test(text)) { return '#' + text.replace('#', '').toUpperCase(); }
    var rgb = text.match(/^rgba?\(\s*(\d{1,3})\s*,\s*(\d{1,3})\s*,\s*(\d{1,3})(?:\s*,\s*[\d.]+\s*)?\)$/i);
    if (!rgb || rgb.slice(1).some(function (part) { return Number(part) > 255; })) { return null; }
    return '#' + rgb.slice(1).map(function (part) { return Number(part).toString(16).padStart(2, '0'); }).join('').toUpperCase();
  };
  var fields = function () { return document.querySelectorAll('.wv-color'); };
  var picker = function (field) { return field.querySelector('input[type="color"]'); };
  var text = function (field) { return field.querySelector('.wv-hex'); };

  var show = function (field) {
    text(field).value = picker(field).value.toUpperCase();
    text(field).disabled = picker(field).disabled;
    text(field).classList.remove('is-invalid');
    text(field).removeAttribute('aria-invalid');
  };
  var take = function (field) {
    var value = /^#?([0-9a-f]{3}|[0-9a-f]{6})$/i.test(text(field).value.trim()) ? hex(text(field).value) : null;
    if (!value) {
      text(field).classList.add('is-invalid');
      text(field).setAttribute('aria-invalid', 'true');
      return;
    }
    if (picker(field).value.toUpperCase() !== value) {
      picker(field).value = value;
      picker(field).dispatchEvent(new Event('input', { bubbles: true }));
    }
    show(field);
  };

  fields().forEach(function (field) {
    picker(field).addEventListener('input', function () { show(field); });
    picker(field).addEventListener('change', function () { show(field); });
    text(field).addEventListener('change', function () { take(field); });
    text(field).addEventListener('keydown', function (event) {
      if (event.key !== 'Enter') { return; }
      event.preventDefault();
      take(field);
    });
    show(field);
  });

  window.wvColorFields = { sync: function () { fields().forEach(show); }, hex: hex };
})();
