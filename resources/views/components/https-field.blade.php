{{-- Address without its scheme. assets/js/url-fields.js keeps the hidden full address in step. --}}
@props(['name', 'id', 'value' => '', 'required' => false])

<div class="input-group">
    <span class="input-group-text" id="{{ $id }}-scheme">https://</span>
    <input type="text" id="{{ $id }}" class="form-control js-https-url-path" value="{{ preg_replace('/^https?:\/\//i', '', (string) $value) }}" inputmode="url" aria-describedby="{{ $id }}-scheme" @required($required)>
    <input type="hidden" name="{{ $name }}" class="js-https-url-full" value="{{ $value }}">
</div>
