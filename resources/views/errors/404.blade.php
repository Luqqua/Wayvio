@php
    // Shown on wayvio.de and on the domains of customers, so it names no provider.
    // An address without a route never reaches the middleware that picks the language.
    if (!request()->attributes->has('locale')) {
        app()->setLocale(\App\Http\Middleware\SetLocale::browserLocale(request()));
    }
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>{{ __('messages.not_found.title') }}</title>
    <link rel="icon" href="data:,">
    @include('wayvio.modules.inter-font')
    <link rel="stylesheet" href="{{ asset('assets/wayvio/css/hub.css') }}?v={{ filemtime(base_path('assets/wayvio/css/hub.css')) }}">
</head>
<body>
<main class="hub-offline">
    <h1>{{ __('messages.not_found.title') }}</h1>
    <p>{{ __('messages.not_found.text') }}</p>
    @if (request()->path() !== '/')
        <p><a href="/">{{ __('messages.not_found.home') }}</a></p>
    @endif
</main>
</body>
</html>
