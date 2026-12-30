<!doctype html>
@include('layouts.lang')
@php
  $locale = (string) app()->getLocale();
  $activeLegalLocale = in_array((string) ($legalLocale ?? ''), ['de', 'en'], true)
      ? (string) $legalLocale
      : (str_starts_with(strtolower($locale), 'en') ? 'en' : 'de');
  $legalIsEnglish = $activeLegalLocale === 'en';
  $isImprint = ($agreementType ?? '') === 'imprint';
  $versionLabel = __('Version', [], $activeLegalLocale);
  $hashLabel = __('Content hash (SHA-256)', [], $activeLegalLocale);
  $switchUrls = is_array($legalLocaleSwitchUrls ?? null) ? $legalLocaleSwitchUrls : [];
  $switchToDeUrl = (string) ($switchUrls['de'] ?? request()->fullUrlWithQuery(['legal_lang' => 'de']));
  $switchToEnUrl = (string) ($switchUrls['en'] ?? request()->fullUrlWithQuery(['legal_lang' => 'en']));

  // Shared header and footer
  $homeUrl = wayvioHomeUrl($activeLegalLocale);
  $navLocale = $footerLocale = $activeLegalLocale;
  $sectionBase = $homeUrl;
  $languageUrls = ['de' => $switchToDeUrl, 'en' => $switchToEnUrl];

  // Parse document text into readable sections
  // Format: blocks separated by blank lines; first short line of a block (no colon-value) = heading
  $docSections = [];
  if (!empty($documentText)) {
      $rawBlocks = preg_split('/\n{2,}/', trim((string) $documentText));
      foreach (($rawBlocks ?: []) as $rawBlock) {
          $block = trim((string) $rawBlock);
          if ($block === '') {
              continue;
          }
          $lines = explode("\n", $block);
          $firstLine = trim((string) ($lines[0] ?? ''));
          $restLines = array_slice($lines, 1);
          $restText = implode("\n", array_map('trim', $restLines));

          $isSingleLine = count($lines) === 1;
          $isShortFirstLine = mb_strlen($firstLine) < 55;
          $firstLineHasColon = str_contains($firstLine, ': ');
          $firstLineEndsPeriod = str_ends_with($firstLine, '.');
          $firstLineIsPlaceholder = str_starts_with($firstLine, '[');
          $looksLikeHeading = $isShortFirstLine && !$firstLineHasColon && !$firstLineEndsPeriod && !$firstLineIsPlaceholder && $firstLine !== '';
          $firstLineIsTable = preg_match('/^\|.+\|/', $firstLine);

          if ($firstLineIsTable) {
              $tableRows = [];
              foreach ($lines as $tLine) {
                  $tTrimmed = trim((string) $tLine);
                  if ($tTrimmed === '') continue;
                  if (preg_match('/^\|[\s\-|]+\|$/', $tTrimmed)) continue;
                  $tableRows[] = array_map('trim', array_slice(explode('|', $tTrimmed), 1, -1));
              }
              $docSections[] = ['type' => 'table', 'heading' => '', 'body' => '', 'rows' => $tableRows];
          } elseif ($isSingleLine && $looksLikeHeading) {
              // Standalone heading
              $docSections[] = ['type' => 'heading', 'heading' => $firstLine, 'body' => ''];
          } elseif (!$isSingleLine && $looksLikeHeading) {
              // Block with embedded heading on the first line
              $docSections[] = ['type' => 'heading_body', 'heading' => $firstLine, 'body' => $restText];
          } else {
              // Pure body text
              $docSections[] = ['type' => 'body', 'heading' => '', 'body' => $block];
          }
      }
  }

  /**
   * Turns URLs in legal text into links. Trailing punctuation stays outside the link,
   * and links to wayvio.de keep the document language.
   */
  $linkifyLegalText = static function (string $text) use ($activeLegalLocale): string {
      $escaped = e($text);

      return preg_replace_callback('/https?:\/\/[^\s<]+/i', static function (array $match) use ($activeLegalLocale): string {
          $url = $match[0];
          $trailing = '';
          if (preg_match('/(?:[.,;:!?)\]`]|&quot;|&#039;)+$/', $url, $tail) === 1) {
              $trailing = $tail[0];
              $url = substr($url, 0, -strlen($trailing));
          }

          $href = $url;
          $decodedUrl = html_entity_decode($url);
          $host = strtolower((string) parse_url($decodedUrl, PHP_URL_HOST));
          if (in_array($host, ['wayvio.de', 'www.wayvio.de'], true) && parse_url($decodedUrl, PHP_URL_QUERY) === null) {
              $path = (string) parse_url($decodedUrl, PHP_URL_PATH);
              $languageParam = str_starts_with($path, '/pages/') ? 'legal_lang' : 'lang';
              $href .= '?' . $languageParam . '=' . $activeLegalLocale;
          }

          return '<a href="' . $href . '" target="_blank" rel="noopener noreferrer">' . $url . '</a>' . $trailing;
      }, $escaped) ?? $escaped;
  };
