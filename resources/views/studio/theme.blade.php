<?php use App\Models\UserData; ?>
@extends('layouts.sidebar')

@section('content')
@php
    $page = $pages->first();
    $settingsUserId = app(\App\Services\Agency\AgencyHubContext::class)->editingUserId(auth()->user(), request());
    $setting = static function (string $key, mixed $default = null) use ($settingsUserId): mixed {
        $value = UserData::getData($settingsUserId, $key);

        return $value === null || $value === 'null' ? $default : $value;
    };

    $backgroundImageLocked = !($canUseBackgroundImage ?? false);
    $backgroundPath = userBackgroundMediaPath($settingsUserId);
    $hasBackgroundImage = $backgroundPath !== null;
    $noPreviewUrl = url('/assets/wayvio/images/themes/no-preview.png');
    $uploadLimit = config('media.upload_limits.background', ['max_kb' => 5120, 'max_width' => 3000, 'max_height' => 2000]);
    $uploadLimitNotice = __('messages.upload.limit.notice', [
        'size' => (int) ceil(max(1, (int) ($uploadLimit['max_kb'] ?? 5120)) / 1024),
        'width' => max(1, (int) ($uploadLimit['max_width'] ?? 3000)),
        'height' => max(1, (int) ($uploadLimit['max_height'] ?? 2000)),
    ]);

    $backgroundMode = $setting('background_mode', $hasBackgroundImage ? 'image' : 'color');
    if ($backgroundMode === 'image' && !$hasBackgroundImage) {
        $backgroundMode = 'color';
    }
    $selectedMode = match (true) {
        $page->theme !== 'default' => 'template',
        $backgroundMode === 'image' => 'image',
        default => 'solid',
    };
    $backgroundColor = $setting('background_color', '#111827');
    $overlay = $setting('background_overlay', []);
    $overlayColor = is_array($overlay) && !empty($overlay['color']) ? $overlay['color'] : '#000000';
    $overlayOpacity = is_array($overlay) ? ($overlay['opacity'] ?? 0) : 0;

    $gradient = $setting('background_gradient', []);
    $gradient = is_array($gradient) ? $gradient : [];
    $gradientColors = app(\App\Services\Hubs\HubAppearanceService::class)->gradientColors($gradient, $backgroundColor);
    $gradientEnabled = !empty($gradient['enabled']) && count($gradientColors) > 1;

    $currentTheme = (string) ($page->theme ?: 'default');
    $templates = collect(templateCatalog()->selectableTemplates($currentTheme))->filter(fn ($template): bool => is_array($template))->keyBy('id');
    $currentTemplate = templateCatalog()->templateByTheme($currentTheme) ?? templateCatalog()->templateByTheme('default');
    $currentTemplateId = (string) ($currentTemplate['id'] ?? 'default');
    $storedVariantId = UserData::getData($settingsUserId, 'theme_variant_id');
    $currentVariant = templateCatalog()->variantForTemplateId($currentTemplateId, is_string($storedVariantId) ? $storedVariantId : null);
    $currentVariantId = (string) ($currentVariant['id'] ?? $currentTemplate['default_variant_id'] ?? 'default');

    $tierResolver = class_exists(\Modules\Tiers\Services\TierResolver::class) ? app(\Modules\Tiers\Services\TierResolver::class) : null;
    $userTier = class_exists(\Modules\Tiers\Services\SubscriptionManager::class) ? app(\Modules\Tiers\Services\SubscriptionManager::class)->getUserTier(auth()->user()) : null;
    $canChangeTextColor = in_array(auth()->user()->role, ['vip', 'admin'], true) || ($tierResolver && $userTier && (
        $tierResolver->featureEnabled($userTier, 'design.custom_colors') || $tierResolver->featureEnabled($userTier, 'design.link_styling')
    ));
    $textColorTierLabel = ucfirst((string) config('tiers.default_free_slug', 'free'));
    if ($tierResolver) {
        $requiredSlug = collect((array) config('tiers.order', ['free', 'basic', 'pro', 'agency']))->first(function ($slug) use ($tierResolver): bool {
            $designFeatures = (array) ($tierResolver->configForSlug((string) $slug)['features']['design'] ?? []);

            return !empty($designFeatures['custom_colors']) || !empty($designFeatures['link_styling']);
        });
        $textColorTierLabel = $tierResolver->displayName((string) ($requiredSlug ?: config('tiers.default_free_slug', 'free')));
    }
    $textColor = resolveUserTextColorSettings($settingsUserId);
    $textColorMode = $textColor['mode'] === 'template' && $selectedMode !== 'template' ? 'white' : $textColor['mode'];

    $modes = [
        'template' => ['bi-layout-text-window', __('messages.Template')],
        'image' => ['bi-image', __('messages.Background image')],
        'solid' => ['bi-droplet-half', __('messages.Solid color')],
    ];
    $designData = [
        'baseColor' => $backgroundColor,
        'gradient' => ['enabled' => $gradientEnabled, 'colors' => [$gradientColors[0], $gradientColors[1] ?? \App\Services\Hubs\HubAppearanceService::GRADIENT_BASE]],
        'overlay' => ['color' => $overlayColor, 'opacity' => (int) $overlayOpacity],
        'imageUrl' => $hasBackgroundImage ? (mediaPathUrl($backgroundPath) ?? $noPreviewUrl) : $noPreviewUrl,
        'imageLocked' => $backgroundImageLocked,
        'subscriptionUrl' => url('/dashboard/subscription'),
        'templateUrl' => hubRoute('editTheme'),
        'backgroundUrl' => hubRoute('themeBackground'),
        'textMode' => $textColorMode,
        'appliedTemplateId' => $currentTemplateId,
        'appliedVariantId' => $currentVariantId,
        'templates' => $templates->map(fn (array $template): array => [
            'id' => (string) $template['id'],
            'label' => (string) ($template['label'] ?? ''),
            'description' => ($template['description'] ?? '') === '' ? '' : __($template['description']),
            'previewUrl' => (string) ($template['preview_url'] ?? ''),
            'capabilities' => (array) ($template['capabilities'] ?? []),
            'busy' => (bool) ($template['busy'] ?? false),
            'defaultVariantId' => (string) ($template['default_variant_id'] ?? 'default'),
            'variants' => array_map(static fn ($variant): array => [
                'id' => (string) ($variant['id'] ?? ''),
                'label' => ($variant['label'] ?? '') === '' ? '' : __($variant['label']),
                'swatches' => array_values(array_filter((array) ($variant['swatches'] ?? []), static fn ($color): bool => is_string($color) && $color !== '')),
                'tones' => ($variant['tones'] ?? []) ?: $template['tones'],
                'design' => $variant['design_defaults'] ?? $template['design_defaults'],
            ], (array) ($template['variants'] ?? [])),
        ])->all(),
        'capabilityGroups' => [
            ['label' => __('messages.page.template_header_image'), 'keys' => ['header']],
            ['label' => __('messages.page.template_colors'), 'keys' => ['custom_buttons', 'text_accent']],
            ['label' => ucfirst(__('messages.background')), 'keys' => ['background_image', 'gradient', 'overlay']],
        ],
        'texts' => [
            'yes' => __('Yes'),
            'no' => __('No'),
            'noVariants' => __('No variants available.'),
            'needsDarker' => __('messages.page.text_accent_color_needs_darker'),
            'needsLighter' => __('messages.page.text_accent_color_needs_lighter'),
            'needsCalmerGradient' => __('messages.page.text_accent_color_needs_calmer_gradient'),
        ],
    ];
    $previewLabel = rtrim(trim(__('messages.Preview')), ':');
