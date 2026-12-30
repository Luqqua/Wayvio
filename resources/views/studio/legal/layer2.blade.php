{{-- The editable text of the privacy notice, from section 2 on --}}
@php
    $layer2Text = static fn (string $key): string => (string) __('messages.legal.privacy.layer2.' . $key, [], $privacyLocale ?? app()->getLocale());
@endphp

<div class="card">
  <div class="card-header"><h3 class="card-title">{{ $layer2Text('title') }}</h3></div>
  <div class="card-body wv-fields">
    <div>
      <p class="wv-card-note">{{ $layer2Text('description') }}</p>
      <p class="wv-card-note">
        <strong>{{ $layer2Text('notice_title') }}</strong> {{ $layer2Text('notice_text') }}
        <a href="{{ url()->full() }}#privacy-layer1">{{ $layer2Text('notice_cta') }}</a>
      </p>
    </div>
    <x-field :label="$layer2Text('label.privacy_text_section2')" for="privacy_user_text" :error="$errors->first('privacy_user_text')">
      <textarea class="form-control" id="privacy_user_text" name="privacy_user_text" rows="14">{{ old('privacy_user_text', (string) ($privacyEditableText ?? ($privacyLayerModel['layer2']['user_privacy_text'] ?? ''))) }}</textarea>
    </x-field>
    <div>
      <button type="submit" name="layer2_action" value="regenerate" class="btn btn-outline-secondary" aria-describedby="privacy-regenerate-hint">{{ $layer2Text('action.regenerate') }}</button>
      <div class="form-text" id="privacy-regenerate-hint">{{ $layer2Text('locale_hint') }}</div>
    </div>
  </div>
</div>
