{{-- Footer of the public pages. Expects: $footerLocale, $homeUrl. --}}
@php
  $footerLegalLinks = legalDocumentLinks($footerLocale);
  $footerIsEnglish = $footerLegalLinks['locale'] === 'en';
  $footerHelpRoute = $footerIsEnglish ? 'help.en.index' : 'help.index';
  $footerBlogRoute = $footerIsEnglish ? 'blog.en.index' : 'blog.index';
  $footerLinks = array_filter([
      ['url' => (string) $footerLegalLinks['agb'], 'label' => $footerIsEnglish ? 'Terms' : 'AGB'],
      ['url' => (string) $footerLegalLinks['avv'], 'label' => $footerIsEnglish ? 'DPA' : 'AVV'],
      ['url' => (string) $footerLegalLinks['privacy'], 'label' => $footerIsEnglish ? 'Privacy' : 'Datenschutz'],
      ['url' => (string) $footerLegalLinks['imprint'], 'label' => $footerIsEnglish ? 'Imprint' : 'Impressum'],
      ['url' => (string) $footerLegalLinks['imprint'], 'label' => $footerIsEnglish ? 'Contact' : 'Kontakt'],
      ['url' => Route::has($footerHelpRoute) ? route($footerHelpRoute) : '', 'label' => $footerIsEnglish ? 'Help Center' : 'Hilfecenter'],
      ['url' => Route::has($footerBlogRoute) ? route($footerBlogRoute) : '', 'label' => 'Blog'],
  ], static fn (array $link): bool => $link['url'] !== '');
@endphp
<footer class="site-footer">
  <div class="container footer-inner">
    <div class="footer-brand">
      <a href="{{ $homeUrl }}" class="logo">
        <img src="{{ asset('assets/wayvio/images/logo-reversed.svg') }}" width="24" height="24" alt="" aria-hidden="true">
        WAYVIO
      </a>
      <span>© {{ date('Y') }}</span>
    </div>
    <div class="footer-links">
      @foreach($footerLinks as $footerLink)
        <a href="{{ $footerLink['url'] }}">{{ $footerLink['label'] }}</a>
      @endforeach
      <a href="https://github.com/Luqqua/wayvio" target="_blank" rel="noreferrer">{{ $footerIsEnglish ? 'Source code & license' : 'Quellcode & Lizenz' }}</a>
      <a href="{{ route('contract.cancel') }}">{{ __('contract.termination.button', [], $footerLegalLinks['locale']) }}</a>
      <a href="{{ route('contract.withdraw') }}">{{ __('contract.withdrawal.button', [], $footerLegalLinks['locale']) }}</a>
    </div>
    <div class="footer-origin">Made in Germany 🇩🇪</div>
  </div>
</footer>
