@php
    $themeForCapabilities = empty($info->theme) ? 'default' : (string) $info->theme;
    $hubAppearance = $hubAppearance ?? hubAppearance($userinfo->id, $themeForCapabilities);
    $hasAdultLink = collect($links ?? [])->contains(static fn ($link): bool => !empty($link->is_adult));
    $booleanSettingEnabled = static fn ($value): bool => in_array($value, [true, 1, '1', 'true', 'on', 'yes'], true);
    $hideCreditRequested = $booleanSettingEnabled(\App\Models\UserData::getData($userinfo->id, 'hide_credit'));

    $brandingOwnerId = (int) $userinfo->id;
    $hubOwner = \App\Models\AgencyHub::query()
        ->select('agency_user_id')
        ->where('managed_user_id', $userinfo->id)
        ->where('status', 'active')
        ->first();
    if ($hubOwner) {
        $brandingOwnerId = (int) $hubOwner->agency_user_id;
    }

    $brandingOwnerUser = $brandingOwnerId > 0
        ? \App\Models\User::query()->where('id', $brandingOwnerId)->first()
        : null;
    $agencyContext = app(\App\Services\Agency\AgencyHubContext::class);
    $canUseAgencyBranding = $brandingOwnerUser ? $agencyContext->isAgencyAccount($brandingOwnerUser) : false;

    $featureOwnerUser = $brandingOwnerUser ?: $userinfo;
    $subscriptionManager = class_exists(\Modules\Tiers\Services\SubscriptionManager::class)
        ? app(\Modules\Tiers\Services\SubscriptionManager::class)
        : null;
    $tierResolver = class_exists(\Modules\Tiers\Services\TierResolver::class)
        ? app(\Modules\Tiers\Services\TierResolver::class)
        : null;
    $ownerTier = null;
    if (
        $featureOwnerUser
        && $subscriptionManager
        && $tierResolver
        && \Illuminate\Support\Facades\Schema::hasTable('tiers')
        && \Illuminate\Support\Facades\Schema::hasTable('user_subscriptions')
    ) {
        $ownerTier = $subscriptionManager->getUserTier($featureOwnerUser);
    }
    $featureOwnerRole = (string) ($featureOwnerUser->role ?? '');
    $featureRoleBypass = in_array($featureOwnerRole, ['vip', 'admin'], true);
    $canHideCredit = $featureRoleBypass || (
        $tierResolver
        && $ownerTier
        && $tierResolver->featureEnabled($ownerTier, 'branding.remove_branding')
    );
    $hideCredit = $hideCreditRequested && $canHideCredit;
    $footerCreditEnabled = config('display.credit') === true || config('display.credit_footer') === true;
    $rawFooterProfileHeaderLayout = \App\Models\UserData::getData($userinfo->id, 'profile_header_layout');
    $footerProfileHeaderLayout = is_string($rawFooterProfileHeaderLayout)
        ? strtolower(trim($rawFooterProfileHeaderLayout))
        : 'standard';
    if (!in_array($footerProfileHeaderLayout, ['standard', 'business', 'business_header_focus_description'], true)) {
        $footerProfileHeaderLayout = 'standard';
    }
    $footerProfileLayoutSwitcherEnabled = templateCapability($themeForCapabilities, 'profile_layout_switcher', true);
    $showBusinessFooterSocial = $footerProfileLayoutSwitcherEnabled
        && in_array($footerProfileHeaderLayout, ['business', 'business_header_focus_description'], true);
    $footerSocialIcons = collect();
    if ($showBusinessFooterSocial && \Illuminate\Support\Facades\Schema::hasTable('links')) {
        $footerSocialIconQuery = \App\Models\Link::where('user_id', $userinfo->id)->where('button_id', 94);
        if (\Illuminate\Support\Facades\Schema::hasColumn('links', 'is_disabled')) {
            $footerSocialIconQuery->where('is_disabled', false);
        }
        $footerSocialIcons = $footerSocialIconQuery->get();
    }

    $agencyBrandingAsset = $canUseAgencyBranding
        ? \App\Models\UserData::getData($brandingOwnerId, 'agency_branding_asset')
        : null;
    $agencyBrandingLinkRaw = $canUseAgencyBranding
        ? trim((string) (\App\Models\UserData::getData($brandingOwnerId, 'agency_branding_link') ?? ''))
        : '';

    $agencyBrandingLink = '';
    if (filter_var($agencyBrandingLinkRaw, FILTER_VALIDATE_URL)) {
        $brandingLinkScheme = strtolower((string) parse_url($agencyBrandingLinkRaw, PHP_URL_SCHEME));
        if (in_array($brandingLinkScheme, ['http', 'https'], true)) {
            $agencyBrandingLink = $agencyBrandingLinkRaw;
        }
    }
    $agencyBrandingUrl = null;
    if (is_string($agencyBrandingAsset) && $agencyBrandingAsset !== '' && mediaPathExists($agencyBrandingAsset)) {
        $agencyBrandingUrl = mediaPathUrl($agencyBrandingAsset);
    }

    $currentLocale = app()->getLocale();
    $normalizedLocale = strtolower(trim((string) $currentLocale));
    $footerCookieLabel = __('messages.Cookie settings');
    $footerLicenseLabel = __('messages.footer.License');
    $footerReportLabel = __('messages.report_short');
    if ($footerReportLabel === 'messages.report_short') {
        $footerReportLabel = __('messages.report_violation');
    }
    $embedLinkQuery = \App\Models\Link::query()
        ->where('user_id', (int) $userinfo->id)
        ->where('type', 'smart_embed');

    if (\Illuminate\Support\Facades\Schema::hasColumn('links', 'is_disabled')) {
        $embedLinkQuery->where('is_disabled', false);
    }

    $hasSmartEmbeds = $embedLinkQuery->exists();
    $privacyConsentUrl = hubPrivacyUrl($userinfo);

    $imprintLinkQuery = \App\Models\Link::query()
        ->where('user_id', (int) $userinfo->id)
        ->where('type', 'imprint');

    if (\Illuminate\Support\Facades\Schema::hasColumn('links', 'is_disabled')) {
        $imprintLinkQuery->where('is_disabled', false);
    }

    $hasImprint = $imprintLinkQuery->exists();
    $storedUserPrivacyModel = \App\Models\UserData::getData((int) $userinfo->id, 'legal_privacy_layer_model');
    $hasUserPrivacy = is_array($storedUserPrivacyModel);
    $userImprintUrl = null;
    $userImprintLabel = __('messages.imprint.default_title');
    $userPrivacyUrl = null;
    $userPrivacyLabel = __('messages.footer.Privacy');
    if ($hasImprint || $hasUserPrivacy) {
        $domainResolver = app(\App\Services\Domains\DomainUrlResolver::class);
        $profileOwner = $domainResolver->ownerForPageUser($userinfo);
        $profileUrl = $domainResolver->profileUrlForEditor($profileOwner, $userinfo);

        $supportedLocales = array_values(array_filter(
            (array) config('app.supported_locales', []),
            static fn ($value): bool => is_string($value) && trim($value) !== ''
        ));
        $supportedMap = [];
        foreach ($supportedLocales as $supportedLocale) {
            $normalizedSupported = strtolower(trim((string) $supportedLocale));
            if ($normalizedSupported !== '') {
                $supportedMap[$normalizedSupported] = trim((string) $supportedLocale);
            }
        }

        $normalizeLocale = static function (?string $locale) use ($supportedMap): ?string {
            $candidate = strtolower(trim((string) $locale));
            if ($candidate === '') {
                return null;
            }
            $candidate = str_replace('_', '-', $candidate);
            $resolved = null;

            if (isset($supportedMap[$candidate])) {
                $resolved = $supportedMap[$candidate];
            }

            if ($resolved === null) {
                $base = strtok($candidate, '-');
                if (is_string($base) && $base !== '' && isset($supportedMap[$base])) {
                    $resolved = $supportedMap[$base];
                }
            }

            if ($resolved === null) {
                $direct = trim(str_replace('_', '-', (string) $locale));
                if ($direct !== '' && is_dir(lang_path($direct))) {
                    $resolved = $direct;
                }
            }

            if ($resolved === null) {
                return null;
            }

            $resolved = trim((string) $resolved);
            if ($resolved === '') {
                return null;
            }

            if (is_dir(lang_path($resolved))) {
                return $resolved;
            }

            $lower = strtolower($resolved);
            if (is_dir(lang_path($lower))) {
                return $lower;
            }

            return $resolved;
        };

        $userImprintLocale = $normalizeLocale(is_string($userinfo->locale ?? null) ? (string) $userinfo->locale : null)
            ?? $normalizeLocale(is_string($profileOwner->locale ?? null) ? (string) $profileOwner->locale : null)
            ?? $normalizeLocale((string) app()->getLocale())
            ?? $normalizeLocale((string) config('app.fallback_locale', 'en'))
            ?? ($supportedMap['de'] ?? (array_values($supportedMap)[0] ?? 'de'));

        if ($hasImprint) {
            $userImprintUrl = rtrim($profileUrl, '/') . '/imprint';
            $userImprintLabel = __('messages.imprint.default_title', [], $userImprintLocale);
        }

        if ($hasUserPrivacy) {
            $userPrivacyUrl = $privacyConsentUrl;
            $userPrivacyLabel = __('messages.footer.Privacy', [], $userImprintLocale);
        }
    }
