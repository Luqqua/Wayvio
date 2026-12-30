@php
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Schema;
$ownerUser = Auth::user();
$agencyContext = app(\App\Services\Agency\AgencyHubContext::class);
$agencySidebar = $ownerUser ? $agencyContext->sidebarData($ownerUser, request()) : [
    'is_agency' => false,
    'active_user' => null,
    'hubs' => collect(),
    'slots' => ['used' => 0, 'total' => 1],
];
$activeEditorUser = $agencySidebar['active_user'] ?? $ownerUser;
$usrhandl = $activeEditorUser?->littlelink_name ?? $ownerUser?->littlelink_name;
$isAgencyAccount = (bool) ($agencySidebar['is_agency'] ?? false);
$agencyHubs = $agencySidebar['hubs'] ?? collect();
$agencySlots = $agencySidebar['slots'] ?? ['used' => 0, 'total' => 1];
$domainUrlResolver = app(\App\Services\Domains\DomainUrlResolver::class);
$profileUrl = ($ownerUser && $activeEditorUser)
    ? $domainUrlResolver->previewUrlForEditor($ownerUser, $activeEditorUser)
    : url('/');
$clearClientPrefs = config('branding.dashboard.clear_client_prefs', true);
$activeContextPageId = (int) ($agencySidebar['active_user_id'] ?? ($activeEditorUser?->id ?? $ownerUser?->id ?? 0));
$publicationColumnsReady = Schema::hasTable('users') && Schema::hasColumn('users', 'is_published');
$activeEditorPublished = !$publicationColumnsReady || (bool) ($activeEditorUser?->is_published ?? false);
$canPublishActiveHub = $publicationColumnsReady
    && !$activeEditorPublished
    && $ownerUser
    && $activeEditorUser
    && app(\App\Services\Hubs\HubPublicationService::class)->canManagePublication($ownerUser, $activeEditorUser);
