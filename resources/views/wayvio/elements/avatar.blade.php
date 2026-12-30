@if(userAvatarExists($userinfo->id))
<img alt="" id="avatar" class="hub-avatar" src="{{ userAvatarUrl($userinfo->id) }}" height="128" width="128">
@endif
