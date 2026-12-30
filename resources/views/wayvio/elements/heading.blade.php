<?php use App\Models\UserData; ?>
@php
    $displayName = trim((string) ($info->name ?? ''));
    if ($displayName === '') {
        $displayName = trim((string) ($info->littlelink_name ?? ''));
    }
@endphp
<h1 class="hub-name">{{ $displayName }}@if(($userinfo->role == 'vip' or $userinfo->role == 'admin') and theme('disable_verification_badge') != "true" and env('HIDE_VERIFICATION_CHECKMARK') != true and UserData::getData($userinfo->id, 'checkmark') != false)<span title="{{__('messages.Verified user')}}">@include('components.verify-svg')</span>@endif</h1>
