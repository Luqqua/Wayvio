@extends('layouts.sidebar')

@section('content')
@php
    $metaEditLocked = !($canCustomize ?? false);
    $metaRequiredTierLabel = (string) ($requiredTierLabel ?? 'Pro');
    $metaValue = static fn (string $key): string => (string) old($key, $formValues[$key] ?? '');
    $faviconUrl = userFaviconExists($user->id) ? userFaviconUrl($user->id) : null;
@endphp

<div class="wv-page">
  <div class="wv-page-head">
    <div>
      <h1>{{ __('Meta tags') }}</h1>
      <p class="wv-page-note">{{ __('Override SEO and social meta for your page.') }}</p>
    </div>
  </div>

  <div class="wv-sections">
    @if ($metaEditLocked)
      <div>
        <x-locked :tier="$metaRequiredTierLabel" />
        @if ($hasStoredOverrides ?? false)
          <p class="wv-page-note">{{ __('Saved Pro meta values remain stored internally and are published again only after an upgrade.') }}</p>
        @endif
      </div>
    @endif
    <x-feedback />

    <form class="wv-sections" id="meta-save-form" method="POST" action="{{ hubRoute('meta.save') }}">
      @csrf
      <x-section id="meta-seo" :title="__('SEO basics')">
        <div class="card">
          <div class="card-body wv-fields">
            <x-field :label="__('Page title')" for="meta-title" :hint="__('Leave blank to use the default pattern.')" :error="$errors->first('title')">
              <input type="text" id="meta-title" name="title" class="form-control" maxlength="150" value="{{ $metaValue('title') }}" placeholder="{{ $defaults['title'] }}" aria-describedby="meta-title-hint" @disabled($metaEditLocked)>
            </x-field>
            <x-field :label="__('Description')" for="meta-description" :error="$errors->first('description')">
              <textarea id="meta-description" name="description" class="form-control" rows="3" maxlength="300" placeholder="{{ $defaults['description'] }}" @disabled($metaEditLocked)>{{ $metaValue('description') }}</textarea>
            </x-field>
            <x-field :label="__('SEO keywords')" for="meta-keywords" :hint="__('Comma-separated keywords.')" :error="$errors->first('keywords')">
              <input type="text" id="meta-keywords" name="keywords" class="form-control" maxlength="300" value="{{ $metaValue('keywords') }}" placeholder="{{ $defaults['keywords'] }}" aria-describedby="meta-keywords-hint" @disabled($metaEditLocked)>
            </x-field>
          </div>
        </div>
      </x-section>

      <x-section id="meta-social" :title="__('Social sharing')">
        <div class="card">
          <div class="card-body wv-fields">
            <x-field :label="__('Open Graph title')" for="meta-og-title" :hint="__('If empty, uses page title.')" :error="$errors->first('og_title')">
              <input type="text" id="meta-og-title" name="og_title" class="form-control" maxlength="150" value="{{ $metaValue('og_title') }}" placeholder="{{ $defaults['title'] }}" aria-describedby="meta-og-title-hint" @disabled($metaEditLocked)>
            </x-field>
            <x-field :label="__('Open Graph description')" for="meta-og-description" :hint="__('If empty, uses description.')" :error="$errors->first('og_description')">
              <input type="text" id="meta-og-description" name="og_description" class="form-control" maxlength="300" value="{{ $metaValue('og_description') }}" placeholder="{{ $defaults['description'] }}" aria-describedby="meta-og-description-hint" @disabled($metaEditLocked)>
            </x-field>
            <div class="wv-field-grid">
              <x-field :label="__('Twitter card type')" for="meta-twitter-card" :error="$errors->first('twitter_card')">
                <select id="meta-twitter-card" name="twitter_card" class="form-select" @disabled($metaEditLocked)>
                  <option value="">{{ __('Default') }} ({{ $defaults['twitter_card'] }})</option>
                  @foreach (['summary', 'summary_large_image'] as $option)
                    <option value="{{ $option }}" @selected($metaValue('twitter_card') === $option)>{{ $option }}</option>
                  @endforeach
                </select>
              </x-field>
              <x-field :label="__('OG locale')" for="meta-og-locale" :error="$errors->first('og_locale')">
                <input type="text" id="meta-og-locale" name="og_locale" class="form-control" maxlength="20" value="{{ $metaValue('og_locale') }}" placeholder="{{ $defaults['og_locale'] }}" @disabled($metaEditLocked)>
              </x-field>
            </div>
          </div>
        </div>
      </x-section>

      <x-section id="meta-crawling" :title="__('Crawling & canonical')">
        <div class="card">
          <div class="card-body wv-fields">
            <x-field :label="__('Robots')" for="meta-robots" :error="$errors->first('robots')">
              <select id="meta-robots" name="robots" class="form-select" @disabled($metaEditLocked)>
                <option value="">{{ __('Default') }} ({{ $defaults['robots'] }})</option>
                @foreach (['index,follow', 'noindex,follow', 'index,nofollow', 'noindex,nofollow'] as $option)
                  <option value="{{ $option }}" @selected($metaValue('robots') === $option)>{{ $option }}</option>
                @endforeach
              </select>
            </x-field>
            <x-field :label="__('Canonical URL')" for="meta-canonical" :error="$errors->first('canonical_url')"
                     :hint="$metaEditLocked ? __('Currently published canonical URL. Upgrade to change it.') : __('Leave unchanged to use the automatic page URL, or set a custom canonical URL.')">
              <x-quiet-input id="meta-canonical" name="canonical_url" maxlength="255" inputmode="url" aria-describedby="meta-canonical-hint"
                             :value="old('canonical_url', $formValues['canonical_url'] ?? ($defaultCanonicalUrl ?? ''))"
                             :placeholder="$defaultCanonicalUrl ?? 'https://example.com/username'" :disabled="$metaEditLocked" />
            </x-field>
          </div>
        </div>
      </x-section>

      @unless ($metaEditLocked)
        <div class="wv-section-end">
          <button type="submit" class="btn btn-primary">{{ __('Save meta tags') }}</button>
          <p class="wv-card-note">{{ __('Clear a field to fall back to defaults.') }}</p>
        </div>
      @endunless
    </form>

    <x-section id="meta-favicon" :title="__('Favicon')" :note="$metaEditLocked ? __('Available from :tier.', ['tier' => $metaRequiredTierLabel]) : null">
      @unless ($metaEditLocked)
        <div class="card">
          <div class="card-body wv-fields">
            <div class="wv-media-row" id="favicon-current-preview">
              @if ($faviconUrl)
                <img class="wv-favicon" src="{{ $faviconUrl }}" alt="{{ __('Favicon') }}" width="48" height="48">
                <p class="wv-card-note">{{ __('Custom favicon is active.') }}</p>
                <button type="submit" form="delete-favicon-form" class="btn btn-outline-danger btn-sm">
                  <i class="bi bi-trash" aria-hidden="true"></i>{{ __('Remove') }}
                </button>
              @else
                <p class="wv-card-note">{{ __('No custom favicon uploaded yet.') }}</p>
              @endif
            </div>
            <form class="wv-fields" id="favicon-upload-form" action="{{ hubRoute('meta.favicon.save') }}" method="POST" enctype="multipart/form-data">
              @csrf
              @if (request()->query('edit_user'))
                <input type="hidden" name="edit_user" value="{{ request()->query('edit_user') }}">
              @endif
              <x-field :label="__('Upload favicon')" for="favicon-file-input" :error="$errors->first('favicon')" :hint="__('PNG, JPG or WebP · max :mb MB · max 256×256 px', ['mb' => uploadLimitMb('favicon')])">
                <input type="file" name="favicon" id="favicon-file-input" class="form-control" accept="image/png,image/jpeg,image/webp" aria-describedby="favicon-file-input-hint" data-wv-file-preview="favicon-preview" {{ uploadLimitAttributes('favicon', __('Favicon')) }}>
                <div class="wv-file-preview" id="favicon-preview" data-alt="{{ __('Preview') }}" hidden><span></span></div>
              </x-field>
              <div class="wv-form-actions">
                <button type="submit" class="btn btn-outline-secondary">{{ __('Upload favicon') }}</button>
              </div>
            </form>
            @if ($faviconUrl)
              <form id="delete-favicon-form" method="POST" action="{{ hubRoute('meta.favicon.delete') }}" hidden>
                @csrf
                @method('DELETE')
                @if (request()->query('edit_user'))
                  <input type="hidden" name="edit_user" value="{{ request()->query('edit_user') }}">
                @endif
              </form>
            @endif
          </div>
        </div>
      @endunless
    </x-section>
  </div>
</div>
@endsection

@push('sidebar-scripts')
<script src="{{ asset('assets/js/file-preview.js') }}?v={{ filemtime(base_path('assets/js/file-preview.js')) }}"></script>
@endpush
