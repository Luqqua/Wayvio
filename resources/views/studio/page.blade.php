<?php use App\Models\UserData; ?>
@extends('layouts.sidebar')

@section('content')
@php
    $page = $pages->first();
    $settingsUserId = app(\App\Services\Agency\AgencyHubContext::class)->editingUserId(auth()->user(), request());
    $subscriptionManager = class_exists(\Modules\Tiers\Services\SubscriptionManager::class) ? app(\Modules\Tiers\Services\SubscriptionManager::class) : null;
    $tierResolver = class_exists(\Modules\Tiers\Services\TierResolver::class) ? app(\Modules\Tiers\Services\TierResolver::class) : null;
    $userTier = $subscriptionManager && auth()->check() ? $subscriptionManager->getUserTier(auth()->user()) : null;
    $roleBypass = auth()->check() && in_array(auth()->user()->role, ['vip', 'admin'], true);
    $canUseCheckmark = ($tierResolver && $userTier && $tierResolver->featureEnabled($userTier, 'profile.checkmark')) || $roleBypass;
    $canRemoveBranding = ($tierResolver && $userTier && $tierResolver->featureEnabled($userTier, 'branding.remove_branding')) || $roleBypass;

    $showProfileImage = !in_array(UserData::getData($settingsUserId, 'show_profile_image'), [false, 'false', 0, '0'], true);
    $rawProfileHeaderLayout = UserData::getData($settingsUserId, 'profile_header_layout');
    $profileHeaderLayout = is_string($rawProfileHeaderLayout) ? strtolower(trim($rawProfileHeaderLayout)) : 'standard';
    if (!in_array($profileHeaderLayout, ['standard', 'business', 'business_header_focus_description'], true)) {
        $profileHeaderLayout = 'standard';
    }
    $checkmarkEnabled = UserData::getData($settingsUserId, 'checkmark') == true;
    $shareButtonEnabled = UserData::getData($settingsUserId, 'disable-sharebtn') != 'true';
    $openInNewTabEnabled = UserData::getData($settingsUserId, 'links-new-tab') != false;
    $hideBrandingEnabled = in_array(UserData::getData($settingsUserId, 'hide_credit'), [true, 1, '1', 'true', 'on', 'yes'], true);

    $publicationColumnsReady = \Illuminate\Support\Facades\Schema::hasColumn('users', 'is_published');
    $isPublished = (bool) ($page->is_published ?? false);
    // Only worth warning about when there is a custom domain that the hidden
    // state actually takes offline.
    $publicationDomainResolver = app(\App\Services\Domains\DomainUrlResolver::class);
    $publicationCustomDomainUrl = $isPublished
        ? null
        : $publicationDomainResolver->customDomainUrlForEditor($publicationDomainResolver->ownerForPageUser($page), $page);
    $publicationCustomDomainHost = $publicationCustomDomainUrl ? (parse_url($publicationCustomDomainUrl, PHP_URL_HOST) ?: null) : null;

    $localeLabels = ['en' => __('messages.English'), 'de' => __('messages.German')];
    $selectedPageLocale = old('locale', $pageLocale ?? ($page->locale ?? ''));
    $agencyLocaleLabel = ($agencyLocale ?? '') !== '' ? ($localeLabels[$agencyLocale] ?? strtoupper((string) $agencyLocale)) : null;
@endphp

