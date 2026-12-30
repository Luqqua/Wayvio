@extends('help.article-layout')

@section('meta_title', 'SEO & Meta-Daten — Seitentitel, Beschreibung, Open Graph & Favicon | ' . config('app.name'))
@section('meta_description', 'Seitentitel, Meta-Beschreibung, Open-Graph-Felder, Favicon und Robots-Einstellung richtig befüllen — alle Felder unter Meta-Tag erklärt.')

@php
  $articleSchema = [
    '@context' => 'https://schema.org',
    '@type'    => 'Article',
    'headline' => 'SEO & Meta-Daten — Seitentitel, Beschreibung, Open Graph & Favicon',
    'description' => 'Seitentitel, Meta-Beschreibung, Open-Graph-Felder, Favicon und Robots-Einstellung richtig befüllen — alle Felder unter Meta-Tag erklärt.',
    'author' => ['@type' => 'Organization', 'name' => config('app.name')],
  ];
@endphp

@push('help-head')
  <script type="application/ld+json">
    {!! json_encode($articleSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
  </script>
@endpush

@section('breadcrumb_trail')
  <span class="here">SEO &amp; Meta-Daten</span>
@endsection

@section('art_title')SEO & Meta-Daten — Seitentitel, Beschreibung, Open Graph und Favicon einrichten.@endsection

@section('art_lede')
  {{ config('app.name') }} übernimmt alle technischen SEO-Grundlagen automatisch und setzt seo-optimierte, auf deinen Account abgestimmte Standardwerte — auch wenn du nichts einstellst. Die Felder unter <strong>Meta-Tag</strong> sind eine erweiterte Einstellung ab Pro, gedacht für individuelle Anpassungen: Seitentitel, Beschreibung, Open-Graph-Felder, Favicon und Crawling-Einstellungen. Das Bild in der Link-Vorschau ist dein Profilbild.
@endsection

@section('content')

  <div class="callout tip">
    <div class="ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg></div>
    <div>
      <p class="callout-title">Was {{ config('app.name') }} automatisch erledigt</p>
      <p>Sauberes HTML-Markup, kanonische URLs, HTTPS und schnelle Ladezeiten sind ohne Konfiguration aktiv. Alle Felder sind optional — leer gelassene Felder fallen auf seo-optimierte Standardwerte zurück.</p>
    </div>
  </div>

  <h2 id="seo-basics">SEO basics — Seitentitel, Beschreibung &amp; Keywords</h2>
  <p>Diese drei Felder steuern, wie deine Seite in Suchmaschinen erscheint.</p>

  <h3>Seitentitel</h3>
  <p>Der Seitentitel erscheint als klickbare Überschrift in den Suchergebnissen und im Browser-Tab. Halte ihn unter <strong>60 Zeichen</strong> und stelle das wichtigste Keyword möglichst weit nach vorne.</p>
  <ul>
    <li><strong>Gut:</strong> <code>Fotograf Berlin — Hochzeits- &amp; Portraitfotografie · Max Muster</code></li>
    <li><strong>Weniger gut:</strong> <code>Willkommen auf meiner Homepage — Max Muster Fotografie Berlin</code></li>
  </ul>

  <h3>Beschreibung</h3>
  <p>Die Beschreibung erscheint als grauer Text unter dem Titel in den Suchergebnissen. Sie beeinflusst das Ranking kaum direkt, bestimmt aber die Klickrate. Bleib unter <strong>155 Zeichen</strong> und baue einen klaren Handlungsaufruf ein.</p>

  <h3>SEO-Keywords</h3>
  <p>Kommagetrennte Stichwörter, die den thematischen Kontext deiner Seite beschreiben. Moderne Suchmaschinen nutzen dieses Feld nur noch eingeschränkt — investiere lieber Zeit in Titel und Beschreibung.</p>

  <h2 id="social-sharing">Social sharing — Open Graph &amp; Twitter-Karte</h2>
  <p>Wenn jemand deinen Link auf Social Media teilt, werden diese Felder für die Vorschaukarte verwendet.</p>

  <div class="table-scroll" role="region" aria-labelledby="social-sharing" tabindex="0">
  <table>
    <thead>
      <tr><th>Feld</th><th>Wirkung</th></tr>
    </thead>
    <tbody>
      <tr><td>Open-Graph-Titel</td><td>Überschrift der Link-Vorschau auf Social Media</td></tr>
      <tr><td>Open-Graph-Beschreibung</td><td>Beschreibungstext der Link-Vorschau</td></tr>
      <tr><td>Twitter-Kartentyp</td><td>Darstellung auf X / Twitter (summary oder summary_large_image)</td></tr>
      <tr><td>OG-Locale</td><td>Sprache der Seite für Social Platforms (z.&nbsp;B. <code>de_DE</code>)</td></tr>
    </tbody>
  </table>
  </div>

  <h2 id="favicon">Favicon hochladen</h2>
  <p>Das Favicon erscheint im Browser-Tab und in Lesezeichen. Lade unter <strong>Meta-Tag → Favicon</strong> eine Bilddatei hoch.</p>
  <ul>
    <li>Format: PNG, JPG oder WebP</li>
    <li>Maximale Größe: 256 × 256 px</li>
  </ul>

  <h2 id="crawling">Crawling &amp; Kanonische URL</h2>

  <h3>Robots</h3>
  <p>Über das Robots-Dropdown steuerst du, ob Suchmaschinen deine Seite indexieren und Links verfolgen dürfen. Ohne eigene Einstellung wird deine Seite nicht indexiert. Damit Google sie aufnimmt, wähle <em>index, follow</em>.</p>
  <div class="table-scroll" role="region" aria-labelledby="crawling" tabindex="0">
  <table>
    <thead>
      <tr><th>Einstellung</th><th>Bedeutung</th></tr>
    </thead>
    <tbody>
      <tr><td>index, follow</td><td>Seite indexieren, Links verfolgen</td></tr>
      <tr><td>noindex, follow</td><td>Nicht indexieren, Links trotzdem verfolgen (Standard)</td></tr>
      <tr><td>index, nofollow</td><td>Indexieren, aber Links nicht verfolgen</td></tr>
      <tr><td>noindex, nofollow</td><td>Weder indexieren noch Links verfolgen</td></tr>
    </tbody>
  </table>
  </div>

  <h3>Kanonische URL</h3>
  <p>Wenn deine Seite unter mehreren URLs erreichbar ist, gibst du hier die bevorzugte URL an. Das verhindert doppelten Content aus Sicht der Suchmaschinen.</p>

  <div class="callout warn">
    <div class="ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.3 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg></div>
    <div>
      <p class="callout-title">SEO braucht Zeit</p>
      <p>Google indexiert neue Seiten üblicherweise innerhalb weniger Tage bis Wochen. Sichtbare Ranking-Verbesserungen entstehen über Wochen und Monate — nicht über Nacht.</p>
    </div>
  </div>

@endsection

@section('related')
  <li><a href="{{ route('help.quickstart.user') }}"><b>Schnellstart für Nutzer</b><span>Erste Schritte · 5 Min · Schritt-für-Schritt</span></a></li>
  <li><a href="{{ route('help.rechtssicherheit') }}"><b>Impressum, Datenschutz &amp; Consent</b><span>Rechtssicherheit &amp; DSGVO · 6 Min · Leitfaden</span></a></li>
  <li><a href="{{ route('help.domains') }}"><b>Eigene Domain verbinden</b><span>Domains &amp; SSL · 4 Min · Anleitung</span></a></li>
@endsection