@endphp
<footer class="hub-foot">
    @if(count($footerSocialIcons) > 0)
        @include('wayvio.elements.icons', ['icons' => $footerSocialIcons])
    @endif
    @if($hasAdultLink)
        <p class="hub-foot-note">{{ __('messages.footer.adult_note') }}</p>
    @endif
    <ul>
        @if($userImprintUrl)
        <li><a href="{{ $userImprintUrl }}" rel="nofollow">{{ $userImprintLabel }}</a></li>
        @endif
        @if($userPrivacyUrl)
        <li><a href="{{ $userPrivacyUrl }}" rel="nofollow">{{ $userPrivacyLabel }}</a></li>
        @endif
        @if($hasSmartEmbeds)
        <li><a href="{{ $privacyConsentUrl }}" rel="nofollow" data-open-consent-settings>{{ $footerCookieLabel }}</a></li>
        @endif
        <li><a href="{{ wayvioReportUrl((int) $userinfo->id) }}">{{ $footerReportLabel }}</a></li>
        <li><a href="https://github.com/Luqqua/wayvio" target="_blank" rel="noreferrer">{{ $footerLicenseLabel }}</a></li>
    </ul>
    @if($footerCreditEnabled && !$hideCredit)
        @if($agencyBrandingUrl && $agencyBrandingLink !== '')
        <a class="hub-credit" href="{{ $agencyBrandingLink }}" target="_blank" rel="noreferrer">
            <img class="agency-branding-image" src="{{ $agencyBrandingUrl }}" alt="{{ parse_url($agencyBrandingLink, PHP_URL_HOST) }}">
        </a>
        @elseif($agencyBrandingUrl)
        <div class="hub-credit">
            <img class="agency-branding-image" src="{{ $agencyBrandingUrl }}" alt="Logo">
        </div>
        @else
        <a class="hub-credit wayvio-branding" href="{{ wayvioCanonicalUrl() }}" target="_blank" rel="noreferrer" title="{{__('messages.Learn more about Wayvio')}}">
            <img src="{{ asset('assets/wayvio/images/' . ($hubAppearance->lightText ? 'logo-reversed.svg' : 'logo.svg')) }}" alt="Wayvio logo" width="20" height="20">
            <span>WAYVIO</span>
        </a>
        @endif
    @endif
</footer>