@endphp
<!doctype html>
@include('layouts.lang')
  <head>
    <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
      <title>{{ strtoupper((string) config('app.name')) }}</title>

      <script src="{{asset('assets/js/detect-dark-mode.js')}}"></script>
      
      <base href="{{url()->current()}}" />

	  @include('layouts.analytics')
	  @stack('sidebar-stylesheets')
    @php
    // Update the 'updated_at' timestamp for the currently authenticated user
    if (auth()->check()) {
        $user = auth()->user();
        $user->touch();
    }
    @endphp

      <!-- Favicon -->
      @if(file_exists(base_path("assets/wayvio/images/").findFile('favicon')))
      <link rel="icon" type="image/png" href="{{ asset('assets/wayvio/images/'.findFile('favicon')) }}">
      @else
      <link rel="icon" type="image/svg+xml" href="{{ asset('assets/wayvio/images/logo.svg') }}">
      @endif
      
      <!-- Library / Plugin Css Build -->
      <link rel="stylesheet" href="{{asset('assets/css/core/libs.min.css')}}" />
      
      <!-- Aos Animation Css -->
      <link rel="stylesheet" href="{{asset('assets/vendor/aos/dist/aos.css')}}" />
      
      @include('layouts.fonts')
      
      <!-- Hope Ui Design System Css -->
      <link rel="stylesheet" href="{{asset('assets/css/hope-ui.min.css?v=2.0.0')}}" />
      
      <!-- Custom Css -->
      <link rel="stylesheet" href="{{asset('assets/css/custom.min.css?v=2.0.0')}}" />
      
      <!-- Dark Css -->
      <link rel="stylesheet" href="{{asset('assets/css/dark.min.css?v=2.0.1')}}" />
      
      <!-- RTL Css -->
      <link rel="stylesheet" href="{{asset('assets/css/rtl.min.css')}}" />
      
	  <meta name="csrf-token" content="{{ csrf_token() }}">
		  <link rel="stylesheet" href="{{ asset('assets/wayvio/css/hover-min.css') }}">
		  <link rel="stylesheet" href="{{ asset('assets/wayvio/css/animate.css') }}">
		  <link rel="stylesheet" href="{{ asset('assets/external-dependencies/bootstrap-icons.css') }}">

      <!-- Wayvio design system, always last -->
      @foreach(['assets/fonts/Geist/geist.css', 'assets/wayvio/css/tokens.css', 'assets/dashboard-themes/ui.css'] as $dashboardStylesheet)
      <link rel="stylesheet" href="{{ asset($dashboardStylesheet) }}?v={{ filemtime(base_path($dashboardStylesheet)) }}">
      @endforeach

	  </head>
  <body class="wv-shell">
    @include('layouts.color-mode')
    <a class="wv-skip" href="{{ url()->full() }}#wv-content">{{ __('messages.shell.skip_to_content') }}</a>

    @include('layouts.dashboard-rail')
    <div class="wv-scrim" data-wv-rail-close></div>

    <main class="main-content" id="wv-content" tabindex="-1">
      @include('layouts.dashboard-topbar')

      @yield('content')

      @include('layouts.legal-footer')
    </main>

    @include('layouts.confirm-dialog')
    <div class="wv-toasts" id="wv-toasts" role="status" aria-live="polite"></div>

      <div class="modal fade" id="staticBackdrop" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content">
              <div class="modal-header">
                  <h2 class="modal-title" id="staticBackdropLabel">{{__('messages.Scan QR Code')}}</h2>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('messages.Close') }}"></button>
              </div>
              @php
              try {
                $redirectURL = url('/u/' . ($activeEditorUser?->id ?? Auth::user()->id));

                $argValues = config('advanced-config.qr_code_gradient') ?? [0, 0, 0, 0, 0, 0, 'diagonal'];
                list($arg1, $arg2, $arg3, $arg4, $arg5, $arg6, $arg7) = $argValues;

                if (extension_loaded('imagick')) {
                  $imgSrc = QrCode::format('png')->gradient($arg1, $arg2, $arg3, $arg4, $arg5, $arg6, $arg7)->eye('circle')->style('round')->size(1000)->generate($redirectURL);
                  $imgSrc = base64_encode($imgSrc);
                  $imgSrc = 'data:image/png;base64,' . $imgSrc;
                  $imgType = 'png';
                } else {
                  $imgSrc = QrCode::gradient($arg1, $arg2, $arg3, $arg4, $arg5, $arg6, $arg7)->eye('circle')->style('round')->size(1000)->generate($redirectURL);
                  $imgSrc = base64_encode($imgSrc);
                  $imgSrc = 'data:image/svg+xml;base64,' . $imgSrc;
                  $imgType = 'svg';
                }

              } catch(exception $e) {
                $imgSrc = url('/assets/wayvio/images/themes/no-preview.png');
                $imgType = NULL;
              }
              @endphp
              <div class="modal-body">
                <img id="generatedImage" draggable="false" src="{{ $imgSrc ?? '' }}" alt="{{ __('messages.QR Code') }}: {{ $redirectURL ?? '' }}" class="wv-qr">
              </div>
              <div class="modal-footer">
                  <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">{{__('messages.Close')}}</button>
                @if($imgType == 'png')
                  <button type="button" class="btn btn-primary" id="downloadButton" data-filename="qr-code-{{ $usrhandl ?: 'wayvio' }}.png">{{__('messages.Download')}}</button>
                @endif
              </div>
          </div>
      </div>
      </div>

    <script>
      window.WV_SHELL = {
        labels: {
          share: @json(__('messages.Share your profile')),
          copied: @json(__('messages.Text copied to clipboard!')),
          copyFailed: @json(__('messages.Error copying text:')),
          shareFailed: @json(__('Something went wrong.')),
          collapse: @json(__('messages.shell.rail_collapse')),
          expand: @json(__('messages.shell.rail_expand')),
        },
      };
      @if($clearClientPrefs)
      ['sidebar','sidebarType','sidebar-style','colorcustom-mode','colorcustominfo-mode','colorcustomchart-mode'].forEach((key) => {
        try { localStorage.removeItem(key); } catch (e) {}
      });
      @endif
    </script>
    <script src="{{ asset('assets/js/dashboard-shell.js') }}?v={{ filemtime(base_path('assets/js/dashboard-shell.js')) }}"></script>

    <!-- App Bundle Script (Alpine.js, axios) -->
    <script src="{{ asset('js/app.js') }}" defer></script>

    <!-- Library Bundle Script -->
    <script src="{{asset('assets/js/core/libs.min.js')}}"></script>
    
    <!-- External Library Bundle Script -->
    <script src="{{asset('assets/js/core/external.min.js')}}"></script>
    
    <!-- Widgetchart Script -->
    <script src="{{asset('assets/js/charts/widgetcharts.js')}}"></script>
    
    <!-- mapchart Script -->
    <script src="{{asset('assets/js/charts/vectore-chart.js')}}"></script>
    <script src="{{asset('assets/js/charts/dashboard.js')}}" ></script>
    
    <!-- fslightbox Script -->
    <script src="{{asset('assets/js/plugins/fslightbox.js')}}"></script>
    
    <!-- Settings Script -->
    <script src="{{asset('assets/js/plugins/setting.js')}}"></script>

    
    <!-- Slider-tab Script -->
    <script src="{{asset('assets/js/plugins/slider-tabs.js')}}"></script>
    
    <!-- Form Wizard Script -->
    <script src="{{asset('assets/js/plugins/form-wizard.js')}}"></script>
    
    <!-- AOS Animation Plugin-->
    <script src="{{asset('assets/vendor/aos/dist/aos.js')}}"></script>
    
    <!-- App Script -->
    <script src="{{asset('assets/js/hope-ui.js')}}" defer></script>
    
    <!-- Flatpickr Script -->
    <script src="{{asset('assets/vendor/flatpickr/dist/flatpickr.min.js')}}"></script>
    <script src="{{asset('assets/js/plugins/flatpickr.js')}}" defer></script>
    
    <script src="{{asset('assets/js/plugins/prism.mini.js')}}"></script>


    @include('layouts.autofill-strict-off')

<script src="{{ asset('assets/js/Sortable.min.js') }}"></script>
<script src="{{ asset('assets/js/jquery-block-ui.js') }}"></script>
<script src="{{ asset('assets/js/main-dashboard.js') }}?v={{ filemtime(base_path('assets/js/main-dashboard.js')) }}"></script>

@stack('sidebar-scripts')

  </body>
</html>