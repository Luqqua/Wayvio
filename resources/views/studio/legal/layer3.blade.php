{{-- Who looks after the part about embedded services --}}
@php
    $layer3Text = static fn (string $key): string => (string) __('messages.legal.privacy.layer3.' . $key, [], $privacyLocale ?? app()->getLocale());
    $embedMode = old('privacy_embed_mode', (string) ($privacyLayerModel['layer3']['embed_mode'] ?? 'auto'));
@endphp

<fieldset class="card" aria-labelledby="privacy-embed-title" aria-describedby="privacy-embed-note">
  <div class="card-header"><h3 class="card-title" id="privacy-embed-title">{{ $layer3Text('title') }}</h3></div>
  <div class="card-body wv-fields">
    <p class="wv-card-note" id="privacy-embed-note">{{ $layer3Text('description') }}</p>
    <div class="wv-checks">
      @foreach (['auto', 'self'] as $option)
        <div class="form-check">
          <input class="form-check-input" type="radio" name="privacy_embed_mode" id="privacy_embed_mode_{{ $option }}" value="{{ $option }}" @checked($embedMode === $option)>
          <label class="form-check-label" for="privacy_embed_mode_{{ $option }}">{{ $layer3Text('option.' . $option) }}</label>
        </div>
      @endforeach
    </div>
  </div>
</fieldset>
