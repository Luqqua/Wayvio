@php
    $sm = app(\Modules\Tiers\Services\SubscriptionManager::class);
    $user = auth()->user();
    $isPremium = $user ? $sm->featureEnabled($user, 'domains.custom_domain') : false;
    $isAgencyAccount = (bool) ($isAgencyAccount ?? false);
    $entryLabel = 'Branding';
@endphp

@if($isPremium && $isAgencyAccount)
@include('layouts.dashboard-rail-link', ['item' => ['bi-brush', $entryLabel, route('domains.page'), request()->routeIs('domains.page')]])
@endif
