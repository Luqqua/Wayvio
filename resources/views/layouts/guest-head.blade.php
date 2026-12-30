{{-- Head of every page without the dashboard frame: auth pages, report, linkinfo, pages, maintenance --}}
<meta name="viewport" content="width=device-width, initial-scale=1">
@if(file_exists(base_path("assets/wayvio/images/").findFile('favicon')))
<link rel="icon" type="image/png" href="{{ asset('assets/wayvio/images/'.findFile('favicon')) }}">
@else
<link rel="icon" type="image/svg+xml" href="{{ asset('assets/wayvio/images/logo.svg') }}">
@endif
<link rel="stylesheet" href="{{ asset('assets/css/hope-ui.min.css?v=2.0.0') }}">
<link rel="stylesheet" href="{{ asset('assets/external-dependencies/bootstrap-icons.css') }}">
@foreach(['assets/fonts/Geist/geist.css', 'assets/wayvio/css/tokens.css', 'assets/dashboard-themes/ui.css'] as $guestStylesheet)
<link rel="stylesheet" href="{{ asset($guestStylesheet) }}?v={{ filemtime(base_path($guestStylesheet)) }}">
@endforeach