@endphp

<div class="wv-page">
  <div class="wv-page-head">
    <h1>{{ __('messages.Select a theme') }}</h1>
    <div class="wv-page-actions d-xl-none">
      <button type="button" class="btn btn-outline-secondary" data-wv-preview-open aria-haspopup="dialog">{{ $previewLabel }}</button>
    </div>
  </div>

  <div class="wv-with-preview">
    <div class="wv-with-preview-main">
      <x-feedback />

      @if (config('app.allow_custom_backgrounds'))
        <form class="wv-design" id="background-form" action="{{ hubRoute('themeBackground') }}" method="post" enctype="multipart/form-data">
          @csrf
          <input type="hidden" id="overlay-color-hidden" name="overlay_color" value="{{ $overlayColor }}">
          <input type="hidden" id="overlay-opacity-hidden" name="overlay_opacity" value="{{ $overlayOpacity }}">
          <input type="hidden" id="background-mode-hidden" name="background_mode" value="{{ $selectedMode === 'solid' ? 'color' : $selectedMode }}">
          <input type="hidden" name="template_background_mode" value="default">
          <input type="hidden" name="template_id" id="template-id-input" value="{{ $currentTemplateId }}">
          <input type="hidden" name="variant_id" id="template-variant-input" value="{{ $currentVariantId }}">

          <div class="card">
            <div class="card-body wv-fields">
              <fieldset class="wv-modes">
                <legend class="visually-hidden">{{ ucfirst(__('messages.background')) }}</legend>
                <div class="wv-choices is-list">
                  @foreach ($modes as $mode => [$icon, $label])
                    <label class="wv-choice wv-choice-icon" for="selected-mode-{{ $mode }}">
                      <input class="wv-choice-input" type="radio" id="selected-mode-{{ $mode }}" name="selected_mode" value="{{ $mode }}" @checked($selectedMode === $mode)>
                      <span class="wv-choice-body"><i class="bi {{ $icon }}" aria-hidden="true"></i><span class="wv-choice-title">{{ $label }}</span></span>
                    </label>
                  @endforeach
                </div>
              </fieldset>

              <div class="wv-mode">
                <div class="wv-mode-preview" id="mode-preview" role="img" aria-label="{{ $previewLabel }}">
                  <div id="mode-preview-media"></div>
                  <div id="mode-preview-overlay"></div>
                </div>

                <section class="wv-fields" id="template-mode" aria-labelledby="selected-template-name" @if ($selectedMode !== 'template') hidden @endif>
                  <div>
                    <p class="wv-card-note">{{ __('Selected template') }}</p>
                    <div class="wv-template-name">
                      <h2 id="selected-template-name">{{ $currentTemplate['label'] ?? __('Default') }}</h2>
                      <span class="wv-fixed" id="selected-template-fixed" hidden><i class="bi bi-palette" aria-hidden="true"></i>{{ __('messages.page.fixed_colors') }}</span>
                      <span role="status"><span class="wv-status is-warn" id="selected-template-unsaved" hidden>{{ __('messages.page.template_unsaved') }}</span></span>
                    </div>
                    <p class="wv-card-note" id="selected-template-description">{{ $designData['templates'][$currentTemplateId]['description'] ?? '' }}</p>
                  </div>
                  <div role="group" aria-labelledby="variant-title">
                    <span class="form-label" id="variant-title">{{ __('Variants (color changes only)') }}</span>
                    <div class="wv-variants" id="selected-template-variant-list"></div>
                  </div>
                  <div>
                    <span class="form-label" id="capability-title">{{ __('Individually customizable') }}</span>
                    <ul class="wv-capabilities" id="selected-template-capability-list" aria-labelledby="capability-title"></ul>
                  </div>
                  <div class="wv-form-actions">
                    <button type="button" class="btn btn-outline-secondary" id="template-dialog-open" aria-haspopup="dialog">{{ __('messages.Select theme') }}</button>
                  </div>
                </section>

                <section class="wv-fields" id="image-mode" aria-label="{{ __('messages.Background image') }}" @if ($selectedMode !== 'image') hidden @endif>
                  @if ($backgroundImageLocked)
                    <x-locked :tier="(string) ($backgroundImageRequiredTierLabel ?? 'Basic')" />
                  @endif
                  <x-field :label="__('messages.Background image')" for="background-image-input" :hint="$uploadLimitNotice . ' ' . __('messages.Image helper text')">
                    <input id="background-image-input" type="file" accept="image/jpeg,image/jpg,image/png,image/webp" class="form-control" name="image" aria-describedby="background-image-input-hint" {{ uploadLimitAttributes('background', __('messages.Background image')) }} {{ $backgroundImageLocked ? 'disabled' : '' }}>
                  </x-field>
                  @if ($hasBackgroundImage)
                    <div>
                      <button type="submit" form="remove-background-form" class="btn btn-outline-danger btn-sm" {{ $backgroundImageLocked ? 'disabled' : '' }}>
                        <i class="bi bi-trash" aria-hidden="true"></i>{{ __('messages.Remove background') }}
                      </button>
                    </div>
                  @endif
                  <fieldset class="wv-fieldset">
                    <legend>{{ __('messages.Transparent overlay') }}</legend>
                    <p>{{ __('messages.Overlay helper text') }}</p>
                    <div class="wv-fields">
                      <x-color-field id="overlay-color-image" name="overlay_color" :label="__('messages.Overlay color')" :value="$overlayColor" :disabled="$backgroundImageLocked" />
                      <x-range-field id="overlay-opacity-image" name="overlay_opacity" :label="__('messages.Overlay opacity')" :value="$overlayOpacity" :disabled="$backgroundImageLocked" />
                    </div>
                  </fieldset>
                  <div class="wv-fieldset">
                    <x-color-field id="background-color-image" name="background_color" :label="__('messages.iPhone edge color')" :value="$backgroundColor" :hint="__('messages.iPhone edge color helper')" :disabled="$backgroundImageLocked" />
                  </div>
                </section>

                <section class="wv-fields" id="background-editor" aria-label="{{ __('messages.Solid color') }}" @if ($selectedMode !== 'solid') hidden @endif>
                  <x-color-field id="background-color-editor" name="background_color" :label="__('messages.Solid background color')" :value="$backgroundColor" />
                  <x-setting id="gradient-enabled" name="gradient_enabled" :title="__('messages.Enable gradient')" :checked="$gradientEnabled" />
                  <div class="wv-field-grid" id="gradient-editor">
                    <x-color-field id="gradient-color-one" name="gradient_color_one" :label="__('messages.be.color_1')" :value="$gradientColors[0]" />
                    <x-color-field id="gradient-color-two" name="gradient_color_two" :label="__('messages.be.color_2')" :value="$gradientColors[1] ?? \App\Services\Hubs\HubAppearanceService::GRADIENT_BASE" />
                  </div>
                </section>
              </div>
            </div>
          </div>

          <section class="card" aria-labelledby="text-color-title">
            <div class="card-header"><h2 class="card-title" id="text-color-title">{{ __('messages.page.text_accent_color_title') }}</h2></div>
            <div class="card-body wv-fields">
              @if ($canChangeTextColor)
                <div class="wv-text-color" id="text-accent-controls">
                  <p class="wv-card-note">{{ __('messages.page.text_accent_color_description') }}</p>
                  <x-segments id="global-text-mode" name="global_text_color_mode" :label="__('messages.page.text_accent_color_mode_aria')" hide-label :value="$textColorMode"
                              :options="['template' => __('messages.page.text_accent_color_template'), 'white' => __('messages.be.white'), 'black' => __('messages.be.black'), 'custom' => __('messages.be.custom')]" />
                  <div id="global-text-custom-row">
                    <x-color-field id="global-text-color-custom" name="global_text_color_custom" :label="__('messages.page.custom_color')" :value="$textColor['custom_color'] ?? '#FFFFFF'" />
                  </div>
                  <div role="status">
                    <p class="wv-card-note" id="global-text-template-note">{{ __('messages.page.text_accent_color_template_note') }} <span class="wv-swatch-text" data-template-color="text"></span></p>
                    <div class="alert alert-warning" id="global-text-contrast" hidden>
                      <i class="bi bi-exclamation-triangle" aria-hidden="true"></i>
                      <div></div>
                    </div>
                  </div>
                </div>
                <div class="alert" id="text-accent-template-lock">
                  <i class="bi bi-palette" aria-hidden="true"></i>
                  <div>
                    <strong>{{ __('messages.page.fixed_colors') }}</strong>
                    <p>{{ __('messages.page.fixed_colors_hint') }}</p>
                    <ul class="wv-fixed-colors">
                      <li>{{ __('messages.page.fixed_colors_text') }} <span class="wv-swatch-text" data-template-color="text"></span></li>
                      <li>{{ __('messages.page.fixed_colors_buttons') }} <span class="wv-swatch-text" data-template-color="button"></span></li>
                    </ul>
                  </div>
                </div>
              @else
                <x-locked :tier="$textColorTierLabel" />
              @endif
              <p class="wv-card-note" id="text-accent-scope-hint">{{ __('messages.page.text_accent_color_scope_hint') }}</p>
            </div>
          </section>

          <div class="wv-form-actions" id="design-save-row"><button type="submit" class="btn btn-primary" id="design-save">{{ __('messages.Save') }}</button></div>
        </form>
      @endif

      @if ($hasBackgroundImage && !$backgroundImageLocked)
        <form id="remove-background-form" method="POST" action="{{ hubRoute('removeBackground') }}" hidden>
          @csrf
        </form>
      @endif
    </div>

    @include('layouts.hub-preview', ['previewSlug' => (string) $page->littlelink_name])
  </div>
