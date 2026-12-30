@extends('help.layout')

@section('meta_title', config('app.name') . ' — Hilfezentrum')
@section('meta_description', 'Anleitungen, Schritt-für-Schritt-Guides und Antworten — für deinen ersten Block-Stapel bis zum White-Label-Setup für Agenturen.')

@section('main')

<header class="page-head on-petrol">
  <div class="container">
    <h1 class="page-title">Wie können wir helfen?</h1>
    <p class="section-sub">Anleitungen, Schritt-für-Schritt-Guides und Antworten — für deinen ersten Block-Stapel bis zum White-Label-Setup für Agenturen.</p>
  </div>
</header>

<section class="section">
  <div class="container">
    <div class="section-head">
      <h2 class="section-title">Diese Anleitungen helfen am häufigsten weiter.</h2>
    </div>
    <div class="sheet guides">
      <a href="{{ route('help.quickstart.user') }}" class="guide">
        <h3>In 5 Minuten von Null zu live: dein erster Block-Stapel.</h3>
        <p>Vorlage wählen, Blöcke stapeln, Domain verbinden — der schnellste Weg zur ersten veröffentlichten Seite.</p>
        <span class="guide-meta">Erste Schritte · 5 Min · Schritt-für-Schritt</span>
      </a>
      <a href="{{ route('help.domains') }}" class="guide">
        <h3>Eigene Domain verbinden — DNS sauber konfigurieren.</h3>
        <p>CNAME-Eintrag und automatisches SSL: was du bei deinem Domain-Provider eintragen musst.</p>
        <span class="guide-meta">Domains &amp; SSL · 4 Min · Anleitung</span>
      </a>
      <a href="{{ route('help.embed-blocks') }}" class="guide">
        <h3>Embeds richtig einbinden — Instagram, YouTube, Maps und Formulare.</h3>
        <p>Welche Embeds erlaubt sind, worauf du bei Consent achten musst und wie du Performance schützt.</p>
        <span class="guide-meta">Embeds &amp; Formulare · 5 Min · Leitfaden</span>
      </a>
      <a href="{{ route('help.analytics') }}" class="guide">
        <h3>Analytics verstehen — Besucher, Klicks und Conversions richtig lesen.</h3>
        <p>Alle Kennzahlen erklärt: CTR, Traffic-Quellen und wie du datenbasiert optimierst.</p>
        <span class="guide-meta">Analytics · 5 Min · Leitfaden</span>
      </a>
    </div>
  </div>
</section>

