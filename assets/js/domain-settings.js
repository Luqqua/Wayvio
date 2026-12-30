/* Custom domains and agency branding (modules/CustomDomains/views): loads, connects, checks and removes a domain.
   The texts and the state of the page come from data-wv-domain, the markup from the templates in domain-connect. */
(function () {
  'use strict';

  var token = document.querySelector('meta[name="csrf-token"]');

  document.querySelectorAll('[data-wv-domain]').forEach(function (root) {
    var config = JSON.parse(root.dataset.wvDomain);
    var part = function (name) { return root.querySelector('[data-wv-domain-' + name + ']'); };
    var panel = part('panel');
    var form = part('form');
    var errorBox = part('error');
    var input = form.querySelector('input');
    var busy = false;

    var showError = function (message) {
      errorBox.textContent = message || '';
      errorBox.hidden = !message;
    };

    var request = function (method, path, fallback, payload) {
      var headers = { Accept: 'application/json' };
      if (method !== 'GET') { headers['X-CSRF-TOKEN'] = token.content; }
      if (payload) { headers['Content-Type'] = 'application/json'; }
      /* Only our own answers carry `error` or `errors`, any other text (lost connection, error page) stays hidden */
      return fetch(path, { method: method, headers: headers, body: payload ? JSON.stringify(payload) : undefined }).catch(function () {
        throw new Error(fallback || config.errors.generic);
      }).then(function (response) {
        return response.json().catch(function () { return {}; }).then(function (data) {
          if (response.ok) { return data; }
          var text = data && (data.error || data.errors) && typeof data.message === 'string' ? data.message.trim() : '';
          var error = new Error(text || fallback || config.errors.generic);
          error.status = response.status;
          error.code = data && data.error;
          throw error;
        });
      });
    };

    /* status and ssl_status move independently: a hostname can already be verified while the certificate is still being issued.
       One badge from both keeps that time visible, the page is not reachable over https yet. */
    var stateOf = function (domain) {
      var status = String(domain.status || 'pending').toLowerCase();
      var ssl = String(domain.ssl_status || 'pending').toLowerCase();
      if (status === 'failed') { return 'verificationFailed'; }
      if (status !== 'verified') { return 'notCheckedYet'; }
      if (ssl === 'failed') { return 'certificateFailed'; }
      return ssl === 'active' ? 'activeSecure' : 'almostReady';
    };

    var show = function (domain) {
      var content = part(domain ? 'one' : 'none').content.cloneNode(true);
      if (domain) {
        var name = String(domain.domain || '');
        var stateName = stateOf(domain);
        var state = config.states[stateName];
        var pattern = stateName === 'activeSecure' ? config.pattern : config.pendingPattern;
        var verified = String(domain.status || '').toLowerCase() === 'verified';
        var open = content.querySelector('[data-open]');
        content.querySelector('.wv-domain-name').textContent = name;
        content.querySelector('.badge').textContent = state[1];
        content.querySelector('.badge').classList.add(state[0]);
        content.querySelector('[data-pattern]').textContent = pattern.replace('{domain}', function () { return name; });
        content.querySelector('[data-verify]').hidden = verified;
        content.querySelectorAll('[data-verify], [data-remove]').forEach(function (element) { element.dataset.id = domain.id; });
        /* While the page is not published the domain answers with an error page, also for its owner: being signed in only counts
           on the Wayvio address. The template then already leads there. */
        if (config.openable) {
          var host = /^[a-z0-9]([a-z0-9.-]*[a-z0-9])?$/.test(name.trim().toLowerCase()) ? name.trim().toLowerCase() : '';
          open.hidden = !verified || !host;
          if (!open.hidden) { open.href = 'https://' + host; }
        } else {
          open.hidden = !open.getAttribute('href');
        }
      }
      panel.replaceChildren(content);
      panel.setAttribute('aria-busy', 'false');
      form.hidden = Boolean(domain);
    };

    var load = function () {
      return request('GET', config.list, config.errors.load).then(function (domains) {
        var domain = Array.isArray(domains) ? domains[0] || null : null;
        show(domain);
        return domain;
      });
    };

    var run = function (button, work) {
      if (busy) { return; }
      busy = true;
      showError('');
      button.classList.add('is-loading');
      button.setAttribute('aria-busy', 'true');
      work().catch(function (error) { showError(error.message); }).then(function () {
        busy = false;
        button.classList.remove('is-loading');
        button.removeAttribute('aria-busy');
        if (!button.offsetParent) { (form.hidden ? panel : input).focus(); }
      });
    };

    /* A domain that is already gone on the server is no error, the panel only has to catch up */
    var change = function (method, path, fallback, gone) {
      return request(method, path, fallback).then(load, function (error) {
        if (gone.indexOf(error.status) === -1 && error.code !== 'domain_not_found') { throw error; }
        return load().then(function (domain) { if (domain) { throw error; } });
      });
    };

    form.addEventListener('submit', function (event) {
      event.preventDefault();
      var name = input.value.trim();
      if (!name) { showError(config.errors.empty); return; }
      run(form.querySelector('button'), function () {
        return request('POST', config.url, config.errors.save, Object.assign({ domain: name }, config.payload)).then(function () {
          input.value = '';
          return load();
        });
      });
    });
    panel.addEventListener('click', function (event) {
      var button = event.target.closest('[data-verify]');
      if (!button) { return; }
      run(button, function () { return change('POST', config.url + '/' + button.dataset.id + '/verify', config.errors.verify, [404]); });
    });
    panel.addEventListener('submit', function (event) {
      event.preventDefault();
      run(event.target.querySelector('button'), function () {
        return change('DELETE', config.url + '/' + event.target.dataset.id, config.errors.remove, [404, 503]);
      });
    });

    load().catch(function (error) {
      panel.setAttribute('aria-busy', 'false');
      form.hidden = false;
      showError(error.message);
    });
  });

  /* The visible field has a name of its own so that browsers offer no foreign address, the hidden one is stored */
  document.querySelectorAll('[data-wv-copy-to]').forEach(function (field) {
    var target = document.getElementById(field.dataset.wvCopyTo);
    var copy = function () { target.value = field.value.trim(); };
    field.addEventListener('input', copy);
    field.addEventListener('change', copy);
    field.form.addEventListener('submit', function (event) {
      copy();
      if (event.submitter) { event.submitter.classList.add('is-loading'); }
    });
  });

  document.querySelectorAll('[data-wv-dns-prompt]').forEach(function (button) {
    button.addEventListener('click', function () {
      var field = document.querySelector('[data-wv-domain-form] input');
      var domain = (field && field.value.trim()) || button.dataset.placeholder;
      var labels = (window.WV_SHELL && window.WV_SHELL.labels) || {};
      Promise.resolve()
        .then(function () { return navigator.clipboard.writeText(button.dataset.wvDnsPrompt.replaceAll(':domain', domain)); })
        .then(function () { window.wvToast(button.dataset.copied); })
        .catch(function () { window.wvToast(labels.copyFailed, true); });
    });
  });
})();
