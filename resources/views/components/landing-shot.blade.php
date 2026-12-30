{{--
  Real excerpt of the dashboard or a hub on the landing page, one set per language.
  "narrow" names the size of the version for small screens, e.g. [780, 1480], if there is one.
--}}
@props(['name', 'width', 'height', 'alt' => '', 'narrow' => null, 'front' => false])

@php
  $shotUrl = static function (string $file): string {
      $path = 'assets/landingpage/' . (str_starts_with((string) app()->getLocale(), 'de') ? 'de' : 'en') . '/' . $file . '.webp';

      return asset($path) . '?v=' . filemtime(base_path($path));
  };
@endphp
<picture>
  @if($narrow)
    <source media="(max-width: 899.98px)" srcset="{{ $shotUrl($name . '-narrow') }}" width="{{ $narrow[0] }}" height="{{ $narrow[1] }}">
  @endif
  <img @class(['shot', 'is-front' => $front]) src="{{ $shotUrl($name) }}" width="{{ $width }}" height="{{ $height }}" alt="{{ $alt }}" loading="lazy" decoding="async">
</picture>
