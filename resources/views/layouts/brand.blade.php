@php
  $brandLogo = findFile('avatar');
  $brandHasOwnLogo = file_exists(base_path('assets/wayvio/images/'.$brandLogo));
@endphp
<a href="{{ $brandUrl ?? wayvioHomeUrl() }}" class="wv-brand">
  @if($brandHasOwnLogo)
    <img src="{{ asset('assets/wayvio/images/'.$brandLogo) }}" alt="" height="30">
  @else
    <img class="wv-on-light" src="{{ asset('assets/wayvio/images/logo.svg') }}" alt="" width="30" height="30">
    <img class="wv-on-dark" src="{{ asset('assets/wayvio/images/logo-reversed.svg') }}" alt="" width="30" height="30">
  @endif
  <span>{{ strtoupper((string) config('app.name')) }}</span>
</a>
