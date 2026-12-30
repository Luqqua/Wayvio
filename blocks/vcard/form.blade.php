@php
    $card = json_decode((string) $link, true);
    $card = is_array($card) ? $card : [];
    $address = static fn (string $prefix): array => [
        $prefix.'_label' => __('messages.Label'),
        $prefix.'_street' => __('messages.Street'),
        $prefix.'_city' => __('messages.City'),
        $prefix.'_state' => __('messages.State/Province'),
        $prefix.'_zip' => __('messages.Zip/Postal Code'),
        $prefix.'_country' => __('messages.Country'),
    ];
    $cardSections = [
        ['title' => __('messages.Name'), 'type' => 'text', 'fields' => [
            'prefix' => __('messages.Prefix'),
            'first_name' => __('messages.First Name'),
            'middle_name' => __('messages.Middle Name'),
            'last_name' => __('messages.Last Name'),
            'suffix' => __('messages.Suffix'),
        ]],
        ['title' => __('messages.Work'), 'type' => 'text', 'fields' => [
            'organization' => __('messages.Organization'),
            'vtitle' => __('messages.Title'),
            'role' => __('messages.Role'),
            'work_url' => __('messages.Work URL'),
        ]],
        ['title' => __('messages.Emails'), 'type' => 'email', 'fields' => [
            'email' => __('messages.Email'),
            'work_email' => __('messages.Work Email'),
        ]],
        ['title' => __('messages.Phones'), 'type' => 'tel', 'fields' => [
            'home_phone' => __('messages.Home Phone'),
            'work_phone' => __('messages.Work Phone'),
            'cell_phone' => __('messages.Cell Phone'),
        ]],
        ['title' => __('messages.Home Address'), 'type' => 'text', 'fields' => $address('home_address')],
        ['title' => __('messages.Work Address'), 'type' => 'text', 'fields' => $address('work_address')],
    ];
    $cardHints = [
        'email' => __('messages.Enter your personal email'),
        'work_email' => __('messages.Enter your work email'),
    ];
@endphp

<input type="hidden" name="button" value="vcard">

<x-field :label="__('messages.Custom Title')" for="link_title" :hint="__('messages.Leave blank for default title')">
    <input type="text" id="link_title" name="link_title" value="{{ old('link_title', $title) }}" class="form-control" aria-describedby="link_title-hint">
</x-field>

<x-block-button-style :checked="old('use_button_style', $use_button_style ?? false) == '1'" />

@foreach ($cardSections as $section)
    <fieldset class="wv-fieldset">
        <legend>{{ $section['title'] }}</legend>
        <div class="wv-field-grid">
            @foreach ($section['fields'] as $name => $label)
                <x-field :label="$label" :for="$name" :hint="$cardHints[$name] ?? null">
                    <input type="{{ $section['type'] }}" id="{{ $name }}" name="{{ $name }}" value="{{ old($name, $card[$name] ?? '') }}" class="form-control" @if ($name === 'work_url') inputmode="url" @endif @isset($cardHints[$name]) aria-describedby="{{ $name }}-hint" @endisset>
                </x-field>
            @endforeach
        </div>
    </fieldset>
@endforeach
