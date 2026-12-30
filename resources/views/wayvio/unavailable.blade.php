<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>WAYVIO</title>
    @include('wayvio.modules.inter-font')
    <link rel="stylesheet" href="{{ asset('assets/wayvio/css/hub.css') }}?v={{ filemtime(base_path('assets/wayvio/css/hub.css')) }}">
</head>
<body>
<main class="hub-offline">
    <h1>{{ __('This page is temporarily unavailable.') }}</h1>
    <p>{{ __('No content has been deleted. Access may return once the account is reactivated.') }}</p>
</main>
</body>
</html>
