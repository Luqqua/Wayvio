<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>404</title>
    @include('wayvio.modules.inter-font')
    <link rel="stylesheet" href="{{ asset('assets/wayvio/css/hub.css') }}?v={{ filemtime(base_path('assets/wayvio/css/hub.css')) }}">
</head>
<body>
<main class="hub-offline">
    <h1>{{ __('messages.hub.publish.not_available') }}</h1>
</main>
</body>
</html>
