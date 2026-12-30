/* Frame of the dashboard: rail, colour mode buttons, confirm dialog, share and short messages.
   No library needed. Loaded before jQuery and Bootstrap in layouts/sidebar.blade.php. */
(function () {
  'use strict';

  var labels = (window.WV_SHELL && window.WV_SHELL.labels) || {};
  var body = document.body;
  var store = {
    get: function (key) { try { return localStorage.getItem(key); } catch (e) { return null; } },
    set: function (key, value) { try { localStorage.setItem(key, value); } catch (e) { /* private mode */ } }
  };

  /* Safari does not count arrow keys between radio buttons as :focus-visible, ui.css uses .wv-keys there */
  document.addEventListener('keydown', function () { body.classList.add('wv-keys'); }, true);
  document.addEventListener('pointerdown', function () { body.classList.remove('wv-keys'); }, true);

  /* Rail: collapsed to icons on wide screens, slides in below 992 px */
  var rail = document.getElementById('wv-rail');
  var main = document.getElementById('wv-content');
  var opener = document.querySelector('[data-wv-rail-open]');
  var collapse = document.querySelector('[data-wv-rail-collapse]');
  var narrow = window.matchMedia('(max-width: 991.98px)');

  var setOpen = function (open) {
    if (!rail || !opener || body.classList.contains('wv-rail-open') === open) { return; }
    body.classList.toggle('wv-rail-open', open);
    opener.setAttribute('aria-expanded', String(open));
    if (main) { main.inert = open; }
    if (open) {
      rail.querySelector('[data-wv-rail-close]').focus();
    } else if (narrow.matches) {
      opener.focus();
    }
  };

  if (opener) { opener.addEventListener('click', function () { setOpen(true); }); }
  document.querySelectorAll('[data-wv-rail-close]').forEach(function (element) {
    element.addEventListener('click', function () { setOpen(false); });
  });
  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') { setOpen(false); }
  });
  narrow.addEventListener('change', function () { setOpen(false); });
  window.addEventListener('pageshow', function (event) { if (event.persisted) { setOpen(false); } });

  var showCollapsed = function () {
    var mini = body.classList.contains('wv-rail-mini');
    if (collapse) {
      collapse.setAttribute('aria-expanded', String(!mini));
      collapse.setAttribute('aria-label', mini ? labels.expand : labels.collapse);
    }
    if (!rail) { return; }
    rail.querySelectorAll('.wv-rail-link').forEach(function (link) {
      if (mini) { link.title = link.textContent.trim(); } else { link.removeAttribute('title'); }
    });
  };
  if (collapse) {
    collapse.addEventListener('click', function () {
      body.classList.add('wv-rail-moving');
      setTimeout(function () { body.classList.remove('wv-rail-moving'); }, 400);
      store.set('wayvio.railMini', body.classList.toggle('wv-rail-mini') ? '1' : '0');
      showCollapsed();
    });
  }
  showCollapsed();

  /* Colour mode: plugins/setting.js stores the choice and reloads, this only shows it */
  var mode = store.get('color-mode') || 'auto';
  document.querySelectorAll('[data-setting="color-mode"]').forEach(function (button) {
    button.setAttribute('aria-pressed', String(button.dataset.value === mode));
  });

  /* Short messages */
  var toasts = document.getElementById('wv-toasts');
  var toastTimer = null;
  window.wvToast = function (message, isError) {
    if (!toasts) { return; }
    var toast = document.createElement('div');
    var icon = document.createElement('i');
    toast.className = 'wv-toast';
    icon.className = 'bi ' + (isError ? 'bi-exclamation-triangle' : 'bi-check-circle-fill');
    icon.setAttribute('aria-hidden', 'true');
    toast.append(icon, String(message).replace(/:\s*$/, ''));
    toasts.replaceChildren(toast);
    clearTimeout(toastTimer);
    toastTimer = setTimeout(function () { toasts.replaceChildren(); }, 4000);
  };

  /* <form data-wv-confirm="Title" data-wv-confirm-body="…" data-wv-confirm-action="…" [data-wv-confirm-danger]> */
  var dialog = document.getElementById('wv-confirm');
  var pending = null;
  if (dialog && typeof dialog.showModal === 'function') {
    var confirmButton = dialog.querySelector('[data-wv-dialog-confirm]');

    document.addEventListener('submit', function (event) {
      var form = event.target;
      if (!form.dataset || form.dataset.wvConfirm === undefined || form.dataset.wvConfirmed === '1') { return; }
      event.preventDefault();
      event.stopPropagation();
      pending = { form: form, submitter: event.submitter || null };
      dialog.querySelector('h2').textContent = form.dataset.wvConfirm;
      dialog.querySelector('p').textContent = form.dataset.wvConfirmBody || '';
      confirmButton.textContent = form.dataset.wvConfirmAction || (event.submitter ? event.submitter.textContent.trim() : 'OK');
      confirmButton.className = 'btn ' + (form.dataset.wvConfirmDanger !== undefined ? 'btn-danger' : 'btn-primary');
      dialog.showModal();
    }, true);

    confirmButton.addEventListener('click', function () {
      var target = pending;
      if (!target) { return; }
      dialog.close();
      target.form.dataset.wvConfirmed = '1';
      if (target.submitter && target.submitter.form === target.form) {
        target.form.requestSubmit(target.submitter);
      } else {
        target.form.requestSubmit();
      }
      delete target.form.dataset.wvConfirmed;
    });
    dialog.querySelector('[data-wv-dialog-cancel]').addEventListener('click', function () { dialog.close(); });
    dialog.addEventListener('click', function (event) { if (event.target === dialog) { dialog.close(); } });
    dialog.addEventListener('close', function () { pending = null; });
  }

  /* Hub preview (layouts/hub-preview): a column from 1200 px, a dialog below */
  var preview = document.querySelector('[data-wv-preview]');
  var previewDialog = document.getElementById('wv-preview-dialog');
  if (preview && previewDialog) {
    var frame = preview.querySelector('iframe');
    var wide = window.matchMedia('(min-width: 1200px)');

    /* Looking only: links inside the preview do not lead away */
    frame.addEventListener('load', function () {
      try {
        frame.contentDocument.addEventListener('click', function (event) {
          if (event.target.closest('a')) { event.preventDefault(); event.stopPropagation(); }
        }, true);
      } catch (e) { /* page from another address */ }
    });

    document.querySelectorAll('[data-wv-preview-open]').forEach(function (button) {
      button.addEventListener('click', function () {
        previewDialog.append(frame);
        previewDialog.showModal();
      });
    });
    previewDialog.querySelector('[data-wv-preview-close]').addEventListener('click', function () { previewDialog.close(); });
    previewDialog.addEventListener('click', function (event) { if (event.target === previewDialog) { previewDialog.close(); } });
    previewDialog.addEventListener('close', function () { preview.append(frame); });
    wide.addEventListener('change', function () { if (wide.matches && previewDialog.open) { previewDialog.close(); } });

    window.wvPreview = {
      reload: function () {
        if (!wide.matches && !previewDialog.open) { return; }
        try { frame.contentWindow.location.reload(); } catch (e) { frame.src = frame.src; }
      }
    };
  }

  /* A file above the limit stays here, otherwise the server answers with a bare error page. Runs before the previews of the
     page, they then find no file. */
  document.addEventListener('change', function (event) {
    var input = event.target;
    if (!input.matches('input[type="file"][data-wv-max-kb]')) { return; }
    var tooLarge = Array.from(input.files).some(function (file) { return file.size > Number(input.dataset.wvMaxKb) * 1024; });
    input.parentElement.querySelectorAll('.invalid-feedback').forEach(function (element) { element.remove(); });
    input.classList.toggle('is-invalid', tooLarge);
    if (!tooLarge) { return; }
    var message = document.createElement('div');
    message.className = 'invalid-feedback d-block';
    message.setAttribute('role', 'alert');
    message.textContent = input.dataset.wvTooLarge;
    input.value = '';
    input.after(message);
  }, true);

  /* Share or copy an address */
  document.addEventListener('click', function (event) {
    var button = event.target.closest('.share-button');
    if (!button) { return; }
    var address = button.dataset.share;
    if (navigator.share) {
      navigator.share({ title: labels.share, text: address, url: address }).catch(function (error) {
        if (error.name !== 'AbortError') { window.wvToast(labels.shareFailed, true); }
      });
      return;
    }
    Promise.resolve()
      .then(function () { return navigator.clipboard.writeText(address); })
      .then(function () { window.wvToast(labels.copied); })
      .catch(function () { window.wvToast(labels.copyFailed, true); });
  });

  /* QR code */
  var download = document.getElementById('downloadButton');
  var qrImage = document.getElementById('generatedImage');
  if (download && qrImage) {
    download.addEventListener('click', function () {
      var link = document.createElement('a');
      link.href = qrImage.src;
      link.download = download.dataset.filename;
      document.body.appendChild(link);
      link.click();
      link.remove();
    });
  }
})();
