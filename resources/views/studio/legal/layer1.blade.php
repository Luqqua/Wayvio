{{-- Section 1 of the privacy notice: each value comes from the imprint or is an own one --}}
@php
    $layer1 = (array) ($privacyLayerModel['layer1'] ?? []);
    $layer1Sync = (array) ($privacyLayerModel['layer1_sync'] ?? []);
    $layer1ImprintDefaults = (array) ($privacyLayerModel['layer1_imprint_defaults'] ?? []);
    $layer1Text = static fn (string $key): string => (string) __('messages.legal.privacy.layer1.' . $key, [], $privacyLocale ?? app()->getLocale());
    $syncedFields = [
        ['key' => 'controller_name', 'label' => 'controller_name', 'required' => true],
        ['key' => 'street', 'label' => 'street'],
        ['key' => 'postal_code', 'label' => 'postal_code', 'half' => true],
        ['key' => 'city', 'label' => 'city', 'half' => true],
        ['key' => 'country', 'label' => 'country', 'default' => 'Deutschland'],
        ['key' => 'email', 'label' => 'email', 'type' => 'email', 'required' => true, 'half' => true],
        ['key' => 'phone', 'label' => 'phone_optional', 'half' => true],
    ];
@endphp

<div class="card" id="privacy-layer1">
  <div class="card-header"><h3 class="card-title">{{ $layer1Text('title') }}</h3></div>
  <div class="card-body wv-fields">
    <div>
      <p class="wv-card-note">{{ $layer1Text('description') }}</p>
      <p class="wv-card-note">{{ $layer1Text('sync_description') }}</p>
    </div>

    <div class="wv-sync-grid">
      @foreach ($syncedFields as $field)
        @php
            $key = $field['key'];
            $id = 'privacy_' . $key;
            $synced = (bool) old('privacy_sync_' . $key, $layer1Sync[$key] ?? false);
            $label = $layer1Text('label.' . $field['label']);
        @endphp
        <div class="wv-sync{{ ($field['half'] ?? false) ? ' is-half' : '' }}">
          <x-field :label="$label" :for="$id" :limit="$layer1Text($synced ? 'source.imprint' : 'source.custom')" :error="$errors->first($key)">
            <input type="{{ $field['type'] ?? 'text' }}" class="form-control" id="{{ $id }}" name="{{ $id }}" value="{{ old($id, (string) ($layer1[$key] ?? ($field['default'] ?? ''))) }}"
                   aria-describedby="{{ $id }}-limit" autocomplete="off" data-lpignore="true" data-1p-ignore="true" data-autofill-allow="true"
                   @if ($field['required'] ?? false) data-required-when-own @endif @if ($synced) readonly @endif>
          </x-field>
          <input type="hidden" name="privacy_sync_{{ $key }}" value="0">
          <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" role="switch" id="privacy_sync_{{ $key }}" name="privacy_sync_{{ $key }}" value="1"
                   data-wv-sync="{{ $id }}" data-source-value="{{ (string) ($layer1ImprintDefaults[$key] ?? '') }}"
                   aria-label="{{ $layer1Text('sync_from_imprint') }}: {{ rtrim($label, ' *') }}" @checked($synced)>
            <label class="form-check-label" for="privacy_sync_{{ $key }}">{{ $layer1Text('sync_from_imprint') }}</label>
          </div>
        </div>
      @endforeach
    </div>

    <div class="wv-field-grid">
      @foreach (['dpo_name', 'dpo_contact'] as $key)
        <x-field :label="$layer1Text('label.' . $key . '_optional')" for="privacy_{{ $key }}" :error="$errors->first($key)">
          <input type="text" class="form-control" id="privacy_{{ $key }}" name="privacy_{{ $key }}" value="{{ old('privacy_' . $key, (string) ($layer1[$key] ?? '')) }}">
        </x-field>
      @endforeach
    </div>
  </div>
</div>
