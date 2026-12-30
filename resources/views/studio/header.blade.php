<?php use App\Models\UserData; ?>
@extends('layouts.sidebar')

@section('content')
@php
    $page = $pages->first();
    $headerEditLocked = !($canEditHeader ?? false);

    $uploadLimitNotice = static function (string $type, int $fallbackKb, int $fallbackWidth): string {
        $limit = config('media.upload_limits.' . $type, ['max_kb' => $fallbackKb, 'max_width' => $fallbackWidth, 'max_height' => 1200]);

        return __('messages.upload.limit.notice', [
            'size' => (int) ceil(max(1, (int) ($limit['max_kb'] ?? $fallbackKb)) / 1024),
            'width' => max(1, (int) ($limit['max_width'] ?? $fallbackWidth)),
            'height' => max(1, (int) ($limit['max_height'] ?? 1200)),
        ]);
    };

    $settingsUserId = app(\App\Services\Agency\AgencyHubContext::class)->editingUserId(auth()->user(), request());
    $showProfileImage = !in_array(UserData::getData($settingsUserId, 'show_profile_image'), [false, 'false', 0, '0'], true);
    $rawProfileHeaderLayout = UserData::getData($settingsUserId, 'profile_header_layout');
    $profileHeaderLayout = is_string($rawProfileHeaderLayout) ? strtolower(trim($rawProfileHeaderLayout)) : 'standard';
    if (!in_array($profileHeaderLayout, ['standard', 'business', 'business_header_focus_description'], true)) {
        $profileHeaderLayout = 'standard';
    }
    $heroOnlyLayoutActive = $profileHeaderLayout !== 'standard';
    $currentTheme = trim((string) $page->theme) !== '' ? trim((string) $page->theme) : 'default';
    $profileLayoutSwitcherEnabled = templateCapability($currentTheme, 'profile_layout_switcher', true);

    $pageSettings = [
        'checkmark' => UserData::getData($settingsUserId, 'checkmark') == true,
        'sharebtn' => UserData::getData($settingsUserId, 'disable-sharebtn') != 'true',
        'tablinks' => UserData::getData($settingsUserId, 'links-new-tab') != false,
        'hide_credit' => in_array(UserData::getData($settingsUserId, 'hide_credit'), [true, 1, '1', 'true', 'on', 'yes'], true),
    ];

    $hasLogo = userAvatarExists($settingsUserId);
    $defaultLogo = findFile('avatar');
    $logoUrl = match (true) {
        $hasLogo => userAvatarUrl($settingsUserId),
        file_exists(base_path('assets/wayvio/images/') . $defaultLogo) => url('assets/wayvio/images/' . $defaultLogo),
        default => asset('assets/wayvio/images/logo.svg'),
    };

    $showHero = $headerSettings['hero_enabled'] ?? false;
    $showHeader = !$heroOnlyLayoutActive && !$showHero && ($headerSettings['enabled'] ?? false);
    $headerPath = $headerSettings['path'] ?? null;
    $headerUrl = is_string($headerPath) && mediaPathExists($headerPath) ? mediaPathUrl($headerPath) : null;
@endphp

