@props(['label', 'id', 'name' => null, 'hint' => null])

@php
    $isInvalid = $name !== null && $errors->has($name);
    $describedBy = trim(($hint ? $id.'-hint' : '').' '.($isInvalid ? 'form-errors' : ''));
@endphp

<div>
    <label for="{{ $id }}" class="form-label">{{ $label }}</label>
    <input {{ $attributes->class(['form-control', 'is-invalid' => $isInvalid])->merge(array_filter([
        'type' => 'text',
        'id' => $id,
        'name' => $name,
        'aria-invalid' => $isInvalid ? 'true' : null,
        'aria-describedby' => $describedBy !== '' ? $describedBy : null,
    ])) }}>
    @if ($hint)
        <div class="form-text" id="{{ $id }}-hint">{{ $hint }}</div>
    @endif
</div>
