<?php use App\Models\UserData; ?>
@php
    $icons = $icons ?? null;
    if ($icons === null) {
        $iconQuery = \App\Models\Link::where('user_id', $userinfo->id)->where('button_id', 94);
        if (\Illuminate\Support\Facades\Schema::hasColumn('links', 'is_disabled')) {
            $iconQuery->where('is_disabled', false);
        }
        $icons = $iconQuery->get();
    }
@endphp
@if(count($icons) > 0)
<div class="hub-social">
    @foreach($icons as $icon)
    <a class="hub-social-link" rel="noopener noreferrer nofollow ugc" href="{{ $icon->link }}" title="{{ucfirst($icon->title)}}" aria-label="{{ucfirst($icon->title)}}" @if((UserData::getData($userinfo->id, 'links-new-tab') != false))target="_blank"@endif><i id="{{ $icon->id }}" class="button-click fa-brands fa-{{$icon->title}}" aria-hidden="true"></i></a>
    @endforeach
</div>
@endif
