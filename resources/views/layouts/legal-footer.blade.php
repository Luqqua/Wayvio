@php
  $publicLegalLinks = legalDocumentLinks((string) app()->getLocale());
  $legalLocale = $publicLegalLinks['locale'];
  $footerIsEn = $legalLocale === 'en';
  $footerLabels = [
    'agb' => $footerIsEn ? 'Terms' : 'AGB',
    'avv' => $footerIsEn ? 'DPA' : 'AVV',
    'privacy' => $footerIsEn ? 'Privacy' : 'Datenschutz',
    'imprint' => $footerIsEn ? 'Imprint' : 'Impressum',
    'contact' => $footerIsEn ? 'Contact' : 'Kontakt',
    'help' => $footerIsEn ? 'Help Center' : 'Hilfecenter',
    'blog' => 'Blog',
    'license' => $footerIsEn ? 'Source code & license' : 'Quellcode & Lizenz',
  ];
  $helpCenterUrl = $footerIsEn
    ? (Route::has('help.en.index') ? route('help.en.index') : '')
    : (Route::has('help.index') ? route('help.index') : '');
  $blogUrl = $footerIsEn
    ? (Route::has('blog.en.index') ? route('blog.en.index') : '')
    : (Route::has('blog.index') ? route('blog.index') : '');
  $contactUrl = (string) ($publicLegalLinks['imprint'] ?? '');
@endphp
<footer class="wv-footer">
    <ul>
      @foreach([
        [$publicLegalLinks['agb'], $footerLabels['agb']],
        [$publicLegalLinks['avv'], $footerLabels['avv']],
        [$publicLegalLinks['privacy'], $footerLabels['privacy']],
        [$publicLegalLinks['imprint'], $footerLabels['imprint']],
        [$contactUrl, $footerLabels['contact']],
        [$helpCenterUrl, $footerLabels['help']],
        [$blogUrl, $footerLabels['blog']],
      ] as [$footerUrl, $footerLabel])
        @if($footerUrl !== '')<li><a href="{{ $footerUrl }}">{{ $footerLabel }}</a></li>@endif
      @endforeach
      <li><a href="https://github.com/Luqqua/wayvio" target="_blank" rel="noreferrer">{{ $footerLabels['license'] }}</a></li>
      <li><a href="{{ route('contract.cancel') }}">{{ __('contract.termination.button', [], $legalLocale) }}</a></li>
      <li><a href="{{ route('contract.withdraw') }}">{{ __('contract.withdrawal.button', [], $legalLocale) }}</a></li>
    </ul>
    <span>&copy; {{ date('Y') }} {{ strtoupper((string) config('app.name')) }}</span>
</footer>
