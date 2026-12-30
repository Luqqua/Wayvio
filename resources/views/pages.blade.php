<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <title>{{ ucfirst(Request::segment(2)) }} - {{ strtoupper((string) config('app.name')) }}</title>
  @include('layouts.analytics')
  @include('layouts.guest-head')
</head>
<body class="wv-sheet">
@include('layouts.color-mode')

<header class="wv-sheet-head">@include('layouts.brand')</header>

<main class="wv-sheet-text">
  <h1>{{ footer(ucfirst($name)) }}</h1>
  {!! $data['page']->$name !!}
</main>

@include('layouts.legal-footer')
</body>
</html>
