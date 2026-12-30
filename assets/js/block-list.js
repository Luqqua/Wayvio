/* Block list in studio/links: sort by dragging or with the up and down buttons, small menu per row. */
(function () {
  'use strict';

  var list = document.getElementById('links-table-body');
  if (!list) { return; }
  var status = document.getElementById('wv-stack-status');
  var token = document.querySelector('meta[name="csrf-token"]').content;

  /* Only the last order counts: while one request runs, further moves wait for the next one */
  var saving = false;
  var changed = false;
  var save = function () {
    if (saving) { changed = true; return; }
    saving = true;
    changed = false;
    var body = new URLSearchParams({ currentPage: list.dataset.page || 1, perPage: list.dataset.perPage || 0 });
    list.querySelectorAll(':scope > [data-id]').forEach(function (row) { body.append('linkOrders[]', row.dataset.id); });
    fetch(list.dataset.sortUrl, {
      method: 'POST',
      headers: { 'X-CSRF-TOKEN': token, 'X-Requested-With': 'XMLHttpRequest', Accept: 'application/json' },
      body: body
    })
      .then(function (response) { return response.ok ? response.json() : Promise.reject(new Error(response.status)); })
      .then(function (result) {
        if (!result.linkOrders) { throw new Error('no order'); }
        if (!changed && window.wvPreview) { window.wvPreview.reload(); }
      })
      .catch(function () { window.wvToast(list.dataset.errorText, true); })
      .finally(function () {
        saving = false;
        if (changed) { save(); }
      });
  };

  var updateEnds = function () {
    var rows = list.querySelectorAll(':scope > .wv-block');
    rows.forEach(function (row, index) {
      row.querySelector('[data-wv-move="up"]').disabled = index === 0;
      row.querySelector('[data-wv-move="down"]').disabled = index === rows.length - 1;
    });
  };
  updateEnds();

  if (window.Sortable) {
    window.Sortable.create(list, {
      handle: '.wv-block-handle',
      draggable: '.wv-block',
      animation: 150,
      swapThreshold: 0.6,
      forceFallback: true,
      fallbackOnBody: true,
      fallbackClass: 'is-dragging',
      ghostClass: 'is-ghost',
      onStart: function () { closeMenu(); },
      onEnd: function (event) {
        if (event.oldIndex === event.newIndex) { return; }
        updateEnds();
        save();
      }
    });
  }

  list.addEventListener('click', function (event) {
    var button = event.target.closest('[data-wv-move]');
    if (!button) { return; }
    var row = button.closest('.wv-block');
    var up = button.dataset.wvMove === 'up';
    var other = up ? row.previousElementSibling : row.nextElementSibling;
    if (!other) { return; }
    list.insertBefore(up ? row : other, up ? other : row);
    updateEnds();
    /* The button is off once the row has reached the end, so the focus moves to its counterpart */
    (button.disabled ? row.querySelector('[data-wv-move="' + (up ? 'down' : 'up') + '"]') : button).focus();
    row.scrollIntoView({ block: 'nearest' });
    var rows = Array.from(list.children);
    status.textContent = row.querySelector('.wv-block-title').textContent + ', '
      + list.dataset.positionText.replace(':position', rows.indexOf(row) + 1).replace(':total', rows.length);
    save();
  });

  /* Narrow screens: the actions sit behind one button */
  var openButton = null;
  var closeMenu = function (returnFocus) {
    if (!openButton) { return; }
    openButton.setAttribute('aria-expanded', 'false');
    openButton.closest('.wv-block').classList.remove('has-open-menu');
    if (returnFocus) { openButton.focus(); }
    openButton = null;
  };
  document.addEventListener('click', function (event) {
    var button = event.target.closest('[data-wv-block-more]');
    if (!button) {
      if (openButton && !event.target.closest('.wv-block-actions')) { closeMenu(); }
      return;
    }
    var wasOpen = button === openButton;
    closeMenu();
    if (wasOpen) { return; }
    openButton = button;
    button.setAttribute('aria-expanded', 'true');
    button.closest('.wv-block').classList.add('has-open-menu');
  });
  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') { closeMenu(true); }
  });
  /* Safari hands the focus to the surrounding page on a click, that must not close the menu */
  list.addEventListener('focusout', function (event) {
    var next = event.relatedTarget;
    if (openButton && next && !next.contains(openButton) && !openButton.closest('.wv-block-menu').contains(next)) { closeMenu(); }
  });
})();
