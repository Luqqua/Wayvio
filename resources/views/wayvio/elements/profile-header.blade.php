<?php use App\Models\UserData; ?>
@php
    $settingEnabled = static fn (string $key, bool $default): bool => !in_array(
        UserData::getData($userinfo->id, $key),
        $default ? [false, 'false', 0, '0'] : [null, 'null', false, 'false', 0, '0'],
        true
    );
    $currentTheme = $info->theme ?? 'default';

    $layout = strtolower(trim((string) UserData::getData($userinfo->id, 'profile_header_layout')));
    if (!templateCapability($currentTheme, 'profile_layout_switcher', true)) {
        $layout = 'standard';
    }
    $isFocus = $layout === 'business_header_focus_description';
    $isBusiness = $isFocus || $layout === 'business';
    $showAvatar = $settingEnabled('show_profile_image', true) && userAvatarExists($userinfo->id);

    $headerImagePath = UserData::getData($userinfo->id, 'header_image');
    $mediaStorage = app(\App\Services\Uploads\MediaStorageService::class);
    $headerHeroEnabled = $settingEnabled('header_hero_enabled', false);
    // The business layouts only know the large picture
    $showCover = $settingEnabled('header_enabled', false)
        && ($headerHeroEnabled || !$isBusiness)
        && is_string($headerImagePath) && $headerImagePath !== '' && $mediaStorage->exists($headerImagePath)
        && templateCapability($currentTheme, 'header', $currentTheme === 'default')
        && pageOwnerHasTierFeature($userinfo->id, 'design.header_image');

    $coverClasses = \Illuminate\Support\Arr::toCssClasses([
        'has-cover' => $showCover,
        'is-compact' => $showCover && !$headerHeroEnabled,
        'is-sharp' => $showCover && !$settingEnabled('header_gradient_enabled', true),
    ]);
    $headClasses = \Illuminate\Support\Arr::toCssClasses([
        'is-focus' => $isFocus && trim(strip_tags($info->littlelink_description ?? '')) !== '',
        'has-avatar' => $showAvatar && !$isBusiness,
    ]);
@endphp
@if($showCover)
<img class="hub-cover {{ $coverClasses }}" src="{{ $mediaStorage->url($headerImagePath) }}" alt="">
@endif
<header class="hub-head {{ $coverClasses }} {{ $headClasses }}">
@if($isBusiness)
    @include('wayvio.elements.profile-summary-business')
@else
    @if($showAvatar)
        @include('wayvio.elements.avatar')
    @endif
    @include('wayvio.elements.heading')
    @include('wayvio.elements.bio')
    @include('wayvio.elements.icons', ['icons' => null])
@endif
</header>
