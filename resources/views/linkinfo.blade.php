@php
  $ownLogo = findFile('avatar');
  $hubUrl = url('/'.$userData->littlelink_name);
@endphp
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <title>{{ env('CUSTOM_META_TAGS') == 'true' && config('advanced-config.title') != '' ? config('advanced-config.title') : strtoupper((string) config('app.name')) }}</title>
  @include('layouts.guest-head')
</head>
<body class="wv-sheet">
@include('layouts.color-mode')

<header class="wv-sheet-head">@include('layouts.brand', ['brandUrl' => route('panelIndex')])</header>

<main class="wv-linkinfo">
  <div class="wv-linkinfo-link">
    <h1>{{ url('/going/'.$linkID) }}</h1>
    <p>
      <i class="bi bi-arrow-return-right" aria-hidden="true"></i>
      <a href="{{ $link }}">{{ $link }}</a>
    </p>
  </div>

  <div class="card wv-linkinfo-hub">
    @if(userAvatarExists($id))
      <img src="{{ userAvatarUrl($id) }}" alt="" width="72" height="72">
    @elseif(file_exists(base_path('assets/wayvio/images/'.$ownLogo)))
      <img src="{{ asset('assets/wayvio/images/'.$ownLogo) }}" alt="" width="72" height="72">
    @else
      <img class="wv-on-light" src="{{ asset('assets/wayvio/images/logo.svg') }}" alt="" width="72" height="72">
      <img class="wv-on-dark" src="{{ asset('assets/wayvio/images/logo-reversed.svg') }}" alt="" width="72" height="72">
    @endif
    <h2>{{ $userData->name }}</h2>
    <p><a href="{{ $hubUrl }}">{{ $hubUrl }}</a></p>
    @if((string) $userData->littlelink_description !== '')<p>{{ $userData->littlelink_description }}</p>@endif
  </div>
</main>

@include('layouts.legal-footer')

@include('layouts.autofill-strict-off')
</body>
</html>
