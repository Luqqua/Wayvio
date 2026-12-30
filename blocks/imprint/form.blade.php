{{-- Imprint fields of studio/legal. $extended: groups most hubs do not need, folded away while they are empty. --}}
@php
    $imprintValues = array_filter(get_defined_vars(), fn ($name): bool => str_starts_with((string) $name, 'imprint_'), ARRAY_FILTER_USE_KEY);
    $imprintValue = static fn (string $key): string => (string) ($imprintValues['imprint_' . $key] ?? '');
    $extended = [
        'name_extended' => ['legal_form' => 'legal_form_optional', 'represented_by' => 'represented_by_optional'],
        'register' => ['register_name' => 'register_type', 'register_court' => 'register_court', 'register_number' => 'register_number'],
        'supervisory' => [
            'supervisory_authority' => 'supervisory_authority', 'chamber' => 'chamber', 'professional_title' => 'professional_title',
            'professional_state' => 'professional_state', 'professional_rules' => 'professional_rules',
        ],
        'tax_company' => ['business_id' => 'business_id', 'liquidation_notice' => 'liquidation'],
        'additional' => ['additional_text' => 'additional_text'],
    ];
    $extendedRows = ['supervisory_authority' => 3, 'professional_rules' => 3, 'additional_text' => 5];
    $extendedOpen = collect($extended)->flatMap(fn (array $fields): array => array_keys($fields))
        ->contains(fn (string $key): bool => $imprintValue($key) !== '' || $errors->has('imprint_' . $key));
@endphp

<div class="alert alert-warning">
  <i class="bi bi-exclamation-triangle" aria-hidden="true"></i>
  <div>
    <strong>{{ __('messages.imprint.editor.notice_title') }}</strong> {{ __('messages.imprint.editor.notice_intro') }}
    <a href="https://www.leipzig.ihk.de/mb-02-101-pflichtangaben-im-internet-die-impressumspflicht/" target="_blank" rel="noopener noreferrer">{{ __('messages.imprint.editor.notice_link_text') }}</a>.
    {{ __('messages.imprint.editor.notice_line1') }}
    {{ __('messages.imprint.editor.notice_line2') }}
  </div>
</div>

<div class="wv-settings">
  <x-setting id="imprint_enabled" name="imprint_enabled" :checked="(bool) old('imprint_enabled', $imprintEnabled ?? true)"
             :title="__('messages.imprint.editor.toggle.label')" :note="__('messages.imprint.editor.toggle.warning')" />
</div>

<x-field :label="__('messages.imprint.editor.label.company_name')" for="imprint_name" :hint="__('messages.imprint.editor.hint.company_name_required')" :error="$errors->first('imprint_name')">
  <input type="text" name="imprint_name" id="imprint_name" value="{{ $imprintValue('name') }}" class="form-control" aria-describedby="imprint_name-hint" required>
</x-field>

<fieldset class="wv-fieldset wv-fields">
  <legend>{{ __('messages.imprint.editor.card.address') }}</legend>
  <x-field :label="__('messages.Street')" for="imprint_street" :error="$errors->first('imprint_street')">
    <input type="text" name="imprint_street" id="imprint_street" value="{{ $imprintValue('street') }}" class="form-control" required>
  </x-field>
  <div class="wv-field-grid is-narrow-first">
    <x-field :label="__('messages.Zip/Postal Code')" for="imprint_postal_code" :error="$errors->first('imprint_postal_code')">
      <input type="text" name="imprint_postal_code" id="imprint_postal_code" value="{{ $imprintValue('postal_code') }}" class="form-control" required>
    </x-field>
    <x-field :label="__('messages.City')" for="imprint_city" :error="$errors->first('imprint_city')">
      <input type="text" name="imprint_city" id="imprint_city" value="{{ $imprintValue('city') }}" class="form-control" required>
    </x-field>
  </div>
  <x-field :label="__('messages.Country')" for="imprint_country" :error="$errors->first('imprint_country')">
    <input type="text" name="imprint_country" id="imprint_country" value="{{ $imprintValue('country') }}" class="form-control" required>
  </x-field>
</fieldset>

<fieldset class="wv-fieldset wv-fields" aria-describedby="imprint-contact-note">
  <legend>{{ __('messages.imprint.editor.card.contact') }}</legend>
  <p id="imprint-contact-note">{{ __('messages.imprint.editor.hint.contact_minimum_two') }}</p>
  <div class="wv-field-grid">
    <x-field :label="__('messages.Email')" for="imprint_email" :error="$errors->first('imprint_email')">
      <input type="email" name="imprint_email" id="imprint_email" value="{{ $imprintValue('email') }}" class="form-control" required>
    </x-field>
    <x-field :label="__('messages.imprint.editor.label.phone_optional')" for="imprint_phone" :error="$errors->first('imprint_phone')">
      <input type="text" name="imprint_phone" id="imprint_phone" value="{{ $imprintValue('phone') }}" class="form-control">
    </x-field>
  </div>
  <x-setting id="imprint_contact_form_enabled" name="imprint_contact_form_enabled" :checked="(bool) old('imprint_contact_form_enabled', $imprint_contact_form_enabled ?? false)"
             :title="__('messages.imprint.editor.label.enable_imprint_contact_form')" :note="__('messages.imprint.editor.hint.contact_form_note')" />
</fieldset>

<fieldset class="wv-fieldset">
  <legend>{{ __('messages.imprint.editor.card.vat') }}</legend>
  <x-field :label="__('messages.imprint.editor.label.vat_optional')" for="imprint_vat_id" :error="$errors->first('imprint_vat_id')">
    <input type="text" name="imprint_vat_id" id="imprint_vat_id" value="{{ $imprintValue('vat_id') }}" class="form-control">
  </x-field>
</fieldset>

<details class="wv-more wv-fieldset" id="imprint-advanced-fields" @if ($extendedOpen) open @endif>
  <summary>{{ __('messages.imprint.editor.section.advanced') }}</summary>
  <div class="wv-fields">
    @foreach ($extended as $group => $fields)
      <fieldset class="wv-fieldset wv-fields">
        <legend>{{ __('messages.imprint.editor.card.' . $group) }}</legend>
        @foreach ($fields as $key => $label)
          <x-field :label="__('messages.imprint.editor.label.' . $label)" for="imprint_{{ $key }}" :error="$errors->first('imprint_' . $key)">
            @if (isset($extendedRows[$key]))
              <textarea name="imprint_{{ $key }}" id="imprint_{{ $key }}" class="form-control" rows="{{ $extendedRows[$key] }}">{{ $imprintValue($key) }}</textarea>
            @else
              <input type="text" name="imprint_{{ $key }}" id="imprint_{{ $key }}" value="{{ $imprintValue($key) }}" class="form-control"@if ($key === 'register_name') placeholder="{{ __('messages.imprint.editor.placeholder.register_type') }}"@endif>
            @endif
          </x-field>
        @endforeach
      </fieldset>
    @endforeach
  </div>
</details>
