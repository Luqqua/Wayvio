@props(['checked' => false])

<div class="form-check">
    <input type="hidden" name="use_button_style" value="0">
    <input type="checkbox" class="form-check-input" id="use_button_style" name="use_button_style" value="1" aria-describedby="use_button_style-hint" @checked($checked)>
    <label class="form-check-label" for="use_button_style">{{ __('messages.common.use_button_style') }}</label>
    <div class="form-text" id="use_button_style-hint">{{ __('messages.common.use_button_style_hint') }}</div>
</div>