<div class="wv-page">
  <div class="wv-page-head">
    <h1>{{ __('Sidebar: Header') }}</h1>
    <div class="wv-page-actions d-xl-none">
      <button type="button" class="btn btn-outline-secondary" data-wv-preview-open aria-haspopup="dialog">{{ rtrim(trim(__('messages.Preview')), ':') }}</button>
    </div>
  </div>

  <div class="wv-with-preview">
    <div class="wv-with-preview-main">
      <x-feedback />

      <form class="card" action="{{ hubRoute('editPage') }}" method="post" enctype="multipart/form-data">
        @csrf
        {{-- The route also saves the switches of studio/page. They travel along, else saving here would turn them off. --}}
        <input type="hidden" name="return_to" value="/studio/header">
        <input type="hidden" name="littlelink_name" value="{{ $page->littlelink_name ?? '' }}">
        @foreach (array_keys(array_filter($pageSettings)) as $pageSetting)
          <input type="hidden" name="{{ $pageSetting }}" value="on">
        @endforeach

        <div class="card-header"><h2 class="card-title">{{ __('Profile') }}</h2></div>
        <div class="card-body wv-fields">
          <div class="wv-logo-field">
            <img class="wv-logo" src="{{ $logoUrl }}" alt="{{ __('messages.Profile Picture') }}" width="96" height="96">
            <x-field :label="__('messages.Profile Picture')" for="profile_logo" :hint="$uploadLimitNotice('avatar', 2048, 1200)">
              <input type="file" accept="image/jpeg,image/jpg,image/png,image/webp" name="image" class="form-control" id="profile_logo" aria-describedby="profile_logo-hint" {{ uploadLimitAttributes('avatar', __('messages.Profile Picture')) }}>
            </x-field>
            @if ($hasLogo)
              <button type="submit" form="delete-profile-picture-form" class="btn btn-outline-danger btn-sm">
                <i class="bi bi-trash" aria-hidden="true"></i>{{ __('Remove') }}
              </button>
            @endif
          </div>

          <div class="wv-settings">
            <x-setting id="show_profile_image" name="show_profile_image" :checked="$showProfileImage"
                       :title="__('messages.page.show_profile_picture_title')" :note="__('messages.page.show_profile_picture_description')" />
          </div>

          <x-field :label="__('messages.Display name')" for="name" limit="max. 30">
            <input type="text" id="name" class="form-control" name="name" value="{{ $page->name }}" maxlength="30" aria-describedby="name-limit" required>
          </x-field>

          <x-field :label="__('messages.Page Description')" for="pageDescription" limit="max. 75">
            <textarea id="pageDescription" class="form-control" name="pageDescription" rows="3" maxlength="75" aria-describedby="pageDescription-limit">{{ $page->littlelink_description ?? '' }}</textarea>
          </x-field>

          @if ($profileLayoutSwitcherEnabled)
            <fieldset class="wv-fieldset" aria-describedby="profile-layout-note">
              <legend>{{ __('messages.page.profile_layout_title') }}</legend>
              <p id="profile-layout-note">{{ __('messages.page.profile_layout_description') }}</p>
              <div class="wv-choices is-list">
                @foreach (['standard', 'business', 'business_header_focus_description'] as $layout)
                  <label class="wv-choice" for="profile_header_layout_{{ $layout }}">
                    <input class="wv-choice-input" type="radio" name="profile_header_layout" id="profile_header_layout_{{ $layout }}" value="{{ $layout }}" {{ $profileHeaderLayout === $layout ? 'checked' : '' }}>
                    <span class="wv-choice-media">
                      <svg class="wv-sketch" viewBox="0 0 160 100" aria-hidden="true" focusable="false">
                        @if ($layout === 'standard')
                          <circle class="is-focus" cx="80" cy="29" r="17"/>
                          <rect x="54" y="54" width="52" height="7" rx="2"/>
                          <rect x="44" y="67" width="72" height="4" rx="2"/>
                        @elseif ($layout === 'business')
                          <circle cx="44" cy="34" r="9"/>
                          <rect class="is-focus" x="59" y="27" width="66" height="14" rx="3"/>
                          <rect x="38" y="56" width="84" height="4" rx="2"/>
                          <rect x="52" y="65" width="56" height="4" rx="2"/>
                        @else
                          <circle cx="59" cy="21" r="5"/>
                          <rect x="68" y="18.5" width="36" height="5" rx="2"/>
                          <rect class="is-focus" x="28" y="37" width="104" height="11" rx="3"/>
                          <rect class="is-focus" x="42" y="54" width="76" height="11" rx="3"/>
                        @endif
                        <rect class="is-block" x="30" y="86" width="100" height="20" rx="4"/>
                      </svg>
                    </span>
                    <span class="wv-choice-body"><span class="wv-choice-title">{{ __('messages.page.profile_layout_' . $layout) }}</span></span>
                  </label>
                @endforeach
              </div>
            </fieldset>
          @else
            <div class="wv-fieldset">
              <h3>{{ __('messages.page.profile_layout_title') }}</h3>
              <input type="hidden" name="profile_header_layout" value="{{ $profileHeaderLayout }}">
              <p>{{ __('messages.page.profile_layout_locked') }}</p>
            </div>
          @endif

          <div class="wv-form-actions">
            <button type="submit" class="btn btn-primary">{{ __('messages.Save') }}</button>
          </div>
        </div>
      </form>

      @if ($hasLogo)
        <form id="delete-profile-picture-form" method="POST" action="{{ hubRoute('delProfilePicture') }}"
              data-wv-confirm="{{ __('Remove') }}" data-wv-confirm-body="{{ __('messages.confirm_delete', ['title' => __('messages.Profile Picture')]) }}"
              data-wv-confirm-action="{{ __('Remove') }}" data-wv-confirm-danger hidden>
          @csrf
          @method('DELETE')
        </form>
      @endif

      <form class="card" id="header-form" action="{{ hubRoute('editHeader') }}" method="post" enctype="multipart/form-data"
            data-locked="{{ $headerEditLocked ? '1' : '0' }}" data-hero-only="{{ $heroOnlyLayoutActive ? '1' : '0' }}">
        @csrf
        <div class="card-header"><h2 class="card-title">{{ __('Header and hero') }}</h2></div>
        <div class="card-body wv-fields">
          <div>
            <p class="wv-card-note">{{ __('messages.Header helper') }}</p>
            <p class="wv-card-note">{{ __('messages.Hero helper') }}</p>
          </div>

          @if ($headerEditLocked)
            <x-locked :tier="(string) ($requiredTierLabel ?? 'Basic')" />
          @endif

          <div class="wv-settings">
            <x-setting id="enable-header-hero" name="enable_header_hero" :title="__('Show hero')" :checked="$showHero" :disabled="$headerEditLocked" />
            <x-setting id="enable-header" name="enable_header" :title="__('Show header')" :checked="$showHeader" :disabled="$headerEditLocked || $heroOnlyLayoutActive" />
            <x-setting id="enable-header-gradient" name="enable_header_gradient" :title="__('Fade into background')"
                       :note="__('Softly fades the bottom of the header image into the page background.')"
                       :checked="$headerSettings['gradient_enabled'] ?? false" :disabled="$headerEditLocked" />
          </div>
          <p class="wv-card-note" id="business-hero-only-hint" @if (!$heroOnlyLayoutActive) hidden @endif>{{ __('messages.page.business_hero_only_notice') }}</p>

          <div class="wv-header-image">
            @if ($headerUrl)
              <img src="{{ $headerUrl }}" alt="{{ rtrim(trim(__('messages.Preview')), ':') }}">
              <button type="submit" name="remove_header_image" value="1" class="btn btn-outline-danger btn-sm" {{ $headerEditLocked ? 'disabled' : '' }}>
                <i class="bi bi-trash" aria-hidden="true"></i>{{ __('messages.Remove header image') }}
              </button>
            @else
              <div>{{ __('messages.No image selected') }}</div>
            @endif
          </div>

          <x-field :label="__('messages.Upload image')" for="header-image" :hint="$uploadLimitNotice('header_hero', 4096, 3000)">
            <input class="form-control" type="file" id="header-image" name="header_image" accept="image/jpeg,image/jpg,image/png,image/webp" aria-describedby="header-image-hint" {{ uploadLimitAttributes('header_hero', __('messages.Hero/header image')) }} {{ $headerEditLocked ? 'disabled' : '' }}>
          </x-field>

          @unless ($headerEditLocked)
            <div class="wv-form-actions">
              <button type="submit" class="btn btn-primary">{{ __('messages.Save') }}</button>
            </div>
          @endunless
        </div>
      </form>
    </div>

    @include('layouts.hub-preview', ['previewSlug' => (string) $page->littlelink_name])
  </div>
</div>
@endsection

@push('sidebar-scripts')
<script src="{{ asset('assets/js/header-editor.js') }}?v={{ filemtime(base_path('assets/js/header-editor.js')) }}"></script>
@endpush