@endphp
<html lang="{{ $activeLegalLocale }}">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $agreementLabel }} - {{ config('app.name') }}</title>
    @if($showsPreviousVersion ?? false)
      <meta name="robots" content="noindex, follow">
    @endif

    @if(file_exists(base_path('assets/wayvio/images/').findFile('favicon')))
      <link rel="icon" type="image/png" href="{{ asset('assets/wayvio/images/'.findFile('favicon')) }}">
    @else
      <link rel="icon" type="image/svg+xml" href="{{ asset('assets/wayvio/images/logo.svg') }}">
    @endif

    @include('layouts.public-styles')
    <link rel="stylesheet" href="{{ asset('assets/fonts/GeistMono/geist-mono.css') }}?v={{ filemtime(base_path('assets/fonts/GeistMono/geist-mono.css')) }}">
  </head>
  <body>
    @include('layouts.public-nav')

    @php $showContactForm = $isImprint && isset($platformFormsHub) && $platformFormsHub instanceof \App\Models\User; @endphp
    <main id="main" tabindex="-1">
      <header class="doc-head">
        <div class="container">
          <h1 class="art-title">{{ $agreementLabel }}</h1>
          <p class="post-meta">
            <span>{{ $versionLabel }}: {{ $agreementVersion }}</span>
            @if(!empty($documentHash))
              <span class="sep" aria-hidden="true"></span>
              <span>SHA-256: <code>{{ substr($documentHash, 0, 16) }}&hellip;</code></span>
            @endif
            {{-- The previous version still applies to accounts that have not agreed to the current one --}}
            @if(!empty($otherVersion))
              <span class="sep" aria-hidden="true"></span>
              <a href="{{ route('pagesAgb', ['version' => $otherVersion, 'legal_lang' => $activeLegalLocale]) }}">{{ $showsPreviousVersion
                  ? ($legalIsEnglish ? 'Current version' : 'Aktuelle Version')
                  : ($legalIsEnglish ? 'Previous version' : 'Vorherige Version') }}: {{ $otherVersion }}</a>
            @endif
          </p>
        </div>
      </header>

      <div class="doc-body">
        <div @class(['container doc-grid', 'has-form' => $showContactForm])>
          <article class="article">
            @if(!empty($docSections))
              @php $isFirstBlock = true; @endphp
              @foreach($docSections as $section)
                @php
                  // Skip the leading title block that duplicates the page heading
                  $skipBlock = $isFirstBlock
                      && in_array($section['type'], ['heading', 'heading_body'], true)
                      && mb_strtolower(trim($section['heading'])) === mb_strtolower(trim($agreementLabel));
                  $isFirstBlock = false;
                @endphp
                @if(!$skipBlock)
                <div class="legal-section">
                  @if($section['type'] === 'table')
                    <div class="table-scroll" role="region" aria-label="{{ $agreementLabel }}" tabindex="0">
                      <table>
                        <thead>
                          <tr>@foreach($section['rows'][0] as $cell)<th>{{ $cell }}</th>@endforeach</tr>
                        </thead>
                        <tbody>
                          @foreach(array_slice($section['rows'], 1) as $row)
                            <tr>@foreach($row as $cell)<td>{{ $cell }}</td>@endforeach</tr>
                          @endforeach
                        </tbody>
                      </table>
                    </div>
                  @elseif($section['type'] === 'heading')
                    <h2>{{ $section['heading'] }}</h2>
                  @elseif($section['type'] === 'heading_body')
                    <h2>{{ $section['heading'] }}</h2>
                    <p>{!! $linkifyLegalText((string) $section['body']) !!}</p>
                  @else
                    <p>{!! $linkifyLegalText((string) $section['body']) !!}</p>
                  @endif
                </div>
                @endif
              @endforeach
            @elseif(!empty($documentText))
              <div class="legal-section"><p>{{ $documentText }}</p></div>
            @else
              @foreach(($sections ?? []) as $section)
                <div class="legal-section">
                  <h2>{{ $section['title'] }}</h2>
                  <p>{{ $section['body'] }}</p>
                </div>
              @endforeach
            @endif

            @if(!empty($documentHash))
              <p class="doc-hash">{{ $hashLabel }}: <code>{{ $documentHash }}</code></p>
            @endif
          </article>

          {{-- Contact form (imprint only) --}}
          @if($showContactForm)
            <section class="contact-panel" aria-labelledby="contact-title">
              <h2 id="contact-title">{{ $legalIsEnglish ? 'Contact us' : 'Kontaktieren Sie uns' }}</h2>
              <p>
                {{ $legalIsEnglish
                  ? 'Questions or concerns? We\'ll get back to you as quickly as possible.'
                  : 'Haben Sie Fragen oder Anliegen? Wir melden uns schnellstmöglich bei Ihnen.' }}
              </p>
              <x-forms.embed form-key="imprint_contact" :hub="$platformFormsHub" context="imprint" />
            </section>
          @endif
        </div>
      </div>
    </main>

    @include('layouts.public-footer')
  </body>
</html>
