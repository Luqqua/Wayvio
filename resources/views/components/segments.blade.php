{{-- A few short options side by side, one is chosen. $options: value => label, ids are "<id>-<value>". --}}
@props(['id', 'name', 'label', 'options', 'value' => null, 'hideLabel' => false])

<fieldset {{ $attributes->class('wv-segments-field') }}>
    <legend class="{{ $hideLabel ? 'visually-hidden' : 'form-label' }}">{{ $label }}</legend>
    <div class="wv-segments">
        @foreach ($options as $optionValue => $optionLabel)
            <input type="radio" id="{{ $id }}-{{ $optionValue }}" name="{{ $name }}" value="{{ $optionValue }}"{{ $value === $optionValue ? ' checked' : '' }}>
            <label for="{{ $id }}-{{ $optionValue }}">{{ $optionLabel }}</label>
        @endforeach
    </div>
</fieldset>
