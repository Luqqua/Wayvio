@foreach(['assets/fonts/Geist/geist.css', 'assets/wayvio/css/tokens.css', 'assets/wayvio/css/public.css'] as $publicStylesheet)
<link rel="stylesheet" href="{{ asset($publicStylesheet) }}?v={{ filemtime(base_path($publicStylesheet)) }}">
@endforeach
