/* studio/button-editor: turns the controls into the CSS text that is stored (#custom-css-input) and shows it on #button-preview.
   Only a change writes a new text, opening and saving keeps the stored one as it is. */
(function () {
  'use strict';

  var form = document.getElementById('button-style-form');
  if (!form) { return; }
  var byId = function (id) { return document.getElementById(id); };
  var preview = byId('button-preview');
  var output = byId('custom-css-input');
  var override = byId('button-text-color-override');
  var transparent = byId('background-transparent');
  var background = byId('background-color-input');
  var gradientToggle = byId('gradient-toggle');
  var thirdToggle = byId('toggle-third-stop');
  var colors = ['one', 'two', 'three'].map(function (key) { return byId('gradient-color-' + key); });
  var stops = ['one', 'two', 'three'].map(function (key) { return byId('gradient-stop-' + key); });
  var directions = document.querySelectorAll('.gradient-direction');
  var borderToggle = byId('border-toggle');
  var borderWidth = byId('border-width');
  var borderRadius = byId('border-radius');
  var modes = form.querySelectorAll('input[name="text-color-mode"]');
  var textColor = byId('text-color-input');
  var accentTextColor = form.dataset.accentTextColor;
  var defaultBackground = form.dataset.defaultBackground;
  var storedCss = output.value;

  var hex = function (value, fallback) { return window.wvColorFields.hex(value) || fallback; };
  var stored = function (property, fallback) {
    var match = new RegExp(property + '\\s*:\\s*([^;]+)', 'i').exec(storedCss);
    return match ? match[1].trim() : fallback;
  };
  var storedNumber = function (property, fallback, max) {
    var number = parseInt(stored(property, ''), 10);
    return Math.min(Math.max(Number.isNaN(number) ? fallback : number, 0), max);
  };

  /* Older styles have no --ls-gradient-enabled. A single gradient of two transparent or two equal colours was none. */
  var storedGradientEnabled = function () {
    var flag = stored('--ls-gradient-enabled', '');
    if (flag === '0' || flag === '1') { return flag === '1'; }
    var image = stored('background-image', '').toLowerCase();
    var count = (image.match(/linear-gradient\(/g) || []).length;
    if (count !== 1) { return count > 1; }
    if (/linear-gradient\(\s*rgba\([^)]*\)\s*,\s*rgba\([^)]*\)\s*\)/.test(image)) { return false; }
    var found = image.match(/#(?:[0-9a-f]{3}|[0-9a-f]{6})/g);
    return !(found && found.length === 2 && found[0] === found[1]);
  };

  var defaultStops = function (first) {
    return [{ color: first, position: 0 }, { color: '#302b63', position: 100 }, { color: '#ffffff', position: 50, enabled: false }];
  };
  /* Reads the gradient cssText() writes: a direction and two or three colours with their position. The first colour is also the background colour. */
  var storedStops = function (base) {
    var found = Array.from(stored('background-image', '').matchAll(/(#[0-9a-f]{6})\s+(\d+)%/gi), function (match) {
      return { color: match[1], position: Number(match[2]), enabled: true };
    });
    if (found.length < 2 || found.length > 3) { return defaultStops(base); }
    var first = found.findIndex(function (stop) { return stop.color.toLowerCase() === base.toLowerCase(); });
    var one = found.splice(Math.max(first, 0), 1)[0];
    var two = found.length === 2 && found[1].position > found[0].position ? found.pop() : found.shift();
    return [one, two, found[0] || defaultStops(base)[2]];
  };
  var storedDirection = function () {
    var match = /linear-gradient\(\s*(to [a-z ]+?)\s*,/i.exec(stored('background-image', ''));
    return match ? match[1] : 'to right';
  };
  var storedState = function () {
    var color = stored('background-color', defaultBackground);
    var stops = storedStops(color === 'transparent' ? defaultBackground : color);
    var text = hex(stored('color', '#000000'), '#000000');
    var width = storedNumber('border-width', 0, 10);
    return {
      textColorMode: { '#000000': 'black', '#FFFFFF': 'white' }[text] || 'custom',
      customTextColor: text,
      overrideTextColor: override ? override.checked : true,
      background: stops[0].color,
      transparent: color === 'transparent',
      gradient: { enabled: storedGradientEnabled(), stops: stops, direction: storedDirection() },
      borderEnabled: width > 0,
      borderWidth: width,
      borderRadius: storedNumber('border-radius', 8, 50),
      fontFamily: stored('font-family', 'inherit')
    };
  };
  var defaultState = function () {
    return {
      textColorMode: 'black',
      customTextColor: '#000000',
      overrideTextColor: !override,
      background: defaultBackground,
      transparent: true,
      gradient: { enabled: false, stops: defaultStops(defaultBackground), direction: 'to right' },
      borderEnabled: true,
      borderWidth: 2,
      borderRadius: 8,
      fontFamily: 'inherit'
    };
  };
  var state = storedState();

  var chosenTextColor = function () {
    return { black: '#000000', white: '#FFFFFF' }[state.textColorMode] || state.customTextColor;
  };
  var gradientCss = function () {
    if (!state.gradient.enabled) { return null; }
    var used = state.gradient.stops.filter(function (stop) { return stop.enabled !== false; });
    used.sort(function (a, b) { return a.position - b.position; });
    return 'linear-gradient(' + state.gradient.direction + ', '
      + used.map(function (stop) { return stop.color + ' ' + stop.position + '%'; }).join(', ') + ')';
  };
  var cssText = function () {
    return [
      '--ls-gradient-enabled: ' + (state.gradient.enabled ? '1' : '0'),
      'color: ' + chosenTextColor(),
      'background-color: ' + (state.transparent ? 'transparent' : state.background),
      'background-image: ' + (gradientCss() || 'none'),
      'border-style: ' + (state.borderEnabled ? 'solid' : 'none'),
      'border-width: ' + (state.borderEnabled ? state.borderWidth + 'px' : '0'),
      'border-color: ' + chosenTextColor(),
      'border-radius: ' + state.borderRadius + 'px',
      'font-family: ' + state.fontFamily
    ].join('; ') + ';';
  };

  var showControls = function () {
    var gradient = state.gradient;
    var third = gradient.enabled && gradient.stops[2].enabled;
    transparent.checked = state.transparent;
    background.value = state.background;
    background.disabled = state.transparent;

    gradientToggle.checked = gradient.enabled;
    byId('gradient-controls').hidden = !gradient.enabled;
    byId('gradient-bar').style.background = gradientCss() || state.background;
    gradient.stops.forEach(function (stop, index) {
      var off = index === 2 ? !third : !gradient.enabled;
      colors[index].value = index === 0 ? state.background : stop.color;
      colors[index].disabled = off;
      stops[index].value = stop.position;
      stops[index].disabled = off;
      byId(stops[index].id + '-value').textContent = stop.position + '%';
    });
    thirdToggle.checked = gradient.stops[2].enabled;
    thirdToggle.disabled = !gradient.enabled;
    byId('gradient-third-controls').hidden = !third;
    directions.forEach(function (button) {
      button.disabled = !gradient.enabled;
      button.setAttribute('aria-pressed', String(button.dataset.direction === gradient.direction));
    });

    borderToggle.checked = state.borderEnabled;
    borderWidth.value = state.borderWidth;
    byId('border-width-value').textContent = state.borderWidth + 'px';
    borderRadius.value = state.borderRadius;
    byId('border-radius-value').textContent = state.borderRadius + 'px';

    if (override) {
      override.checked = state.overrideTextColor;
      byId('button-text-color-follow-hint').hidden = state.overrideTextColor;
    }
    byId('button-text-color-custom-controls').hidden = !state.overrideTextColor;
    modes.forEach(function (mode) {
      mode.checked = mode.value === state.textColorMode;
      mode.disabled = !state.overrideTextColor;
    });
    textColor.value = state.customTextColor;
    textColor.disabled = !state.overrideTextColor || state.textColorMode !== 'custom';
    byId('text-color-custom-row').hidden = state.textColorMode !== 'custom';
    window.wvColorFields.sync();
  };
  /* Without an own text colour the hub shows the text and accent colour of the design page */
  var showTextColor = function () {
    if (state.overrideTextColor) { return; }
    preview.style.color = accentTextColor;
    preview.style.borderColor = state.borderEnabled ? accentTextColor : 'transparent';
  };
  var show = function () {
    preview.setAttribute('style', cssText());
    if (!state.borderEnabled) { preview.style.borderColor = 'transparent'; }
    showTextColor();
    showControls();
  };
  var change = function (update) {
    update();
    show();
    output.value = cssText();
  };
  var on = function (element, type, update) {
    element.addEventListener(type, function () { change(function () { update(element); }); });
  };

  on(transparent, 'change', function (box) { state.transparent = box.checked; });
  on(background, 'input', function (picker) {
    state.background = picker.value;
    state.gradient.stops[0].color = picker.value;
    state.transparent = false;
  });
  on(gradientToggle, 'change', function (box) { state.gradient.enabled = box.checked; });
  on(thirdToggle, 'change', function (box) { state.gradient.stops[2].enabled = box.checked; });
  colors.forEach(function (color, index) {
    on(color, 'input', function (picker) {
      state.gradient.stops[index].color = picker.value;
      if (index === 0) {
        state.background = picker.value;
        state.transparent = false;
      }
    });
  });
  stops.forEach(function (stop, index) {
    on(stop, 'input', function (slider) { state.gradient.stops[index].position = Number(slider.value); });
  });
  directions.forEach(function (button) {
    on(button, 'click', function () { state.gradient.direction = button.dataset.direction; });
  });
  on(borderToggle, 'change', function (box) {
    state.borderEnabled = box.checked;
    if (box.checked && state.borderWidth === 0) { state.borderWidth = 2; }
  });
  on(borderWidth, 'input', function (slider) { state.borderWidth = Number(slider.value); });
  on(borderRadius, 'input', function (slider) { state.borderRadius = Number(slider.value); });
  modes.forEach(function (mode) {
    on(mode, 'change', function () { state.textColorMode = mode.value; });
  });
  on(textColor, 'input', function (picker) {
    state.customTextColor = hex(picker.value, '#FFFFFF');
    state.textColorMode = 'custom';
  });
  if (override) {
    override.addEventListener('change', function () {
      state.overrideTextColor = override.checked;
      show();
    });
  }
  on(byId('reset-style'), 'click', function () { state = defaultState(); });

  /* The stored text itself is shown first, it may hold more than the controls know */
  if (storedCss) {
    showTextColor();
    showControls();
  } else {
    show();
  }
})();
