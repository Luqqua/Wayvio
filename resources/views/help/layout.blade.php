<!doctype html>
@php
  // Locale detection via URL prefix
  $helpLocale = str_starts_with(request()->path(), 'help/en') ? 'en' : 'de';
  $isEn = $helpLocale === 'en';
  $homeUrl = wayvioHomeUrl($helpLocale);

  // Language toggle URL — slug mapping for articles with different DE/EN path segments
  $currentPath = request()->path();
  $slugMap = [
    'help/rechtssicherheit-dsgvo' => 'help/en/legal-gdpr',
    'help/account-abrechnung'     => 'help/en/account-billing',
    'help/seitenaufbau'           => 'help/en/page-structure',
    'help/header-modi'            => 'help/en/header-modes',
    'help/en/legal-gdpr'          => 'help/rechtssicherheit-dsgvo',
    'help/en/account-billing'     => 'help/account-abrechnung',
    'help/en/page-structure'      => 'help/seitenaufbau',
    'help/en/header-modes'        => 'help/header-modi',
  ];
  if (isset($slugMap[$currentPath])) {
    $toggleUrl = url($slugMap[$currentPath]);
  } else {
    $toggleUrl = $isEn
      ? url(preg_replace('#^help/en(/|$)#', 'help$1', $currentPath))
      : url(preg_replace('#^help(/|$)#', 'help/en$1', $currentPath));
  }

  // Canonical DE/EN paths for hreflang
  if ($isEn) {
    $deHreflang = isset($slugMap[$currentPath]) ? url($slugMap[$currentPath]) : url(preg_replace('#^help/en(/|$)#', 'help$1', $currentPath));
    $enHreflang = url()->current();
  } else {
    $deHreflang = url()->current();
    $enHreflang = isset($slugMap[$currentPath]) ? url($slugMap[$currentPath]) : url(preg_replace('#^help(/|$)#', 'help/en$1', $currentPath));
  }

  $defaultMeta = $isEn
    ? config('app.name') . ' — Help Center'
    : config('app.name') . ' — Hilfezentrum';
  $defaultDesc = $isEn
    ? 'Guides, step-by-step instructions and answers — from your first block stack to white-label agency setup.'
    : 'Anleitungen, Schritt-für-Schritt-Guides und Antworten — für deinen ersten Block-Stapel bis zum White-Label-Setup für Agenturen.';

  $metaTitle = html_entity_decode(trim($__env->yieldContent('meta_title', $defaultMeta)), ENT_QUOTES);
  $metaDescription = html_entity_decode(trim($__env->yieldContent('meta_description', $defaultDesc)), ENT_QUOTES);
  $canonicalUrl = trim($__env->yieldContent('meta_canonical', url()->current()));

  // Shared header and footer
  $navLocale = $footerLocale = $helpLocale;
  $sectionBase = $homeUrl;
  $languageUrls = $isEn ? ['de' => $toggleUrl, 'en' => url()->current()] : ['de' => url()->current(), 'en' => $toggleUrl];
@endphp
<html lang="{{ $helpLocale }}">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>{{ $metaTitle }}</title>
<meta name="description" content="{{ $metaDescription }}">
<meta name="robots" content="index,follow">
<link rel="canonical" href="{{ $canonicalUrl }}">
<link rel="alternate" hreflang="de" href="{{ $deHreflang }}">
<link rel="alternate" hreflang="en" href="{{ $enHreflang }}">
<meta property="og:url" content="{{ $canonicalUrl }}">
<meta property="og:type" content="article">
<meta property="og:title" content="{{ $metaTitle }}">
<meta property="og:description" content="{{ $metaDescription }}">
<meta property="og:locale" content="{{ $helpLocale }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $metaTitle }}">
<meta name="twitter:description" content="{{ $metaDescription }}">

@if(file_exists(base_path('assets/wayvio/images/').findFile('favicon')))
  <link rel="icon" type="image/png" href="{{ asset('assets/wayvio/images/'.findFile('favicon')) }}">
@else
  <link rel="icon" type="image/svg+xml" href="{{ asset('assets/wayvio/images/logo.svg') }}">
@endif

@include('layouts.public-styles')
<link rel="stylesheet" href="{{ asset('assets/fonts/GeistMono/geist-mono.css') }}?v={{ filemtime(base_path('assets/fonts/GeistMono/geist-mono.css')) }}">
@stack('help-head')
</head>
<body>

@include('layouts.public-nav')

<main id="main" tabindex="-1">
@yield('main')
</main>

@include('layouts.public-footer')
@stack('help-scripts')

@include('layouts.autofill-strict-off')
</body>
</html>
