@extends('layouts.sidebar')

@php
    $slots = $agencySidebar['slots'] ?? ['used' => 0, 'total' => 1, 'available' => 0];
    $slotsUsed = (int) ($slots['used'] ?? 0);
    $slotsTotal = max(1, (int) ($slots['total'] ?? 1));
    $slotsPct = min(100, (int) round($slotsUsed / $slotsTotal * 100));
    $createBlocked = (bool) ($slots['create_blocked'] ?? false);
    $showInventoryWarning = $createBlocked && ((int) ($slots['available'] ?? 0)) > 0;
    $canReactivateSuspended = ((int) ($slots['available'] ?? 0)) > 0
        || ((int) ($reactivationSlotsAvailable ?? 0)) > 0;
    $graceBanner = $graceBanner ?? ['active' => false, 'over_quota' => 0, 'days_left' => null, 'ends_at' => null];
    $hubSearch = trim((string) ($hubSearch ?? request('q', '')));
    $domainUrlResolver = app(\App\Services\Domains\DomainUrlResolver::class);
    $owner = auth()->user();
    $pageHost = preg_replace('#^https?://#', '', rtrim(wayvioAppUrl('/'), '/'));
    $createOpen = !$createBlocked && $errors->any();
@endphp

@section('content')
<div class="wv-page">
  <header class="wv-page-head">
    <div>
      <h1>{{ __('Hub management') }}</h1>
      <p class="wv-page-note">{{ __('Create, edit and manage your hubs.') }}</p>
    </div>
  </header>

  <div class="wv-panels">
    <x-feedback/>
    @if(!empty($graceBanner['active']))
      <div class="alert alert-warning">
        <i class="bi bi-exclamation-triangle" aria-hidden="true"></i>
        <div>
          <strong>{{ __('You have :count too many hub(s) for your current plan.', ['count' => (int) ($graceBanner['over_quota'] ?? 0)]) }}</strong>
          <p>
            {{ __('Choose which hubs should be deactivated or upgrade your plan again.') }}
            {{ __('Automatic deactivation in :days days.', ['days' => (int) ($graceBanner['days_left'] ?? 0)]) }}
          </p>
          <a href="{{ route('subscription.dashboard') }}">{{ __('Upgrade') }}</a>
        </div>
      </div>
    @endif
    @if($showInventoryWarning)
      <div class="alert alert-warning">
        <i class="bi bi-exclamation-triangle" aria-hidden="true"></i>
        <div>
          <strong>{{ __('Hub inventory is full') }}</strong>
          <p>{{ __('You reached the maximum number of managed hubs (including suspended hubs). Permanently delete a suspended hub or upgrade your plan.') }}</p>
          <a href="{{ route('subscription.dashboard') }}">{{ __('Upgrade') }}</a>
        </div>
      </div>
    @endif

    <section class="card" aria-label="{{ __('Create hub') }}">
      <div class="card-body wv-slots">
        <div class="wv-slots-use">
          <div class="wv-label-row">
            <span id="hub-slots-label">{{ __('Used slots') }}</span>
            <span>{{ __(':used of :total', ['used' => $slotsUsed, 'total' => $slotsTotal]) }}</span>
          </div>
          <div class="progress" role="progressbar" aria-labelledby="hub-slots-label" aria-valuenow="{{ $slotsUsed }}" aria-valuemin="0" aria-valuemax="{{ $slotsTotal }}">
            <div class="progress-bar{{ $slotsPct >= 90 ? ' is-full' : '' }}" style="width: {{ $slotsPct }}%"></div>
          </div>
        </div>
        @if($showInventoryWarning)
          <p class="wv-card-note">{{ __('Permanently delete a suspended hub first or upgrade your plan.') }}</p>
        @elseif($createBlocked)
          <p class="wv-card-note">{{ __('All your hub slots are in use.') }}</p>
          <a class="btn btn-primary" href="{{ route('subscription.dashboard') }}">{{ __('Upgrade plan') }}</a>
        @else
          <button type="button" class="btn btn-primary" data-wv-hub-create aria-expanded="{{ $createOpen ? 'true' : 'false' }}" aria-controls="hub-create">{{ __('Create hub') }}</button>
        @endif
      </div>

      @unless($createBlocked)
        <form class="card-body wv-hub-create" id="hub-create" method="POST" action="{{ route('agency.hubs.store') }}"{{ $createOpen ? '' : ' hidden' }}>
          @csrf
          <div class="wv-field-grid">
            <x-field for="hub_display_name" :label="__('Display name')" :limit="mb_strlen((string) old('display_name')) . ' / 30'" :error="$errors->first('display_name')">
              <input type="text" class="form-control @error('display_name') is-invalid @enderror" id="hub_display_name" name="display_name" maxlength="30" value="{{ old('display_name') }}" autocomplete="off" required data-wv-count="hub_display_name-limit">
            </x-field>
            <x-field for="hub_littlelink_name" :label="__('URL ending')" :limit="mb_strlen((string) old('littlelink_name')) . ' / 25'" :error="$errors->first('littlelink_name')">
              <input type="text" class="form-control @error('littlelink_name') is-invalid @enderror" id="hub_littlelink_name" name="littlelink_name" maxlength="25" value="{{ old('littlelink_name') }}" autocomplete="off" required aria-describedby="hub-slug-hint" data-wv-count="hub_littlelink_name-limit" data-wv-slug>
              <div class="form-text" id="hub-slug-hint">{{ $pageHost }}/<strong data-wv-slug-preview>{{ old('littlelink_name') ?: __('your-ending') }}</strong></div>
            </x-field>
          </div>
          <div class="wv-form-actions">
            <button type="submit" class="btn btn-primary">{{ __('Create hub') }}</button>
          </div>
        </form>
      @endunless
    </section>

    <section aria-labelledby="hub-list-title">
      <div class="wv-list-head">
        <h2 id="hub-list-title">{{ __('Overview') }}</h2>
        <form class="wv-inline" method="GET" action="{{ route('agency.hubs.index') }}" role="search">
          <input type="search" id="hub-search" name="q" class="form-control" value="{{ $hubSearch }}" maxlength="120" placeholder="{{ __('Name, URL ending or email') }}" aria-label="{{ __('Search hubs') }}" autocomplete="off">
          <button type="submit" class="btn btn-outline-secondary">{{ __('Search') }}</button>
          @if($hubSearch !== '')
            <a href="{{ route('agency.hubs.index') }}" class="btn btn-ghost">{{ __('Reset') }}</a>
          @endif
        </form>
      </div>

      @if($managedHubs->isEmpty())
        <div class="card">
          <div class="wv-empty">
            <p>{{ $hubSearch !== '' ? __('No hubs match this search.') : __('No hubs yet.') }}</p>
          </div>
        </div>
      @else
        <ul class="wv-stack wv-hubs">
          @foreach($managedHubs as $hub)
            @php
                $hubUser = $hub->managedUser;
                $managedId = (int) ($hub->managed_user_id ?? 0);
                $hubStatus = $hub->status ?? 'active';
                $isPublished = (bool) ($hubUser?->is_published ?? false);
                $slug = $hubUser?->littlelink_name ?? null;
                $profileUrl = ($owner && $hubUser) ? $domainUrlResolver->profileUrlForEditor($owner, $hubUser) : null;
                $hubTitle = trim((string) (($hubUser?->name ?? '') ?: ($hubUser?->littlelink_name ?? '?')));
                $publicationKey = $isPublished ? 'unpublish' : 'publish';
                [$statusClass, $statusText] = match (true) {
                    $hubStatus === 'suspended' => ['is-warn', __('Suspended')],
                    $hubStatus === 'pending_deletion' => ['is-bad', __('Deletion pending')],
                    $isPublished => ['is-on', __('Public')],
                    default => ['', __('Private')],
                };
            @endphp
            <li class="wv-block">
              <span class="wv-block-icon wv-initials" aria-hidden="true">{{ mb_strtoupper(mb_substr($hubTitle, 0, 2)) }}</span>
              <div class="wv-block-text">
                <h3 class="wv-block-title">{{ $hubTitle }}</h3>
                <span class="wv-block-note">
                  @if($profileUrl)
                    <a href="{{ $profileUrl }}" target="_blank" rel="noopener">{{ preg_replace('#^https?://#', '', $profileUrl) }}</a>
                  @else
                    {{ $slug ? $pageHost . '/' . $slug : '–' }}
                  @endif
                </span>
              </div>
              <span class="wv-status {{ $statusClass }}">{{ $statusText }}</span>
              <div class="wv-row-actions">
                @if($hubStatus === 'active')
                  <form method="POST" action="{{ route('agency.hubs.switch') }}">
                    @csrf
                    <input type="hidden" name="managed_user_id" value="{{ $managedId }}">
                    <button type="submit" class="btn btn-outline-secondary">{{ __('Edit') }}<span class="visually-hidden">: {{ $hubTitle }}</span></button>
                  </form>
                  <form method="POST" action="{{ route('agency.hubs.publication', ['managed_user_id' => $managedId]) }}"
                        data-wv-confirm="{{ __('messages.hub.publish.confirm_' . $publicationKey . '_title') }}"
                        data-wv-confirm-body="{{ $hubTitle . "\n" . __('messages.hub.publish.confirm_' . $publicationKey . '_body') }}"
                        data-wv-confirm-action="{{ __('messages.hub.publish.action_' . $publicationKey) }}">
                    @csrf
                    <input type="hidden" name="publish" value="{{ $isPublished ? 0 : 1 }}">
                    <button type="submit" class="btn btn-ghost">{{ __('messages.hub.publish.action_' . $publicationKey) }}<span class="visually-hidden">: {{ $hubTitle }}</span></button>
                  </form>
                  <form method="POST" action="{{ route('agency.hubs.destroy', ['managed_user_id' => $managedId]) }}"
                        data-wv-confirm="{{ __('Deactivate this hub?') }}" data-wv-confirm-body="{{ $hubTitle }}" data-wv-confirm-action="{{ __('Deactivate') }}" data-wv-confirm-danger>
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-ghost is-danger">{{ __('Deactivate') }}<span class="visually-hidden">: {{ $hubTitle }}</span></button>
                  </form>
                @else
                  @if($hubStatus === 'suspended' && $canReactivateSuspended)
                    <form method="POST" action="{{ route('agency.hubs.reactivate', ['managed_user_id' => $managedId]) }}"
                          data-wv-confirm="{{ __('Reactivate this hub?') }}" data-wv-confirm-body="{{ $hubTitle }}" data-wv-confirm-action="{{ __('Reactivate') }}">
                      @csrf
                      <button type="submit" class="btn btn-outline-secondary">{{ __('Reactivate') }}<span class="visually-hidden">: {{ $hubTitle }}</span></button>
                    </form>
                  @elseif($hubStatus === 'suspended')
                    <a href="{{ route('subscription.dashboard') }}" class="btn btn-outline-secondary">{{ __('Upgrade') }}</a>
                  @endif
                  @if(in_array($hubStatus, ['suspended', 'pending_deletion'], true))
                    <form method="POST" action="{{ route('agency.hubs.destroy', ['managed_user_id' => $managedId]) }}"
                          data-wv-confirm="{{ __('Permanently delete this hub?') }}"
                          data-wv-confirm-body="{{ $hubTitle . "\n" . __('All data of this hub is removed for good.') }}"
                          data-wv-confirm-action="{{ __('Delete permanently') }}" data-wv-confirm-danger>
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-ghost is-danger">{{ __('Delete permanently') }}<span class="visually-hidden">: {{ $hubTitle }}</span></button>
                    </form>
                  @endif
                @endif
              </div>
            </li>
          @endforeach
        </ul>

        <div class="wv-list-foot">
          <p>
            {{ __('Showing :from–:to of :total hubs', ['from' => $managedHubs->firstItem(), 'to' => $managedHubs->lastItem(), 'total' => $managedHubs->total()]) }}
            @if($hubSearch !== '')
              · {{ __('Filtered view') }}
            @endif
          </p>
          @if($managedHubs->hasPages())
            {{ $managedHubs->links() }}
          @endif
        </div>
      @endif
    </section>
  </div>
</div>
@endsection

@push('sidebar-scripts')
<script src="{{ asset('assets/js/hubs.js') }}?v={{ filemtime(base_path('assets/js/hubs.js')) }}"></script>
@endpush
