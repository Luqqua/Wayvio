@php
    $sm = app(\Modules\Tiers\Services\SubscriptionManager::class);
    $agencyContext = app(\App\Services\Agency\AgencyHubContext::class);
    $errors = isset($errors) && $errors instanceof \Illuminate\Support\ViewErrorBag
        ? $errors
        : new \Illuminate\Support\ViewErrorBag();
    $user = auth()->user();
    $isPremium = $user ? $sm->featureEnabled($user, 'domains.custom_domain') : false;
    $isAgencyAccount = $user ? $agencyContext->isAgencyAccount($user) : false;
    $ownerId = (int) ($user?->id ?? 0);
    $brandingAssetPath = $isAgencyAccount ? \App\Models\UserData::getData($ownerId, 'agency_branding_asset') : null;
    $brandingLinkRaw = $isAgencyAccount ? \App\Models\UserData::getData($ownerId, 'agency_branding_link') : null;
    $brandingLink = is_string($brandingLinkRaw) ? trim($brandingLinkRaw) : '';
    if (strtolower($brandingLink) === 'null') {
        $brandingLink = '';
    }
    $brandingLinkInputName = 'branding_link_tenant_' . max(1, $ownerId);
    $brandingLinkAutocompleteSection = 'section-tenant-' . max(1, $ownerId) . ' url';
    $agencyLogoLimit = config('media.upload_limits.agency_logo', ['max_kb' => 3072, 'max_width' => 2500, 'max_height' => 2500]);
    $agencyLogoLimitMb = (int) ceil(max(1, (int) ($agencyLogoLimit['max_kb'] ?? 3072)) / 1024);
    $agencyLogoLimitWidth = max(1, (int) ($agencyLogoLimit['max_width'] ?? 2500));
    $agencyLogoLimitHeight = max(1, (int) ($agencyLogoLimit['max_height'] ?? 2500));

    $brandingAssetUrl = null;
    if (is_string($brandingAssetPath) && $brandingAssetPath !== '' && mediaPathExists($brandingAssetPath)) {
        $brandingAssetUrl = mediaPathUrl($brandingAssetPath);
    }

    $domainRequiredTierLabel = 'Pro';
    $tierPlans = collect(config('tiers.plans', []))->keyBy('slug');
    foreach (config('tiers.order', ['free', 'basic', 'pro', 'agency']) as $tierSlug) {
        $planConfig = $tierPlans->get($tierSlug);
        if ((bool) data_get($planConfig, 'features.domains.custom_domain', false)) {
            $domainRequiredTierLabel = (string) ($planConfig['name'] ?? ucfirst((string) $tierSlug));
            break;
        }
    }

    // The agency domain serves the owner page at its root, and a single-page account
    // only ever has its own page - so what matters here is the owner's publication
    // state, not that of the workspace currently selected in the sidebar.
    //
    // Resolved without touching the database: this view has to render for a user that
    // was never persisted (see CustomDomainLockedViewsIsolationTest). A missing
    // attribute means the publication columns are missing, and canRenderPublic() then
    // fails open - the page really is reachable, so the notice below would be a lie.
    $pageIsPublished = !$user
        || !array_key_exists('is_published', $user->getAttributes())
        || (bool) $user->is_published;
    $ownerSlug = trim((string) ($user?->littlelink_name ?? ''));
    $wayvioPageUrl = $ownerSlug !== '' ? url('/' . $ownerSlug) : null;
    // route('showPage') always toggles the workspace that is currently selected, so it
    // is only the right target while the owner workspace is active - otherwise the link
    // would publish a hub instead of the page this panel is about.
    $activeEditorId = $user ? $agencyContext->editingUserId($user, request()) : $ownerId;
    $unpublishedNoticeText = $isAgencyAccount
        ? __('The page at the domain root is not published yet. The domain therefore answers with an error page, for visitors and for you alike, because your login session only applies on the Wayvio address. Publish it to put the domain live.')
        : __('This page is not published yet. The custom domain therefore answers with an error page, for visitors and for you alike, because your login session only applies on the Wayvio address. Publish the page to put the domain live.');
    $publishSettingsUrl = $activeEditorId === $ownerId ? route('showPage') : null;
@endphp

