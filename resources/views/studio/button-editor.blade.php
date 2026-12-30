@if((bool) config('app.enable_button_editor', true))
@extends('layouts.sidebar')


@push('sidebar-stylesheets')
<script src="{{ asset('assets/external-dependencies/fontawesome.js') }}" defer></script>
@endpush

@section('content')
@php
    $initialCss = (!is_string($custom_css) || strtolower($custom_css) === 'null') ? '' : $custom_css;
    $defaultBackground = '#079aa2';
    $accentTextColor = strtoupper($accentButtonTextColor ?? '#FFFFFF');
    $templateLabel = $activeTemplateLabel ?? __('messages.Template');
    $buttonsAllowed = !empty($templateAllowsCustomButtons);
    $textAccentAllowed = !empty($templateAllowsTextAccent);
    $templateButton = $lockedAppearance?->button;
    if ($templateButton) {
        $isOutline = $templateButton['width'] !== '0px';
        $initialCss = sprintf(
            'color: %s; background-color: %s; border-style: solid; border-width: %s; border-color: %s; border-radius: %s;',
            $templateButton['label'],
            $isOutline ? 'transparent' : $templateButton['background'],
            $templateButton['width'],
            $templateButton['line'],
            $templateButton['radius'],
        );
    }

    $previewIcon = is_string($custom_icon ?? null) ? trim((string) $custom_icon) : '';
    $previewIcon = [
        'fa-newspaper-o' => 'fa-newspaper',
        'fa-file-text-o' => 'fa-file-lines',
        'fa-lightbulb-o' => 'fa-lightbulb',
    ][strtolower($previewIcon)] ?? $previewIcon;
    $isWebsiteButton = (int) $buttonId === 2;
    if ($isWebsiteButton && $previewIcon === 'fa-external-link') {
        $previewIcon = '';
    }
    $previewIconClass = match (true) {
        preg_match('/^bi-[a-z0-9-]+$/i', $previewIcon) === 1 => 'bi ' . $previewIcon,
        preg_match('/^fa-[a-z0-9-]+$/i', $previewIcon) === 1 => 'fa ' . $previewIcon,
        default => $isWebsiteButton ? 'fa fa-link' : 'fa fa-external-link',
    };
@endphp

