@php
    $sm = app(\Modules\Tiers\Services\SubscriptionManager::class);
    $agencyContext = app(\App\Services\Agency\AgencyHubContext::class);
    $user = auth()->user();
    $isPremium = $user ? $sm->featureEnabled($user, 'domains.custom_domain') : false;
    $isAgencyAccount = $user ? $agencyContext->isAgencyAccount($user) : false;
    $ownerId = (int) ($user?->id ?? 0);
    $sidebar = $user ? $agencyContext->sidebarData($user, request()) : ['active_user' => null];
    $activeUser = $sidebar['active_user'] ?? $user;
    $activePageId = (int) ($activeUser?->id ?? $ownerId);
    $activeLabel = trim((string) (($activeUser?->name ?? '') ?: ($activeUser?->littlelink_name ?? '')));
    $activeSlug = trim((string) ($activeUser?->littlelink_name ?? ''));
    $ownerWorkspaceSelected = $isAgencyAccount && $activePageId === $ownerId;

    // Resolved without touching the database: this view has to render for a user that
    // was never persisted (see CustomDomainLockedViewsIsolationTest). A missing
    // attribute means the publication columns are missing, and canRenderPublic() then
    // fails open - the page really is reachable, so the notice below would be a lie.
    // sidebarData() attaches is_published under exactly the same condition.
    $pageIsPublished = !$activeUser
        || !array_key_exists('is_published', $activeUser->getAttributes())
        || (bool) $activeUser->is_published;
    $wayvioPageUrl = $activeSlug !== '' ? url('/' . $activeSlug) : null;
    // route('showPage') always toggles the workspace that is currently selected, which
    // here is exactly the hub whose domain is being configured.
    $publishSettingsUrl = route('showPage');

    $domainRequiredTierLabel = 'Pro';
    $tierPlans = collect(config('tiers.plans', []))->keyBy('slug');
    foreach (config('tiers.order', ['free', 'basic', 'pro', 'agency']) as $tierSlug) {
        $planConfig = $tierPlans->get($tierSlug);
        if ((bool) data_get($planConfig, 'features.domains.custom_domain', false)) {
            $domainRequiredTierLabel = (string) ($planConfig['name'] ?? ucfirst((string) $tierSlug));
            break;
        }
    }
@endphp

<div class="wv-page">
  <div class="wv-page-head">
    <h1>{{ __('Hub Domain') }}</h1>
  </div>

  <div class="wv-sections">
    <x-section id="domain-connect" :title="$activeLabel !== '' ? $activeLabel : __('Current workspace')" :scope="__('Selected workspace')"
               :note="$activeSlug !== '' ? '@' . $activeSlug : __('No slug available')">
      @if (!$isPremium)
        <div class="card">
          <div class="card-body wv-fields">
            <x-locked :tier="$domainRequiredTierLabel" />
            <p class="wv-card-note">
              {{ __('No custom domain is active for this workspace on the current tier.') }}
              {{ __('Upgrade to :tier to add, verify, and manage domains.', ['tier' => $domainRequiredTierLabel]) }}
            </p>
          </div>
        </div>
      @elseif ($ownerWorkspaceSelected)
        <div class="alert alert-info">
          <i class="bi bi-info-circle" aria-hidden="true"></i>
          <div>{{ __('The owner workspace uses the global agency settings domain. Select a managed hub to attach a dedicated direct domain.') }}</div>
        </div>
      @else
        @include('modules.CustomDomains.views.domain-connect', [
            'prefix' => 'hub-domain',
            'list' => url('/account/domains') . '?' . http_build_query(['scope' => 'hub', 'page_id' => $activePageId]),
            'payload' => ['scope' => 'hub', 'page_id' => $activePageId],
            'placeholder' => __('hub.your-domain.tld'),
            'texts' => [
                'empty' => __('No direct hub domain configured. This workspace falls back to the agency or SaaS route.'),
                'pattern' => __('Your page opens at {domain}'),
                'pendingPattern' => __('Your page opens at {domain} as soon as the domain is active'),
                'loadFailed' => __('Failed to load hub domain.'),
                'saveFailed' => __('Failed to save hub domain.'),
            ],
            'unpublishedText' => __('This page is not published yet. The custom domain therefore answers with an error page, for visitors and for you alike, because your login session only applies on the Wayvio address. Publish the page to put the domain live.'),
        ])
      @endif
    </x-section>

    @include('modules.CustomDomains.views.dns-instructions')
  </div>
</div>

@include('modules.CustomDomains.views.scripts')
