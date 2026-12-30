<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <title>{{ $title !== '' ? $title . ' - ' : '' }}{{ config('app.name') }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @include('layouts.analytics')
    @include('layouts.guest-head')
</head>
<body>
    @include('layouts.color-mode')

    {{ $slot }}

    @include('layouts.autofill-strict-off')
</body>
</html>
