/* studio/theme: background as template, image or colour, the text and accent colour, and the window with all templates.
   The values come as JSON from the view (#design-data). */
(function () {
  'use strict';

  var form = document.getElementById('background-form');
  if (!form) { return; }
  var byId = function (id) { return document.getElementById(id); };
  var data = JSON.parse(byId('design-data').textContent);
  var templateInput = byId('template-id-input');
  var variantInput = byId('template-variant-input');
  var modes = form.querySelectorAll('input[name="selected_mode"]');
  var panes = { template: byId('template-mode'), image: byId('image-mode'), solid: byId('background-editor') };
  var media = byId('mode-preview-media');
  var overlay = byId('mode-preview-overlay');
  var solidColor = byId('background-color-editor');
  var edgeColor = byId('background-color-image');
  var overlayColor = byId('overlay-color-image');
  var overlayOpacity = byId('overlay-opacity-image');
  var gradientToggle = byId('gradient-enabled');
  var gradientColors = [byId('gradient-color-one'), byId('gradient-color-two')];
  var state = {
    mode: form.querySelector('input[name="selected_mode"]:checked').value,
    baseColor: data.baseColor,
    gradient: data.gradient,
    overlay: data.overlay,
    imageUrl: data.imageUrl,
    template: null,
    textChoice: null
  };

  var element = function (tag, className, text) {
    var node = document.createElement(tag);
    node.className = className;
    if (text) { node.textContent = text; }
    return node;
  };

  /* Colour 1 is the bright area at the top, colour 2 the ground. wayvio/modules/theme.blade.php draws the hub the same way. */
  var gradientCss = function () {
    return 'radial-gradient(ellipse 200% 140% at 50% 20%, ' + state.gradient.colors[0] + ' 0%, ' + state.gradient.colors[1] + ' 92%)';
  };
  var showPreview = function () {
    var isImage = state.mode === 'image';
    var isGradient = state.mode === 'solid' && state.gradient.enabled;
    var picture = isImage ? state.imageUrl : (state.mode === 'template' && state.template ? state.template.previewUrl : '');
    media.style.backgroundImage = picture ? 'url("' + picture + '")' : (isGradient ? gradientCss() : 'none');
    media.style.backgroundColor = state.mode !== 'solid' ? 'transparent' : (isGradient ? state.gradient.colors[1] : state.baseColor);
    overlay.style.backgroundColor = isImage ? state.overlay.color : 'transparent';
    overlay.style.opacity = isImage ? state.overlay.opacity / 100 : 0;
  };

  /* Text and accent colour: the one of the template, white, black or an own one. A template can also keep its colours fixed. */
  var textModes = form.querySelectorAll('input[name="global_text_color_mode"]');
  var customText = byId('global-text-color-custom');
  var templateVariant = function () {
    if (state.mode !== 'template' || !state.template) { return null; }
    return state.template.variants.find(function (variant) { return variant.id === variantInput.value; }) || state.template.variants[0] || null;
  };
  var luminance = function (color) {
    var parts = [1, 3, 5].map(function (start) {
      var value = parseInt(window.wvColorFields.hex(color).slice(start, start + 2), 16) / 255;
      return value <= 0.04045 ? value / 12.92 : Math.pow((value + 0.055) / 1.055, 2.4);
    });
    return 0.2126 * parts[0] + 0.7152 * parts[1] + 0.0722 * parts[2];
  };
  /* The lowest contrast of a colour on the background. Pictures and busy templates put a surface under the text, so they have no tones here. */
  var backgroundTones = function () {
    if (state.mode === 'image') { return []; }
    if (state.mode === 'solid') { return state.gradient.enabled ? state.gradient.colors : [state.baseColor]; }
    var variant = templateVariant();
    return variant && !state.template.busy ? variant.tones : [];
  };
  var contrast = function (color) {
    var text = luminance(color);
    return Math.min.apply(null, backgroundTones().map(function (tone) {
      var ground = luminance(tone);
      return (Math.max(text, ground) + 0.05) / (Math.min(text, ground) + 0.05);
    }));
  };
  /* Another template starts with its own colour. Without a template that choice does not exist, then black or white fits. */
  var textMode = function () {
    var isTemplate = state.mode === 'template';
    var isApplied = !isTemplate || !state.template || state.template.id === data.appliedTemplateId;
    var mode = state.textChoice || (isApplied ? data.textMode : 'template');
    return mode === 'template' && !isTemplate ? (contrast('#000000') > contrast('#FFFFFF') ? 'black' : 'white') : mode;
  };
  var showTemplateColors = function () {
    var variant = templateVariant();
    if (!variant) { return; }
    var colors = {
      text: variant.design.text_accent_color,
      button: variant.design.button_style === 'solid' ? variant.design.button_background_color : variant.design.button_border_color
    };
    form.querySelectorAll('[data-template-color]').forEach(function (target) {
      var color = colors[target.dataset.templateColor];
      var swatch = element('span', 'wv-swatch');
      swatch.setAttribute('aria-hidden', 'true');
      swatch.style.backgroundColor = color;
      target.replaceChildren(swatch, color);
    });
  };
  var showTextColor = function () {
    if (!textModes.length) { return; }
    var isTemplate = state.mode === 'template';
    var open = !isTemplate || !!(state.template && state.template.capabilities.text_accent);
    var mode = textMode();
    byId('text-accent-controls').hidden = !open;
    byId('text-accent-scope-hint').hidden = !open;
    byId('text-accent-template-lock').hidden = open;
    textModes.forEach(function (option) {
      var offered = isTemplate || option.value !== 'template';
      option.checked = option.value === mode;
      option.disabled = !open || !offered;
      option.nextElementSibling.hidden = !offered;
    });
    byId('global-text-custom-row').hidden = mode !== 'custom';
    customText.disabled = !open || mode !== 'custom';
    byId('global-text-template-note').hidden = mode !== 'template';
    showTemplateColors();

    var color = { white: '#FFFFFF', black: '#000000', custom: customText.value }[mode];
    var hint = byId('global-text-contrast');
    hint.hidden = !color || contrast(color) >= 4.5;
    var dark = contrast('#000000');
    var light = contrast('#FFFFFF');
    var advice = Math.max(dark, light) < 4.5 ? 'needsCalmerGradient' : (dark > light ? 'needsDarker' : 'needsLighter');
    hint.lastElementChild.textContent = hint.hidden ? '' : data.texts[advice];
  };

  /* One button saves the page. Only the fields of the chosen mode are sent, disabled ones stay out of the request. */
  var show = function () {
    var isImage = state.mode === 'image';
    var isSolid = state.mode === 'solid';
    byId('design-save').formAction = isImage || isSolid ? data.backgroundUrl : data.templateUrl;
    byId('design-save-row').hidden = isImage && data.imageLocked;
    byId('selected-template-unsaved').hidden = templateInput.value === data.appliedTemplateId && variantInput.value === data.appliedVariantId;
    Object.keys(panes).forEach(function (mode) { panes[mode].hidden = mode !== state.mode; });
    byId('background-mode-hidden').value = isSolid ? 'color' : state.mode;
    byId('overlay-color-hidden').value = state.overlay.color;
    byId('overlay-opacity-hidden').value = state.overlay.opacity;

    [overlayColor, overlayOpacity, edgeColor].forEach(function (field) { field.disabled = !isImage || data.imageLocked; });
    byId('overlay-opacity-image-value').textContent = state.overlay.opacity + '%';
    solidColor.disabled = isImage;
    (isImage ? edgeColor : solidColor).value = state.baseColor;

    gradientToggle.disabled = !isSolid;
    gradientToggle.checked = isSolid && state.gradient.enabled;
    byId('gradient-editor').hidden = !gradientToggle.checked;
    gradientColors.forEach(function (field, index) {
      field.value = state.gradient.colors[index];
      field.disabled = !gradientToggle.checked;
    });
    showTextColor();
    showPreview();
    window.wvColorFields.sync();
  };
  var on = function (element, type, update) {
    element.addEventListener(type, function () { update(element); show(); });
  };

  modes.forEach(function (mode) { on(mode, 'change', function () { state.mode = mode.value; }); });
  textModes.forEach(function (option) { on(option, 'change', function () { state.textChoice = option.value; }); });
  if (customText) { on(customText, 'input', function () {}); }
  on(solidColor, 'input', function (field) {
    if (state.gradient.enabled && state.gradient.colors[0] === state.baseColor) { state.gradient.colors[0] = field.value; }
    state.baseColor = field.value;
  });
  on(edgeColor, 'input', function (field) { state.baseColor = field.value; });
  on(gradientToggle, 'change', function (field) {
    state.gradient.enabled = field.checked;
    if (field.checked) { state.gradient.colors[0] = state.baseColor; }
  });
  gradientColors.forEach(function (color, index) {
    on(color, 'input', function (field) { state.gradient.colors[index] = field.value; });
  });
  on(overlayColor, 'input', function (field) { state.overlay.color = field.value; });
  on(overlayOpacity, 'input', function (field) { state.overlay.opacity = Number(field.value); });
  byId('background-image-input').addEventListener('change', function (event) {
    var file = event.target.files[0];
    if (!file) { return; }
    var reader = new FileReader();
    reader.addEventListener('load', function () { state.imageUrl = reader.result; show(); });
    reader.readAsDataURL(file);
  });
  form.addEventListener('submit', function (event) {
    if (!data.imageLocked || state.mode !== 'image') { return; }
    event.preventDefault();
    window.location.assign(data.subscriptionUrl);
  });

  /* Templates and their colour variants */
  var dialog = byId('template-dialog');
  var choices = dialog.querySelectorAll('.template-choice');
  var capabilities = byId('selected-template-capability-list');
  var variants = byId('selected-template-variant-list');

  var variantButton = function (variant) {
    var button = element('button', 'wv-variant');
    button.type = 'button';
    button.dataset.variantId = variant.id;
    button.setAttribute('aria-pressed', String(variant.id === variantInput.value));
    if (variant.swatches.length) {
      var swatches = element('span', 'wv-variant-swatches');
      swatches.setAttribute('aria-hidden', 'true');
      variant.swatches.slice(0, 4).forEach(function (color) {
        var swatch = element('span', '');
        swatch.style.backgroundColor = color;
        swatches.append(swatch);
      });
      button.append(swatches);
    }
    button.append(variant.label || variant.id);
    button.addEventListener('click', function () {
      variantInput.value = variant.id;
      variants.querySelectorAll('.wv-variant').forEach(function (other) { other.setAttribute('aria-pressed', String(other === button)); });
      show();
    });
    return button;
  };
  var chooseTemplate = function (template) {
    var known = template.variants.map(function (variant) { return variant.id; });
    if (known.indexOf(variantInput.value) < 0) {
      variantInput.value = known.indexOf(template.defaultVariantId) < 0 ? (known[0] || 'default') : template.defaultVariantId;
    }
    state.template = template;
    templateInput.value = template.id;
    byId('selected-template-name').textContent = template.label || template.id;
    byId('selected-template-description').textContent = template.description;
    byId('selected-template-fixed').hidden = !!template.capabilities.text_accent;
    capabilities.replaceChildren.apply(capabilities, data.capabilityGroups.map(function (group) {
      var on = group.keys.every(function (key) { return template.capabilities[key]; });
      return element('li', on ? 'is-on' : '', group.label + ': ' + (on ? data.texts.yes : data.texts.no));
    }));
    variants.replaceChildren.apply(variants, template.variants.length
      ? template.variants.map(variantButton)
      : [element('span', 'wv-card-note', data.texts.noVariants)]);
    choices.forEach(function (choice) {
      var chosen = choice.dataset.templateId === template.id;
      choice.classList.toggle('is-selected', chosen);
      choice.setAttribute('aria-pressed', String(chosen));
    });
    show();
  };

  byId('template-dialog-open').addEventListener('click', function () {
    dialog.showModal();
    var chosen = dialog.querySelector('.template-choice.is-selected');
    if (chosen) { chosen.focus(); }
  });
  dialog.querySelectorAll('[data-template-dialog-close]').forEach(function (button) {
    button.addEventListener('click', function () { dialog.close(); });
  });
  dialog.addEventListener('click', function (event) { if (event.target === dialog) { dialog.close(); } });
  choices.forEach(function (choice) {
    choice.addEventListener('click', function () {
      state.textChoice = null;
      chooseTemplate(data.templates[choice.dataset.templateId]);
      dialog.close();
    });
  });

  var first = data.templates[templateInput.value] || Object.values(data.templates)[0];
  if (first) { chooseTemplate(first); } else { show(); }
})();
