<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <title>{{ env('CUSTOM_META_TAGS') == 'true' && config('advanced-config.title') != '' ? config('advanced-config.title') : config('app.name') }}</title>
  @include('layouts.analytics')
  @include('layouts.guest-head')
  @if(env('CUSTOM_META_TAGS') == 'true')
    @include('layouts.meta')
  @endif
</head>
<body>
@include('layouts.color-mode')

<main class="wv-access wv-maintenance">
  @include('layouts.brand', ['brandUrl' => url('')])
  <h1>{{ __('messages.Maintenance Mode') }}</h1>
  <p>{{ __('messages.We are performing scheduled site maintenance at this time') }}</p>
  <p>{{ __('messages.Please check back with us later') }}</p>
</main>
</body>
</html>
