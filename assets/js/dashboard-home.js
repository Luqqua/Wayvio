/* Start page of the dashboard: fetches the numbers when the page came without them, opens long lists and moves through the
   days of the chart. Needs no library. */
(function () {
  'use strict';

  var home = document.querySelector('.wv-home');
  if (!home) { return; }

  /* The page is there at once, numbers and messages follow. Each part replaces the one of the same name */
  var show = function (part) {
    var old = home.querySelector('[data-wv-part="' + part.dataset.wvPart + '"]');
    if (old) { old.replaceWith(part); }
  };
  var partsOf = function (root) { return Array.from(root.querySelectorAll('[data-wv-part]')); };

  if (home.dataset.wvNumbers) {
    var request = new AbortController();
    var timer = setTimeout(function () { request.abort(); }, 15000);

    fetch(home.dataset.wvNumbers, { headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, credentials: 'same-origin', signal: request.signal })
      .then(function (response) {
        if (!response.ok) { throw new Error(String(response.status)); }
        return response.json();
      })
      .then(function (numbers) {
        var template = document.createElement('template');
        template.innerHTML = numbers.parts.join('');
        home.classList.toggle('is-long', numbers.is_long);
        partsOf(template.content).forEach(show);
      })
      .catch(function () {
        partsOf(document.getElementById('wv-home-unavailable').content).forEach(show);
      })
      .finally(function () { clearTimeout(timer); });
  }

  /* Long lists: every entry is in the page already, the buttons only show more or fewer of them */
  var resize = function (box, button) {
    var data = box.dataset;
    var first = Number(data.first);
    var most = Number(data.most);
    var opens = button.hasAttribute('data-wv-more-open');
    var shown = opens ? Math.min(most, Number(data.shown) + Number(data.step)) : first;
    var list = box.previousElementSibling;
    var open = box.querySelector('[data-wv-more-open]');
    var less = box.querySelector('[data-wv-more-less]');
    var rest = box.querySelector('a');

    Array.from((list.tBodies ? list.tBodies[0] : list).children).forEach(function (item, index) { item.hidden = index >= shown; });
    data.shown = shown;
    open.hidden = shown === most;
    less.hidden = shown === first;
    if (rest) { rest.hidden = shown < most; }
    box.querySelector('[role="status"]').textContent = data.count.replace(':shown', shown);
    if (button.hidden) { (opens ? less : open).focus({ preventScroll: true }); }
    if (!opens) { box.scrollIntoView({ block: 'nearest' }); }
  };

  /* Chart: hovering is CSS, this is for the keyboard, for touch and for screen readers */
  var mark = function (plot, day) {
    plot.querySelectorAll('.wv-line-day').forEach(function (other) { other.classList.toggle('is-active', other === day); });
    plot.parentElement.querySelector('[role="status"]').textContent = day
      ? day.querySelector(':scope > span').textContent + ': ' + day.querySelector('.wv-chart-tip').textContent.replace(/\s+/g, ' ').trim()
      : '';
  };

  document.addEventListener('click', function (event) {
    var button = event.target.closest('[data-wv-more] button');
    if (button) { resize(button.parentElement, button); }

    var day = event.target.closest('.wv-line-day');
    if (day) { mark(day.parentElement, day); }
  });
  document.addEventListener('keydown', function (event) {
    var plot = event.target.closest('[data-wv-days]');
    var step = { ArrowLeft: -1, ArrowRight: 1 }[event.key];
    if (!plot || !step) { return; }
    event.preventDefault();
    var days = Array.from(plot.querySelectorAll('.wv-line-day'));
    var now = days.findIndex(function (day) { return day.classList.contains('is-active'); });
    var next = now < 0 ? (step > 0 ? 0 : days.length - 1) : Math.min(days.length - 1, Math.max(0, now + step));
    mark(plot, days[next]);
  });
  document.addEventListener('focusout', function (event) {
    var plot = event.target.closest('[data-wv-days]');
    if (plot) { mark(plot, null); }
  });
})();
