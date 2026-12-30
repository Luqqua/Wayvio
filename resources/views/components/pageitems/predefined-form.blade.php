@php
    $currentButton = \App\Models\Button::find($button_id)?->name;
    $selectableButtons = collect($buttons)->reject(fn ($button) => $button['exclude'] == true);
@endphp

<x-field :label="__('messages.Select a predefined site')" for="button">
    <select id="button" name="button" class="form-select">
        @if ($currentButton && !$selectableButtons->contains('name', $currentButton))
            <option value="{{ $currentButton }}">{{ ucfirst($currentButton) }}</option>
        @endif
        @foreach ($selectableButtons as $button)
            <option value="{{ $button['name'] }}" @selected($button['selected'])>{{ $button['title'] }}</option>
        @endforeach
    </select>
</x-field>

<x-field :label="__('messages.Custom Title')" for="title" :hint="__('messages.Leave blank for default title')">
    <input type="text" id="title" name="title" value="{{ old('title', $title) }}" class="form-control" aria-describedby="title-hint">
</x-field>

<x-field :label="__('messages.URL')" for="link-url" :hint="__('messages.Enter the link URL')">
    <x-https-field name="link" id="link-url" :value="old('link', $link)" required />
</x-field>
