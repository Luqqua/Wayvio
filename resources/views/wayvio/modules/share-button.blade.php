<?php use App\Models\UserData; ?>

@php
    $ShowShrBtn = config('advanced-config.display_share_button');

    if ($ShowShrBtn === 'false') {
        $showShareButton = false;
    } elseif ($ShowShrBtn === 'user') {
        $showShareButton = !empty($userinfo->littlelink_name);
    } else {
        $showShareButton = UserData::getData($userinfo->id, 'disable-sharebtn') != "true";
    }
@endphp

@if($showShareButton)
<button type="button" class="hub-share share-button" data-share="{{url()->current()}}" aria-label="{{__('messages.Share this page')}}">
  <i class="bi bi-share" aria-hidden="true"></i>
  <span>{{__('messages.Share')}}</span>
</button>
<script>const shareButtons=document.querySelectorAll(".share-button");shareButtons.forEach((e=>{e.addEventListener("click",(()=>{const r=e.dataset.share;navigator.share?navigator.share({title:"{{__('messages.Share this page')}}",url:r}).catch((e=>console.error("Error:",e))):navigator.clipboard.writeText(r).then((()=>{alert("{{__('messages.URL has been copied to your clipboard!')}}")})).catch((e=>{alert("Error",e)}))}))}));</script>
@endif
