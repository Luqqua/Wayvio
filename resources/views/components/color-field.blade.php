{{-- Colour picker with its hex value next to it (assets/js/color-fields.js keeps both in step).
     Only the picker is sent, further attributes such as "name" go to it. --}}
@props(['id', 'label', 'value' => '#000000', 'disabled' => false, 'hint' => null])

<div class="wv-color-field">
    <label class="form-label" for="{{ $id }}">{{ $label }}</label>
    <div class="wv-color">
        <input type="color" id="{{ $id }}" {{ $attributes->class('form-control form-control-color') }} value="{{ $value }}"@if ($hint) aria-describedby="{{ $id }}-hint"@endif{{ $disabled ? ' disabled' : '' }}>
        <input type="text" class="form-control wv-hex" value="{{ strtoupper((string) $value) }}" maxlength="7" placeholder="#RRGGBB" aria-label="{{ $label }}, Hex" autocapitalize="off" autocomplete="off" spellcheck="false"{{ $disabled ? ' disabled' : '' }}>
    </div>
    @if ($hint)
        <div class="form-text" id="{{ $id }}-hint">{{ $hint }}</div>
    @endif
</div>
