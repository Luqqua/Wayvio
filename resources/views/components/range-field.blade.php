{{-- Slider with its value beside the label. Further attributes such as "name" go to the slider. --}}
@props(['id', 'label', 'value' => 0, 'max' => 100, 'unit' => '%', 'disabled' => false])

<div class="wv-range">
    <label class="form-label" for="{{ $id }}">{{ $label }}</label>
    <output id="{{ $id }}-value" for="{{ $id }}">{{ $value }}{{ $unit }}</output>
    <input type="range" id="{{ $id }}" {{ $attributes->class('form-range') }} min="0" max="{{ $max }}" step="1" value="{{ $value }}"{{ $disabled ? ' disabled' : '' }}>
</div>
