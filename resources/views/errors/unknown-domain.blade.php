@php
    // The host is not trusted here: no url(), asset() or route(), they need it.
    app()->setLocale(\App\Http\Middleware\SetLocale::browserLocale(request()));
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>{{ __('messages.unknown_domain.title') }}</title>
    <link rel="icon" href="data:,">
    <link rel="stylesheet" href="/assets/fonts/Inter/inter.css?v={{ filemtime(base_path('assets/fonts/Inter/inter.css')) }}">
    <link rel="stylesheet" href="/assets/wayvio/css/hub.css?v={{ filemtime(base_path('assets/wayvio/css/hub.css')) }}">
</head>
<body>
<main class="hub-offline">
    <h1>{{ __('messages.unknown_domain.title') }}</h1>
    <p>{{ __('messages.unknown_domain.text') }}</p>
</main>
</body>
</html>
