@extends('help.article-layout')

@section('meta_title', 'Q&A — Häufige Fragen | ' . config('app.name'))
@section('meta_description', 'Antworten auf die häufigsten Fragen zu Setup, Embed-Blöcken, SEO und Agentur-Workflows.')

@php
  $faqGroups = [
      [
          'title' => 'Setup und Struktur',
          'items' => [
              [
                  'q' => 'Wie starte ich einen Hub ohne wichtige Schritte zu verpassen?',
                  'a' => 'Starte mit dem Schnellstart-Guide für deine Rolle. Definiere ein primäres Conversion-Ziel (z.&nbsp;B. Buchung oder Kontakt) — das leitet alle weiteren Entscheidungen. Baue zuerst die Kernblöcke (Intro, Angebot, Vertrauen, CTA) und ergänze optionale Elemente in einem zweiten Durchgang.',
              ],
              [
                  'q' => 'Welche Block-Reihenfolge wird empfohlen?',
                  'a' => 'Eine bewährte Struktur ist: Hero/Intro, Kernangebot, Vertrauenselemente, primärer CTA, dann sekundäre Details und Links. Diese Reihenfolge hilft sowohl Besuchern als auch Suchmaschinen, den Fokus der Seite schnell zu verstehen.',
              ],
              [
                  'q' => 'Wann ist ein eigener Hub besser als nur Social-Media-Profile?',
                  'a' => 'Sobald du mehrere Conversion-Pfade, Buchungs- oder Kontaktformulare brauchst oder messbare Kampagnen schalten möchtest. Ein strukturierter Hub ist langfristig einfacher zu optimieren und anzupassen — ohne aufwendige Website-Programmierung.',
              ],
              [
                  'q' => 'Wie nutze ich vorgefertigte Templates am besten?',
                  'a' => 'Ein Template bestimmt das Aussehen deiner Seite, nicht den Inhalt. Du kannst es unter Design jederzeit wechseln, deine Blöcke bleiben erhalten. Manche Templates haben feste Farben, andere passt du selbst an.',
              ],
          ],
      ],
      [
          'title' => 'Embed-Blöcke',
          'items' => [
              [
                  'q' => 'Wann sollte ich einen Embed-Block verwenden?',
                  'a' => 'Nutze Embeds für Inhalte von unterstützten Anbietern, für die es keinen eigenen Block gibt (z.&nbsp;B. Calendly, Google Maps oder Spotify). Native Blöcke sind in der Regel schneller für einfache Inhalte.',
              ],
              [
                  'q' => 'Wie verhindere ich, dass Embeds die Performance beeinträchtigen?',
                  'a' => 'Halte nur essentielle Embeds aktiv. Platziere schwerere Module weiter unten auf der Seite. Prüfe die mobile Performance nach jeder Änderung. Zu viele gleichzeitige Embeds können den First Contentful Paint deutlich verzögern.',
              ],
          ],
      ],
      [
          'title' => 'SEO und Sichtbarkeit',
          'items' => [
              [
                  'q' => 'Wie optimiere ich meine Seite für Suchmaschinen?',
                  'a' => 'Ab Pro setzt du unter Meta-Tag einen aussagekräftigen Seitentitel (max. 60 Zeichen) und eine Beschreibung (max. 155 Zeichen). Gliedere deine Blöcke mit Überschriften. ' . config('app.name') . ' unterstützt alle technischen SEO-Grundlagen out of the box.',
              ],
              [
                  'q' => 'Wird meine Seite automatisch von Google indexiert?',
                  'a' => 'Nein. Seiten werden standardmäßig nicht indexiert (noindex). Mit Pro oder Agency kannst du unter Meta-Tag bei Robots „index, follow“ wählen, dann kann Google deine Seite aufnehmen.',
              ],
          ],
      ],
      [
          'title' => 'Agentur-Workflows',
          'items' => [
              [
                  'q' => 'Wie skaliere ich die Hub-Bereitstellung für mehrere Kunden?',
                  'a' => 'Nutze für alle Kunden dasselbe Template, einheitliche Namenskonventionen und eine QA-Checkliste für jede Übergabe. Ein konsistenter Rollout-Prozess reduziert Domain-, Content- und SEO-Fehler auf ein Minimum.',
              ],
          ],
      ],
  ];

  $faqSchemaItems = [];
  foreach ($faqGroups as $group) {
      foreach ($group['items'] as $item) {
          $faqSchemaItems[] = [
              '@type' => 'Question',
              'name' => strip_tags($item['q']),
              'acceptedAnswer' => ['@type' => 'Answer', 'text' => strip_tags($item['a'])],
          ];
      }
  }
@endphp

@push('help-head')
  <script type="application/ld+json">
    {!! json_encode(['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $faqSchemaItems], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
  </script>
@endpush

@section('breadcrumb_trail')
  <span class="here">Q&amp;A</span>
@endsection

@section('art_title', 'Fragen und Antworten zum Hub')

@section('art_lede')
  Diese FAQ deckt Setup, Embed-Blöcke, SEO und Agentur-Workflows — mit direkten, praxisnahen Antworten ohne Umwege.
@endsection

@section('content')

  @foreach($faqGroups as $group)
    <h2>{{ $group['title'] }}</h2>
    @foreach($group['items'] as $item)
      <h3>{{ $item['q'] }}</h3>
      <p>{!! $item['a'] !!}</p>
    @endforeach
  @endforeach

@endsection

@section('related')
  <li><a href="{{ route('help.quickstart.user') }}"><b>Schnellstart für Nutzer</b><span>Erste Schritte · 5 Min · Schritt-für-Schritt</span></a></li>
  <li><a href="{{ route('help.domains') }}"><b>Domain verbinden &amp; DNS einrichten</b><span>Domains &amp; SSL · 4 Min · Anleitung</span></a></li>
  <li><a href="{{ route('help.embed-blocks') }}"><b>Embeds richtig einbinden</b><span>Embeds &amp; Formulare · 5 Min · Leitfaden</span></a></li>
@endsection