<section class="section topics-section">
  <div class="container">
    <div class="section-head">
      <h2 class="section-title">Wähl ein Thema.</h2>
      <p class="section-sub">Nach Themen sortiert — von Onboarding bis White-Label.</p>
    </div>
    <div class="topics">
      <article class="topic">
        <div>
          <h3>Erste Schritte</h3>
          <p>Account einrichten, Vorlage auswählen, deinen ersten Block-Stapel veröffentlichen.</p>
        </div>
        <ul>
          <li><a href="{{ route('help.quickstart.user') }}">Schnellstart: Hub in 5 Minuten live</a></li>
          <li><a href="{{ route('help.seitenaufbau') }}">Vorgeschlagener Seitenaufbau</a></li>
          <li><a href="{{ route('help.analytics') }}">Analytics &amp; Klickdaten verstehen</a></li>
        </ul>
      </article>
      <article class="topic">
        <div>
          <h3>Block-Stapel &amp; Editor</h3>
          <p>Wie du Blöcke aussuchst, stapelst, ordnest und individuell anpasst — kein klassischer Editor, sondern reines Stapeln.</p>
        </div>
        <ul>
          <li><a href="{{ route('help.block-editor') }}">Alle Block-Typen im Überblick</a></li>
          <li><a href="{{ route('help.header-modi') }}">Kopfbereich: Logo, Titel oder Beschreibung im Fokus</a></li>
        </ul>
      </article>
      <article class="topic">
        <div>
          <h3>Domains &amp; SSL</h3>
          <p>Eigene Domain verbinden, Sub-Domains nutzen und automatische SSL-Zertifikate verstehen.</p>
        </div>
        <ul>
          <li><a href="{{ route('help.domains') }}">Domain verbinden — SSL wird automatisch eingerichtet</a></li>
        </ul>
      </article>
      <article class="topic">
        <div>
          <h3>Rechtssicherheit &amp; DSGVO</h3>
          <p>Impressum, Datenschutz und Cookie-Consent — Werkzeuge zur Vorbereitung. Die finale Prüfung liegt bei dir.</p>
        </div>
        <ul>
          <li><a href="{{ route('help.rechtssicherheit') }}">Impressum, DSGVO &amp; Cookie-Consent</a></li>
        </ul>
      </article>
      <article class="topic">
        <div>
          <h3>SEO &amp; Meta-Daten</h3>
          <p>Title-Tags, Beschreibungen, Link-Vorschau und technische Grundlagen für bessere Auffindbarkeit.</p>
        </div>
        <ul>
          <li><a href="{{ route('help.seo-meta') }}">Title, Meta, Open Graph &amp; Indexierung</a></li>
        </ul>
      </article>
      <article class="topic">
        <div>
          <h3>Embeds &amp; Formulare</h3>
          <p>Instagram, YouTube, Spotify, Maps, Calendly — und native Kontaktformulare ohne Drittanbieter.</p>
        </div>
        <ul>
          <li><a href="{{ route('help.embed-blocks') }}">Embeds einbinden: YouTube, Maps, Instagram &amp; Co.</a></li>
        </ul>
      </article>
      <article class="topic">
        <div>
          <h3>Q&amp;A &amp; Häufige Fragen</h3>
          <p>Setup, Embeds, Domains, SEO und Agentur-Workflows — direkte Antworten auf die häufigsten Fragen.</p>
        </div>
        <ul>
          <li><a href="{{ route('help.faq') }}">Alle Fragen &amp; Antworten</a></li>
        </ul>
      </article>
      <article class="topic">
        <div>
          <h3>Account &amp; Abrechnung</h3>
          <p>Plan wechseln, Zahlungsdaten, Rechnungen herunterladen, Konto kündigen.</p>
        </div>
        <ul>
          <li><a href="{{ route('help.account-abrechnung') }}">Plan, Zahlung, 2FA &amp; Konto kündigen</a></li>
        </ul>
      </article>
      <article class="topic">
        <div>
          <h3>Agentur &amp; White-Label</h3>
          <p>Mehrere Kunden zentral verwalten, eigene Marke einsetzen.</p>
        </div>
        <ul>
          <li><a href="{{ route('help.quickstart.agency') }}">Agentur-Account &amp; Hub-Verwaltung</a></li>
          <li><a href="{{ route('help.white-label') }}">White-Label: eigenes Logo &amp; Branding</a></li>
        </ul>
      </article>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head">
      <h2 class="section-title">Direkt loslegen — zwei Pfade.</h2>
      <p class="section-sub">Ob du eine erste Seite veröffentlichst oder mehrere Kunden-Hubs betreust: hier ist der schnellste Einstieg.</p>
    </div>
    <div class="paths">
      <a href="{{ route('help.quickstart.user') }}" class="path on-petrol">
        <h3>Schnellstart für Nutzer</h3>
        <p>In 5 Minuten von leerer Vorlage zu veröffentlichter Seite: Profil, Block-Stapel, CTA und Links.</p>
        <span class="btn btn-lg btn-accent">Benutzer-Handbuch öffnen</span>
      </a>
      <a href="{{ route('help.quickstart.agency') }}" class="path">
        <h3>Schnellstart für Agenturen</h3>
        <p>Kunden-Hubs anlegen, zwischen ihnen wechseln und die eigene Marke einsetzen.</p>
        <span class="btn btn-lg btn-primary">Agentur-Leitfaden öffnen</span>
      </a>
    </div>
  </div>
</section>

<section class="section on-teal">
  <div class="container">
    <h2 class="section-title">Keine passende Antwort gefunden?</h2>
    <p class="section-sub">Schreib uns direkt — wir antworten in der Regel innerhalb von 24 Stunden, an Werktagen meist deutlich schneller. Pro- und Agentur-Kunden mit priorisiertem Support.</p>
    <div class="contact-actions">
      <a href="mailto:support@wayvio.de" class="btn btn-primary btn-lg">Support kontaktieren</a>
      <a href="{{ route('help.faq') }}" class="btn btn-outline btn-lg">Alle Q&amp;A</a>
    </div>
  </div>
</section>

@endsection
