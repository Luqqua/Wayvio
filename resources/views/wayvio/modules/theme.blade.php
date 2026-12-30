@php
// Theme Config
if (!function_exists('theme')) {
  function theme($key){
$key = trim($key);
$file = base_path('themes/' . $GLOBALS['themeName'] . '/config.php');
  if (file_exists($file)) {
    $config = include $file;
  if (isset($config[$key])) {
    return $config[$key];
}}
return null;}
}

// Theme Custom Asset
if (!function_exists('themeAsset')) {
function themeAsset($path){
$path = url('themes/' . $GLOBALS['themeName'] . '/extra/custom-assets/' . $path);
return $path;}
}

foreach ($information as $info) {
  $GLOBALS['themeName'] = $info->theme ?: (config('branding.public.theme') ?? 'default');
}

$themeName = (string) ($GLOBALS['themeName'] ?? 'default');
$usesTheme = $info->theme != '' && $info->theme != 'default';
$hubAppearance = $hubAppearance ?? hubAppearance($userinfo->id ?? null, $themeName);
$hubBackground = $hubAppearance->background;
$themeVariantCssUrl = resolveTemplateVariantForUser($userinfo->id ?? null, $themeName)['css_url'] ?? null;
@endphp

@push('wayvio-head-end')
@if(theme('enable_custom_code') == "true" and theme('enable_custom_head') == "true" and env('ALLOW_CUSTOM_CODE_IN_THEMES') == 'true')@include($GLOBALS['themeName'] . '.extra.custom-head')@endif
@if($usesTheme)

  <!-- Wayvio Theme: "{{$info->theme}}" -->

  <link rel="stylesheet" href="{{ versionedThemeUrl($info->theme . '/skeleton-auto.css') }}">
@endif
@if($themeVariantCssUrl)
  <link rel="stylesheet" href="{{ $themeVariantCssUrl }}">
@endif
  @include('wayvio.modules.inter-font')
  <link rel="stylesheet" href="{{ asset('assets/wayvio/css/hub.css') }}?v={{ filemtime(base_path('assets/wayvio/css/hub.css')) }}">
  <style>
    :root { {{ $hubAppearance->variables() }} }
@if($hubBackground['type'] !== 'theme')
    html { background: {{ $hubBackground['stops'] !== [] && $hubBackground['type'] === 'gradient' ? $hubBackground['stops'][0] : $hubBackground['color'] }} !important; }
@endif
  </style>
  @includeIf('wayvio.modules.typography')
@endpush

@push('wayvio-body-start')
@if(theme('enable_custom_code') == "true" and theme('enable_custom_body') == "true" and env('ALLOW_CUSTOM_CODE_IN_THEMES') == 'true')@include($GLOBALS['themeName'] . '.extra.custom-body')@endif

@if($usesTheme)
    <!-- Enables parallax background animations -->
    <div class="background-container" aria-hidden="true">
    <section class="parallax-background">
@foreach(range(1, 12) as $objectNumber)
      <div id="object{{ $objectNumber }}" class="object{{ $objectNumber }}"></div>
@endforeach
    </section>
    </div>
    <!-- End of parallax background animations -->
@elseif($hubBackground['type'] === 'gradient')
    @php [$gradientAccent, $gradientBase] = $hubBackground['stops']; @endphp
    <div class="fullscreen-background is-user-gradient" aria-hidden="true" style="--ls-user-gradient-base: {{ $gradientBase }}; --ls-user-gradient-accent: {{ $gradientAccent }}; --ls-user-gradient-dark: {{ darkenHex($gradientBase, 12) }};"></div>
@elseif($hubBackground['type'] === 'image')
    <div class="fullscreen-background" aria-hidden="true" style="background-image: url('{{ $hubBackground['image_url'] }}');">
      @if($hubBackground['overlay'])
      <div class="fullscreen-background__overlay" style="background-color: {{ $hubBackground['overlay'] }};"></div>
      @endif
    </div>
@else
    <div class="fullscreen-background" aria-hidden="true" style="background-color: {{ $hubBackground['color'] }};"></div>
@endif
@endpush

@push('wayvio-body-end')
@if(theme('enable_custom_code') == "true" and theme('enable_custom_body_end') == "true" and env('ALLOW_CUSTOM_CODE_IN_THEMES') == 'true')@include($GLOBALS['themeName'] . '.extra.custom-body-end')@endif
@endpush
