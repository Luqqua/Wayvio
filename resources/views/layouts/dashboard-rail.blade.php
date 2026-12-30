@php
  $navSegment = (string) request()->segment(2);
  $railLogo = findFile('avatar');
  $railHasOwnLogo = file_exists(base_path('assets/wayvio/images/').$railLogo);

  $railGlobal = array_filter([
    ['bi-columns-gap', __('messages.Dashboard'), route('panelIndex'), request()->routeIs('panelIndex')],
    ['bi-credit-card', __('Subscription'), url('/dashboard/subscription'), $navSegment === 'subscription'],
    $isAgencyAccount ? ['bi-collection', __('Hubs'), route('agency.hubs.index'), request()->routeIs('agency.hubs.index')] : null,
  ]);

  $railHubGroups = [
    [
      ['bi-card-image', __('Sidebar: Header'), url('/studio/header'), $navSegment === 'header'],
      ['bi-palette', __('Sidebar: Design'), url('/studio/theme'), $navSegment === 'theme'],
      ['bi-graph-up', __('Analytics'), url('/dashboard/analytics'), request()->is('dashboard/analytics')],
    ],
    [
      ['bi-plus-square', __('messages.Add Link'), route('showButtons', ['page_id' => $activeContextPageId]), $navSegment === 'add-link'],
      ['bi-stack', __('messages.Links'), url('/studio/links'), in_array($navSegment, ['links', 'edit-link'], true)],
    ],
    array_filter([
      ['bi-sliders', __('Sidebar: Page Settings'), url('/studio/page-settings'), in_array($navSegment, ['page-settings', 'page', 'no_page_name', 'behavior'], true)],
      ['bi-globe2', 'Domain', route($isAgencyAccount ? 'domains.hub.page' : 'domains.page'), request()->routeIs($isAgencyAccount ? 'domains.hub.page' : 'domains.page')],
      (bool) config('app.enable_button_editor', true)
        ? ['bi-menu-button', __('Sidebar: Buttons'), url('/studio/button-editor'), $navSegment === 'button-editor']
        : null,
      ['bi-ui-checks', __('Forms'), route('forms.dashboard'), request()->routeIs('forms.dashboard*')],
      ['bi-code-square', __('Sidebar: Meta Tag'), url('/studio/meta'), $navSegment === 'meta'],
      ['bi-file-text', __('Sidebar: Legal'), route('showLegal', ['page_id' => $activeContextPageId]), $navSegment === 'legal'],
    ]),
  ];
@endphp
<aside class="wv-rail wv-on-rail" id="wv-rail">
  <div class="wv-rail-head">
    <a href="{{ route('panelIndex') }}" class="wv-rail-brand">
      <img src="{{ asset('assets/wayvio/images/'.($railHasOwnLogo ? $railLogo : 'logo-reversed.svg')) }}" alt="" height="30">
      <span>{{ strtoupper((string) config('app.name')) }}</span>
    </a>
    <button type="button" class="wv-rail-icon d-none d-lg-inline-flex" data-wv-rail-collapse aria-expanded="true" aria-controls="wv-rail" aria-label="{{ __('messages.shell.rail_collapse') }}"><i class="bi bi-layout-sidebar" aria-hidden="true"></i></button>
    <button type="button" class="wv-rail-icon d-lg-none" data-wv-rail-close aria-label="{{ __('messages.shell.menu_close') }}"><i class="bi bi-x-lg" aria-hidden="true"></i></button>
  </div>

  <nav class="wv-rail-body" aria-label="{{ __('messages.shell.menu') }}">
    <ul>
      <li class="wv-rail-heading">{{ $isAgencyAccount ? __('Global') : __('messages.Home') }}</li>
      @foreach($railGlobal as $railItem)
        @include('layouts.dashboard-rail-link', ['item' => $railItem])
      @endforeach
      @includeIf('modules.CustomDomains.views.sidebar-entry')

      @if($isAgencyAccount)
        @includeIf('partials.agency-context-switcher', [
            'isAgencyAccount' => $isAgencyAccount,
            'agencyHubs' => $agencyHubs,
            'agencySidebar' => $agencySidebar,
            'agencySlots' => $agencySlots,
        ])
      @endif

      <li class="wv-rail-heading">{{ $isAgencyAccount ? __('Selected hub') : __('messages.Personalization') }}</li>
      @foreach($railHubGroups as $railGroup)
        @if(!$loop->first)<li class="wv-rail-gap" aria-hidden="true"></li>@endif
        @foreach($railGroup as $railItem)
          @include('layouts.dashboard-rail-link', ['item' => $railItem])
        @endforeach
      @endforeach

      <li class="wv-rail-heading">{{ __('Help') }}</li>
      @include('layouts.dashboard-rail-link', ['item' => ['bi-life-preserver', __('Help center'), route('help.index'), request()->routeIs('help.*')]])
    </ul>
  </nav>

  <div class="wv-rail-foot">
    <ul>
      @include('layouts.dashboard-rail-link', ['item' => ['bi-gear', __('messages.Settings'), url('/studio/profile'), $navSegment === 'profile']])
      <li>
        <form action="{{ route('logout') }}" method="post">
          @csrf
          <button type="submit" class="wv-rail-link"><i class="bi bi-box-arrow-right" aria-hidden="true"></i><span>{{ __('messages.Logout') }}</span></button>
        </form>
      </li>
    </ul>
    <div class="wv-scheme" role="group" aria-label="{{ __('messages.Scheme') }}">
      @foreach(['auto' => ['bi-circle-half', __('messages.Auto')], 'light' => ['bi-sun', __('messages.Light')], 'dark' => ['bi-moon', __('messages.Dark')]] as $schemeValue => [$schemeIcon, $schemeLabel])
        <button type="button" data-setting="color-mode" data-name="color" data-value="{{ $schemeValue }}" aria-pressed="false" aria-label="{{ $schemeLabel }}" title="{{ $schemeLabel }}"><i class="bi {{ $schemeIcon }}" aria-hidden="true"></i></button>
      @endforeach
    </div>
  </div>
</aside>
