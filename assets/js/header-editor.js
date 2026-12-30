/* studio/header: hero and header exclude each other, the business layouts only know the hero,
   fading needs one of the two. */
(function () {
  'use strict';

  var form = document.getElementById('header-form');
  if (!form) { return; }
  var hero = document.getElementById('enable-header-hero');
  var header = document.getElementById('enable-header');
  var fade = document.getElementById('enable-header-gradient');
  var hint = document.getElementById('business-hero-only-hint');
  var layouts = document.querySelectorAll('input[type="radio"][name="profile_header_layout"]');
  var locked = form.dataset.locked === '1';

  var syncFade = function () {
    if (locked) { return; }
    fade.disabled = !hero.checked && !header.checked;
    if (fade.disabled) { fade.checked = false; }
  };
  var syncLayout = function () {
    var chosen = document.querySelector('input[type="radio"][name="profile_header_layout"]:checked');
    var heroOnly = chosen ? chosen.value !== 'standard' : form.dataset.heroOnly === '1';
    header.disabled = locked || heroOnly;
    if (header.disabled) { header.checked = false; }
    hint.hidden = !heroOnly;
  };

  hero.addEventListener('change', function () {
    if (hero.checked) { header.checked = false; }
    syncFade();
  });
  header.addEventListener('change', function () {
    if (header.checked) { hero.checked = false; }
    syncFade();
  });
  layouts.forEach(function (layout) { layout.addEventListener('change', syncLayout); });
  syncLayout();
  syncFade();
})();
