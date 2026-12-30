<!doctype html>
@php
  $isEn = $locale === 'en';
  $homeLocale = $isEn ? 'en' : 'de';
  $homeUrl = wayvioHomeUrl($homeLocale);
  $otherLocale = $isEn ? 'de' : 'en';

  $canonicalUrl = wayvioCanonicalUrl($meta['canonical_path']);
  $toggleUrl = url($alternates[$otherLocale] ?? ($otherLocale === 'en' ? '/blog/en' : '/blog'));
  $xDefaultPath = $alternates['de'] ?? ($alternates['en'] ?? null);

  // Shared header and footer
  $navLocale = $homeLocale;
  $footerLocale = $locale;
  $sectionBase = $homeUrl;
  $languageUrls = $isEn ? ['de' => $toggleUrl, 'en' => $canonicalUrl] : ['de' => $canonicalUrl, 'en' => $toggleUrl];
@endphp
<html lang="{{ $locale }}">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>{{ $meta['title'] }}</title>
<meta name="description" content="{{ $meta['description'] }}">
<meta name="robots" content="{{ $meta['robots'] }}">
<link rel="canonical" href="{{ $canonicalUrl }}">
@foreach($alternates as $alternateLocale => $alternatePath)
<link rel="alternate" hreflang="{{ $alternateLocale }}" href="{{ wayvioCanonicalUrl($alternatePath) }}">
@endforeach
@if($xDefaultPath !== null)
<link rel="alternate" hreflang="x-default" href="{{ wayvioCanonicalUrl($xDefaultPath) }}">
@endif
<meta property="og:site_name" content="{{ config('app.name') }}">
<meta property="og:url" content="{{ $canonicalUrl }}">
<meta property="og:type" content="{{ $meta['type'] }}">
<meta property="og:title" content="{{ $meta['title'] }}">
<meta property="og:description" content="{{ $meta['description'] }}">
<meta property="og:locale" content="{{ $isEn ? 'en_US' : 'de_DE' }}">
@if($meta['image'] !== null)
<meta property="og:image" content="{{ $meta['image'] }}">
@endif
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $meta['title'] }}">
<meta name="twitter:description" content="{{ $meta['description'] }}">
@if($meta['image'] !== null)
<meta name="twitter:image" content="{{ $meta['image'] }}">
@endif

@if(file_exists(base_path('assets/wayvio/images/').findFile('favicon')))
  <link rel="icon" type="image/png" href="{{ asset('assets/wayvio/images/'.findFile('favicon')) }}">
@else
  <link rel="icon" type="image/svg+xml" href="{{ asset('assets/wayvio/images/logo.svg') }}">
@endif

@include('layouts.public-styles')
<link rel="stylesheet" href="{{ asset('assets/fonts/GeistMono/geist-mono.css') }}?v={{ filemtime(base_path('assets/fonts/GeistMono/geist-mono.css')) }}">
@stack('blog-head')
</head>
<body>

@include('layouts.public-nav')

<main id="main" tabindex="-1">
@yield('main')
</main>

@include('layouts.public-footer')

</body>
</html>