</div>

<dialog class="wv-dialog wv-template-dialog" id="template-dialog" aria-labelledby="template-dialog-title">
  <div class="wv-dialog-head">
    <h2 id="template-dialog-title">{{ __('messages.Select theme') }}</h2>
    <button type="button" class="btn-close" data-template-dialog-close aria-label="{{ __('messages.Close') }}"></button>
  </div>
  <div class="wv-template-grid">
    @foreach ($templates as $template)
      <button type="button" class="wv-choice template-choice" data-template-id="{{ $template['id'] }}" aria-pressed="false">
        <span class="wv-choice-media"><img src="{{ $template['preview_url'] ?: $noPreviewUrl }}" alt="" loading="lazy" decoding="async" width="640" height="425" draggable="false"></span>
        <span class="wv-choice-body">
          <span class="wv-choice-title">{{ $template['label'] ?? $template['id'] }}</span>
          @unless ($template['capabilities']['text_accent'])
            <span class="wv-fixed"><i class="bi bi-palette" aria-hidden="true"></i>{{ __('messages.page.fixed_colors') }}</span>
          @endunless
        </span>
      </button>
    @endforeach
  </div>
  <div class="wv-dialog-foot">
    <p>{{ __('messages.page.template_dialog_hint') }}</p>
    <button type="button" class="btn btn-outline-secondary" data-template-dialog-close>{{ __('messages.Close') }}</button>
  </div>
</dialog>
<script type="application/json" id="design-data">@json($designData)</script>
@endsection

@push('sidebar-scripts')
@foreach (['assets/js/color-fields.js', 'assets/js/design-editor.js'] as $script)
<script src="{{ asset($script) }}?v={{ filemtime(base_path($script)) }}"></script>
@endforeach
@endpush
