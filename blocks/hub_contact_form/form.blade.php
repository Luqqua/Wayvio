@php
    $internalTitle = old('internal_title', $internal_title ?? '');
    $title = old('title', $title ?? __('messages.hub_contact_form.editor.default_title'));
    $formDescription = old('form_description', $form_description ?? '');
    $formStyle = normalizeContentBlockStyle(old('form_style', $form_style ?? 'bold'), 'bold');
    $formStyleError = isset($errors) ? (string) $errors->first('form_style') : '';
    $rawBorderWidth = old('form_border_width', $form_border_width ?? 2);
    $formBorderWidth = is_numeric($rawBorderWidth) ? (int) $rawBorderWidth : 2;
    $formBorderWidth = max(0, min(10, $formBorderWidth));
@endphp

<x-field :label="__('messages.hub_contact_form.editor.internal_title')" for="internal_title" :hint="__('messages.hub_contact_form.editor.internal_title_hint')">
    <input type="text" id="internal_title" name="internal_title" value="{{ $internalTitle }}" class="form-control" maxlength="120" placeholder="{{ __('messages.hub_contact_form.editor.internal_title_placeholder') }}" aria-describedby="internal_title-hint">
</x-field>

<x-field :label="__('messages.hub_contact_form.editor.public_title')" for="title" :hint="__('messages.hub_contact_form.editor.public_title_hint')">
    <input type="text" id="title" name="title" value="{{ $title }}" class="form-control" maxlength="120" aria-describedby="title-hint">
</x-field>

<x-field :label="__('messages.hub_contact_form.editor.description')" for="form_description" :hint="__('messages.hub_contact_form.editor.description_hint')">
    <textarea id="form_description" name="form_description" class="form-control" rows="3" maxlength="300" aria-describedby="form_description-hint">{{ $formDescription }}</textarea>
</x-field>

<x-block-style-select id="form_style" name="form_style" :value="$formStyle" :label="__('messages.common.visual_style')" :hint="__('messages.common.visual_style_hint')" :error="$formStyleError" />

<div id="hub-contact-border-row" class="wv-range" @if($formStyle !== 'clean') hidden @endif>
    <label class="form-label" for="form_border_width">{{ __('messages.hub_contact_form.editor.clean_border') }}</label>
    <output id="form_border_width_value" for="form_border_width">{{ $formBorderWidth }}px</output>
    <input type="range" class="form-range" id="form_border_width" name="form_border_width" min="0" max="10" step="1" value="{{ $formBorderWidth }}" aria-describedby="form_border_width-hint">
    <div class="form-text" id="form_border_width-hint">{{ __('messages.hub_contact_form.editor.clean_border_hint') }}</div>
</div>

<script>
(function () {
    var styleSelect = document.getElementById('form_style');
    var borderRow = document.getElementById('hub-contact-border-row');
    var borderInput = document.getElementById('form_border_width');
    var borderValue = document.getElementById('form_border_width_value');

    if (!styleSelect || !borderRow || !borderInput || !borderValue) {
        return;
    }

    function syncVisibility() {
        borderRow.hidden = styleSelect.value !== 'clean';
    }

    function syncValue() {
        var width = parseInt(borderInput.value, 10);
        if (isNaN(width)) {
            width = 0;
        }
        width = Math.max(0, Math.min(10, width));
        borderValue.textContent = width + 'px';
    }

    styleSelect.addEventListener('change', syncVisibility);
    borderInput.addEventListener('input', syncValue);

    syncVisibility();
    syncValue();
})();
</script>
