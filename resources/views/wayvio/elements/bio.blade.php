@if(trim(strip_tags($info->littlelink_description ?? '')) !== '')
<p class="hub-about">{{ $info->littlelink_description }}</p>
@endif
