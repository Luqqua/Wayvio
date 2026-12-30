{{--
  Header of the public pages.
  Expects: $navLocale ('de'|'en'), $homeUrl, $sectionBase ('' on the landing page, otherwise $homeUrl),
  $languageUrls (['de' => url, 'en' => url]). The page needs an element with the id "main" for the skip link.
--}}
@php
  $navIsGerman = $navLocale === 'de';
  $navHelpRoute = $navIsGerman ? 'help.index' : 'help.en.index';
  $navLoginEnabled = Route::has('login');
  $navRegisterEnabled = app(\App\Services\Security\RegistrationGate::class)->isOpen();
@endphp
<a class="skip-link" href="#main">{{ __('Skip to content', [], $navLocale) }}</a>
<header class="nav" id="site-nav">
  <div class="container nav-inner">
    <a href="{{ $homeUrl }}" class="logo">
      <img src="{{ asset('assets/wayvio/images/logo_color.svg') }}" width="28" height="28" alt="" aria-hidden="true">
      WAYVIO
    </a>
    <button type="button" class="btn btn-ghost nav-toggle" aria-expanded="false" aria-controls="nav-panel" hidden>
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path class="bar-top" d="M4 8h16"/><path class="bar-bottom" d="M4 16h16"/></svg>
      {{ $navIsGerman ? 'Menü' : 'Menu' }}
    </button>
    <div class="nav-panel" id="nav-panel">
      <nav class="nav-links" aria-label="{{ $navIsGerman ? 'Menü' : 'Menu' }}">
        <a href="{{ $sectionBase }}#showcase">{{ __('Examples', [], $navLocale) }}</a>
        <a href="{{ $sectionBase }}#features">{{ __('Features', [], $navLocale) }}</a>
        <a href="{{ $sectionBase }}#agencies">{{ __('For agencies', [], $navLocale) }}</a>
        <a href="{{ $sectionBase }}#pricing">{{ __('Pricing', [], $navLocale) }}</a>
        @if(Route::has($navHelpRoute))
          <a href="{{ route($navHelpRoute) }}"{!! request()->routeIs('help.*') ? ' class="active"' : '' !!}>{{ __('Help center', [], $navLocale) }}</a>
        @endif
      </nav>
      <div class="lang-toggle" role="group" aria-label="{{ $navIsGerman ? 'Sprache' : 'Language' }}">
        @foreach($languageUrls as $languageCode => $languageUrl)
          @if($languageCode === $navLocale)
            <span class="active-lang" aria-current="true">{{ strtoupper($languageCode) }}</span>
          @else
            <a href="{{ $languageUrl }}" hreflang="{{ $languageCode }}">{{ strtoupper($languageCode) }}</a>
          @endif
        @endforeach
      </div>
      <div class="nav-cta">
        @auth
          <a href="{{ url('dashboard') }}" class="btn btn-outline">Dashboard</a>
        @else
          @if($navLoginEnabled)
            <a href="{{ route('login', ['lang' => $navLocale]) }}" class="btn btn-ghost">{{ __('Sign in', [], $navLocale) }}</a>
          @endif
          @if($navRegisterEnabled)
            <a href="{{ route('register', ['lang' => $navLocale]) }}" class="btn btn-outline">{{ __('Register', [], $navLocale) }}</a>
          @endif
        @endauth
      </div>
    </div>
  </div>
</header>
<script>
  (() => {
    const nav = document.getElementById('site-nav');
    const toggle = nav.querySelector('.nav-toggle');
    const setOpen = (open) => {
      nav.classList.toggle('is-open', open);
      toggle.setAttribute('aria-expanded', String(open));
    };
    toggle.hidden = false;
    nav.classList.add('has-toggle');
    toggle.addEventListener('click', () => setOpen(!nav.classList.contains('is-open')));
    nav.querySelector('.nav-panel').addEventListener('click', (event) => {
      if (event.target.closest('a')) { setOpen(false); }
    });
    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape' && nav.classList.contains('is-open')) {
        setOpen(false);
        toggle.focus();
      }
    });
    document.addEventListener('click', (event) => {
      if (!nav.contains(event.target)) { setOpen(false); }
    });
  })();
</script>