<div class="wv-page">
  <div class="wv-page-head">
    <div>
      <h1>{{ __('Sidebar: Page Settings') }}</h1>
      <p class="wv-page-note">{{ __('Visibility, address and language of your page.') }}</p>
    </div>
  </div>

  <div class="wv-sections">
    <x-feedback />

    @if ($publicationColumnsReady)
      <x-section id="page-visibility" :title="__('messages.hub.publish.panel_title')" :note="__('messages.hub.publish.panel_description')">
        <div class="card">
          <div class="card-body wv-fields">
            <form class="wv-section-switch" method="POST" action="{{ hubRoute('page.publication') }}"
                  data-wv-confirm="{{ __('messages.hub.publish.confirm_' . ($isPublished ? 'unpublish' : 'publish') . '_title') }}"
                  data-wv-confirm-body="{{ __('messages.hub.publish.confirm_' . ($isPublished ? 'unpublish' : 'publish') . '_body') }}">
              @csrf
              <input type="hidden" name="publish" value="{{ $isPublished ? 0 : 1 }}">
              <span class="wv-status {{ $isPublished ? 'is-on' : 'is-warn' }}">{{ __('messages.hub.publish.status_' . ($isPublished ? 'published' : 'unpublished')) }}</span>
              <button type="submit" class="btn {{ $isPublished ? 'btn-outline-secondary' : 'btn-primary' }}">{{ __('messages.hub.publish.action_' . ($isPublished ? 'unpublish' : 'publish')) }}</button>
            </form>
            @if ($publicationCustomDomainHost)
              <div class="alert alert-warning">
                <i class="bi bi-exclamation-triangle" aria-hidden="true"></i>
                <div>{{ __('While this page is hidden it is not reachable on :domain either. Visitors get an error page there.', ['domain' => $publicationCustomDomainHost]) }}</div>
              </div>
            @endif
          </div>
        </div>
      </x-section>
    @endif

    <x-section id="page-language" :title="__('messages.Language preference')"
               :note="($isPageHubContext ?? false) ? __('This language applies to the currently selected hub.') : __('This language applies to your public page including legal notice and footer.')">
      <form class="card" action="{{ hubRoute('page.locale') }}" method="post">
        @csrf
        <div class="card-body wv-fields">
          @if ($isPageHubContext ?? false)
            <p class="wv-card-note">
              {{ __('Current hub:') }} <strong>{{ ($pageContextName ?? '') !== '' ? $pageContextName : '-' }}</strong>
              @if ($agencyLocaleLabel)
                <br>{{ __('Agency default language:') }} <strong>{{ $agencyLocaleLabel }}</strong>
              @endif
            </p>
          @endif
          <x-field :label="__('messages.Language')" for="page_locale">
            <div class="wv-inline">
              <select class="form-select" name="locale" id="page_locale">
                <option value="">{{ ($isPageHubContext ?? false) ? __('Inherit from agency') : __('Platform default') }}</option>
                @foreach ($supportedLocales as $localeOption)
                  <option value="{{ $localeOption }}" @selected($selectedPageLocale === $localeOption)>{{ $localeLabels[$localeOption] ?? strtoupper($localeOption) }}</option>
                @endforeach
              </select>
              <button type="submit" class="btn btn-primary">{{ __('messages.Save') }}</button>
            </div>
          </x-field>
        </div>
      </form>
    </x-section>

    <form class="wv-sections" id="page-settings-form" action="{{ hubRoute('editPage') }}" method="post">
      @csrf
      {{-- The route also saves the fields of studio/header. They travel along, else saving here would empty them. --}}
      <input type="hidden" name="return_to" value="/studio/page-settings">
      <input type="hidden" name="name" value="{{ $page->name ?? '' }}">
      <input type="hidden" name="pageDescription" value="{{ $page->littlelink_description ?? '' }}">
      <input type="hidden" name="show_profile_image" value="{{ $showProfileImage ? 1 : 0 }}">
      <input type="hidden" name="profile_header_layout" value="{{ $profileHeaderLayout }}">
      @if (!$canUseCheckmark && $checkmarkEnabled)
        <input type="hidden" name="checkmark" value="on">
      @endif

      <x-section id="page-url" :title="__('Page & URL')">
        <div class="card">
          <div class="card-body wv-fields">
            @if (str_contains(request()->getRequestUri(), 'no_page_name'))
              <div class="alert alert-danger" role="alert">
                <i class="bi bi-exclamation-triangle" aria-hidden="true"></i>
                <div>{{ __('messages.No page url notice') }}</div>
              </div>
            @endif
            <x-field :label="__('messages.Page URL')" for="littlelink_name" limit="max. 25">
              <div class="input-group has-validation">
                <span class="input-group-text" id="littlelink_name-host">{{ str_replace(['http://', 'https://'], '', url('')) }}/</span>
                <input type="text" class="form-control{{ $errors->has('littlelink_name') ? ' is-invalid' : '' }}" id="littlelink_name" name="littlelink_name"
                       value="{{ old('littlelink_name', $page->littlelink_name ?? '') }}" maxlength="25" required
                       aria-describedby="littlelink_name-host littlelink_name-limit littlelink_name-error"
                       data-stored="{{ $page->littlelink_name ?? '' }}" data-check-url="{{ hubRoute('studio.validate-handle') }}">
                <div class="invalid-feedback" id="littlelink_name-error" aria-live="polite" data-unchecked="{{ __('messages.page_name.unchecked') }}">{{ $errors->first('littlelink_name') }}</div>
              </div>
            </x-field>
          </div>
        </div>
      </x-section>

      <x-section id="page-behavior" :title="__('Interaction & behavior')">
        <div class="card">
          <div class="wv-settings">
            @if ($canUseCheckmark)
              <x-setting id="checkmark" name="checkmark" value="on" :off="false" :checked="$checkmarkEnabled" :title="__('messages.Show checkmark')" :note="__('messages.disableverified')" />
            @endif
            <x-setting id="sharebtn" name="sharebtn" value="on" :off="false" :checked="$shareButtonEnabled" :title="__('messages.Show share button')" :note="__('messages.disablesharebutton')" />
            <x-setting id="tablinks" name="tablinks" value="on" :off="false" :checked="$openInNewTabEnabled" :title="__('messages.Open links in new tab')" :note="__('messages.openlinksnewtab')" />
          </div>
        </div>
      </x-section>

      <x-section id="page-branding" :title="__('Branding')">
        <div class="card">
          <div class="wv-settings">
            <x-setting id="hide_credit" name="hide_credit" value="on" :off="false" :checked="$canRemoveBranding && $hideBrandingEnabled" :disabled="!$canRemoveBranding"
                       :title="__('messages.page.hide_branding_title')" :note="__('messages.page.hide_branding_description')" />
          </div>
          @if (!$canRemoveBranding)
            <x-locked class="wv-card-end" tier="Basic" />
          @endif
        </div>
      </x-section>

      <div class="wv-section-end">
        <button type="submit" class="btn btn-primary">{{ __('messages.Save') }}</button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('sidebar-scripts')
<script src="{{ asset('assets/js/page-name.js') }}?v={{ filemtime(base_path('assets/js/page-name.js')) }}"></script>
@endpush