<div class="wv-page">
  <div class="wv-page-head">
    <h1>{{ $isAgencyAccount ? __('Branding') : __('Domain') }}</h1>
  </div>

  <div class="wv-sections">
    <x-feedback />

    <x-section id="domain-connect" :title="$isAgencyAccount ? __('Agency domain') : __('Direct page domain')"
               :scope="$isPremium ? ($isAgencyAccount ? __('Global scope') : __('Single-page scope')) : null"
               :note="$isAgencyAccount
                   ? __('Use your own domain for all your links. Your main page opens directly on it, your creators\' pages get matching short links (e.g. yourdomain.com/name).')
                   : __('Use your own domain for this page, so visitors reach it without the Wayvio address.')">
      @if ($isPremium)
        @include('modules.CustomDomains.views.domain-connect', [
            'prefix' => 'agency-settings',
            'list' => url('/account/domains') . '?' . http_build_query($isAgencyAccount ? ['scope' => 'agency'] : ['scope' => 'hub', 'page_id' => $ownerId]),
            'payload' => $isAgencyAccount ? ['scope' => 'agency'] : ['scope' => 'hub', 'page_id' => $ownerId],
            'placeholder' => $isAgencyAccount ? __('agency.your-domain.tld') : __('your-domain.tld'),
            'texts' => [
                'empty' => __('No domain configured yet.'),
                'pattern' => $isAgencyAccount ? __('Example link: {domain}/name') : __('Your page opens at {domain}'),
                'pendingPattern' => $isAgencyAccount ? __('Example link: {domain}/name') : __('Your page opens at {domain} as soon as the domain is active'),
                'loadFailed' => __('Failed to load domain settings.'),
                'saveFailed' => __('Failed to save domain.'),
            ],
            'unpublishedText' => $unpublishedNoticeText,
            'publishElsewhere' => __('Switch to the owner workspace to publish it.'),
        ])
      @else
        <div class="card">
          <div class="card-body wv-fields">
            <x-locked :tier="$domainRequiredTierLabel" />
            <p class="wv-card-note">
              {{ __('No custom domain is active for this account on the current tier.') }}
              {{ __('Upgrade to :tier to add, verify, and manage domains.', ['tier' => $domainRequiredTierLabel]) }}
            </p>
          </div>
        </div>
      @endif
    </x-section>

    @if ($isPremium && $isAgencyAccount)
      <x-section id="domain-branding" :title="__('Agency branding')" :scope="__('Global scope')"
                 :note="__('Upload one shared logo for all hubs. Each hub can hide or show this branding in Appearance. If nothing is configured, public pages fall back to the current Wayvio branding.')">
        <form class="card" action="{{ route('agency.branding.save') }}" method="POST" enctype="multipart/form-data" autocomplete="off" data-lpignore="true" id="branding-form">
          @csrf
          <input type="hidden" id="remove-branding-asset-hidden" name="remove_branding_asset" value="0">
          <div class="card-body wv-fields">
            <div class="wv-branding">
              @if ($brandingAssetUrl)
                @if ($brandingLink !== '')
                  <a href="{{ $brandingLink }}" target="_blank" rel="noreferrer"><img src="{{ $brandingAssetUrl }}" alt="{{ __('Agency branding') }}"></a>
                @else
                  <img src="{{ $brandingAssetUrl }}" alt="{{ __('Agency branding') }}">
                @endif
              @else
                <span class="wv-branding-default"><img src="{{ asset('assets/wayvio/images/logo.svg') }}" alt="" width="28" height="28">WAYVIO</span>
              @endif
              <p class="wv-card-note">{{ $brandingAssetUrl ? __('Custom agency branding is active.') : __('No custom logo uploaded yet. The default Wayvio branding preview is shown until you add one.') }}</p>
            </div>

            <x-field :label="__('Logo upload')" for="branding-asset" :error="$errors->first('branding_asset')"
                     :hint="__('Allowed formats: JPG, JPEG, PNG or WebP.') . ' ' . __('messages.upload.limit.notice', ['size' => $agencyLogoLimitMb, 'width' => $agencyLogoLimitWidth, 'height' => $agencyLogoLimitHeight])">
              <input type="file" id="branding-asset" name="branding_asset" class="form-control" accept="image/jpeg,image/jpg,image/png,image/webp,.jpeg,.jpg,.png,.webp" aria-describedby="branding-asset-hint" data-wv-file-preview="branding-asset-preview" {{ uploadLimitAttributes('agency_logo', __('messages.Agency logo')) }}>
              <div class="wv-file-preview" id="branding-asset-preview" data-alt="{{ __('Preview') }}" hidden><span></span></div>
            </x-field>

            <x-field :label="__('Branding link')" for="branding-link" :error="$errors->first('branding_link')" :hint="__('Optional. If set, the public footer branding links here.')">
              <x-quiet-input id="branding-link" :name="$brandingLinkInputName" :autocomplete="$brandingLinkAutocompleteSection" :placeholder="__('agency.your-brand.tld')"
                             :value="old('branding_link', $brandingLink)" inputmode="url" aria-describedby="branding-link-hint" data-wv-copy-to="branding-link-hidden" />
              <input type="hidden" id="branding-link-hidden" name="branding_link" value="{{ old('branding_link', $brandingLink) }}" autocomplete="off" data-lpignore="true" data-1p-ignore="true">
            </x-field>

            <div class="wv-form-actions">
              <button type="submit" class="btn btn-primary">{{ __('Save branding') }}</button>
              @if ($brandingAssetUrl)
                <button type="submit" class="btn btn-outline-danger" name="remove_branding_asset" value="1" formnovalidate>{{ __('Remove logo') }}</button>
              @endif
            </div>
          </div>
        </form>
      </x-section>
    @endif

    @include('modules.CustomDomains.views.dns-instructions')
  </div>
</div>

@include('modules.CustomDomains.views.scripts')
