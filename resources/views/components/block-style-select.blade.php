@props(['id', 'name', 'value', 'label', 'hint' => null, 'error' => null])

<x-field :label="$label" :for="$id" :hint="$hint" :error="$error">
    <select id="{{ $id }}" name="{{ $name }}" class="form-select" aria-describedby="{{ $id }}-hint">
        @foreach (contentBlockStyleAllowedValues() as $style)
            <option value="{{ $style }}" @selected($value === $style)>{{ __('messages.common.style.' . $style) }}</option>
        @endforeach
    </select>
</x-field>