<div class="wv-page">
  <div class="wv-page-head">
    <h1>{{ __('messages.Button Editor') }}</h1>
  </div>
  <x-feedback />

  @if ($buttonsAllowed)
  <form class="wv-button-editor" action="{{ hubRoute('editCSS', (is_numeric($id ?? null) && (int) $id > 0) ? ['id' => (int) $id] : []) }}" method="post" id="button-style-form"
        data-default-background="{{ $defaultBackground }}" data-accent-text-color="{{ $accentTextColor }}">
    @csrf
    <input type="hidden" id="custom-css-input" name="custom_css" value="{{ $initialCss }}">
  @else
  <div class="wv-button-editor">
  @endif

    <div class="wv-button-editor-intro">
      @if ($buttonsAllowed)
        <p>{{ __('messages.Custom Button') }} - {{ __('messages.be.global_style_note') }}</p>
        <div class="alert alert-info">
          <i class="bi bi-info-circle" aria-hidden="true"></i>
          <div>{{ __('messages.be.template_button_defaults_hint', ['template' => $templateLabel]) }}</div>
        </div>
      @else
        <div class="alert">
          <i class="bi bi-palette" aria-hidden="true"></i>
          <div>
            <strong>{{ __('messages.page.fixed_colors') }}</strong>
            <p>{{ __('messages.be.template_button_locked_hint', ['template' => $templateLabel]) }}</p>
            <a href="{{ route('showTheme') }}">{{ __('messages.be.template_change_link') }}</a>
          </div>
        </div>
      @endif
    </div>

    <section class="wv-button-preview" aria-labelledby="button-preview-title">
      <h2 id="button-preview-title">{{ rtrim(trim(__('messages.Preview')), ':') }}</h2>
      <div class="wv-button-stage"@if ($lockedAppearance) style="background: {{ $lockedAppearance->tones[0] }};"@endif>
        <a id="button-preview" style="{{ $initialCss }}">
          @if ($previewIcon !== 'ls-hidden-icon')
            <i class="{{ $previewIconClass }}" aria-hidden="true"></i>
          @endif
          <span>{{ __('messages.be.preview_title') }}</span>
        </a>
      </div>
    </section>

    @if ($buttonsAllowed)
    <div class="card">
      <section class="card-body wv-fields" aria-labelledby="be-text">
        <h2 id="be-text">{{ __('messages.be.text_color') }}</h2>
        <p class="wv-card-note">{{ __('messages.be.text_color_hint') }}</p>
        @if ($textAccentAllowed)
          <x-setting id="button-text-color-override" name="button_text_color_override" :title="__('messages.be.text_color_override')" :checked="!empty($overridesButtonTextColor)" />
          <p class="wv-card-note" id="button-text-color-follow-hint">
            {{ __('messages.be.text_color_follows_accent') }}
            <span class="wv-swatch-text"><span class="wv-swatch" style="background-color: {{ $accentTextColor }};" aria-hidden="true"></span>{{ $accentTextColor }}</span>.
            <a href="{{ route('showTheme') }}">{{ __('messages.be.text_color_follows_accent_link') }}</a>
          </p>
        @endif
        <div class="wv-fields" id="button-text-color-custom-controls">
          <x-segments id="text-color-mode" name="text-color-mode" :label="__('messages.be.button_text_color_mode')"
                      :options="['white' => __('messages.be.white'), 'black' => __('messages.be.black'), 'custom' => __('messages.be.custom')]" />
          <div id="text-color-custom-row"><x-color-field id="text-color-input" :label="__('messages.page.custom_color')" /></div>
        </div>
      </section>

      <section class="card-body wv-fields" aria-labelledby="be-background">
        <h2 id="be-background">{{ ucfirst(__('messages.background')) }}</h2>
        <div class="wv-setting">
          <div class="wv-setting-text"><label for="background-transparent">{{ __('messages.Transparent') }}</label></div>
          <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" id="background-transparent"></div>
        </div>
        <x-color-field id="background-color-input" :label="__('messages.be.background_color')" :value="$defaultBackground" />
      </section>

      <section class="card-body wv-fields" aria-labelledby="be-gradient">
        <div class="wv-section-switch">
          <h2 id="be-gradient"><label for="gradient-toggle">{{ __('messages.be.gradient') }}</label></h2>
          <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" id="gradient-toggle"></div>
        </div>
        <div class="wv-fields" id="gradient-controls">
          <div class="wv-gradient-bar" id="gradient-bar"></div>
          <div class="wv-field-grid">
            <x-color-field id="gradient-color-one" :label="__('messages.be.color_1')" :value="$defaultBackground" />
            <x-range-field id="gradient-stop-one" :label="__('messages.be.position')" :value="0" />
            <x-color-field id="gradient-color-two" :label="__('messages.be.color_2')" value="#302b63" />
            <x-range-field id="gradient-stop-two" :label="__('messages.be.position')" :value="100" />
          </div>
          <div class="wv-setting">
            <div class="wv-setting-text"><label for="toggle-third-stop">{{ __('messages.be.add_color_3') }}</label></div>
            <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" id="toggle-third-stop"></div>
          </div>
          <div class="wv-field-grid" id="gradient-third-controls">
            <x-color-field id="gradient-color-three" :label="__('messages.be.color_3')" value="#ffffff" disabled />
            <x-range-field id="gradient-stop-three" :label="__('messages.be.position')" :value="50" disabled />
          </div>
          <div role="group" aria-labelledby="gradient-direction-label">
            <span class="form-label" id="gradient-direction-label">{{ __('messages.Direction') }}</span>
            <div class="wv-directions">
              @foreach (['to right', 'to left', 'to bottom', 'to top', 'to bottom right', 'to bottom left', 'to top right', 'to top left'] as $direction)
                <button type="button" class="btn btn-outline-secondary btn-icon gradient-direction" data-direction="{{ $direction }}" aria-label="{{ __('messages.be.direction.' . str_replace(' ', '_', $direction)) }}" aria-pressed="false">
                  <i class="bi bi-arrow-{{ str_replace([' ', 'bottom', 'top'], ['-', 'down', 'up'], substr($direction, 3)) }}" aria-hidden="true"></i>
                </button>
              @endforeach
            </div>
          </div>
        </div>
      </section>

      <section class="card-body wv-fields" aria-labelledby="be-border">
        <h2 id="be-border">{{ __('messages.be.border') }}</h2>
        <div class="wv-setting">
          <div class="wv-setting-text"><label for="border-toggle">{{ __('messages.be.enable_border') }}</label></div>
          <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" id="border-toggle"></div>
        </div>
        <div class="wv-field-grid">
          <x-range-field id="border-width" :label="__('messages.be.thickness')" :value="0" :max="10" unit="px" />
          <x-range-field id="border-radius" :label="__('messages.be.radius')" :value="8" :max="50" unit="px" />
        </div>
      </section>

      <div class="card-footer wv-form-actions">
        <button type="submit" class="btn btn-primary" id="save-button">{{ __('messages.Save') }}</button>
        <button type="button" class="btn btn-outline-danger" id="reset-style">{{ __('messages.Reset to default') }}</button>
      </div>
    </div>
  </form>
  @else
  </div>
  @endif
</div>
@endsection

@if (!empty($templateAllowsCustomButtons))
@push('sidebar-scripts')
@foreach (['assets/js/color-fields.js', 'assets/js/button-editor.js'] as $script)
<script src="{{ asset($script) }}?v={{ filemtime(base_path($script)) }}"></script>
@endforeach
@endpush
@endif
@endif
