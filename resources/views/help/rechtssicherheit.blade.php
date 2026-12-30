@extends('help.article-layout')

@section('meta_title', 'Rechtssicherheit & DSGVO — Impressum, Datenschutz, Cookie-Consent | ' . config('app.name'))
@section('meta_description', 'Impressum, Datenschutzerklärung und Cookie-Consent: was Wayvio vorbereitet und was du ausfüllst. Werkzeuge zur Vorbereitung — die finale Prüfung liegt bei dir.')

@section('breadcrumb_trail')
  <span class="here">Rechtssicherheit &amp; DSGVO</span>
@endsection

@section('art_title')Rechtssicherheit & DSGVO — Impressum, Datenschutz und Cookie-Consent einrichten.@endsection

@section('art_lede')
  {{ config('app.name') }} stellt Werkzeuge für Impressum, Datenschutzerklärung und Cookie-Consent bereit. Sie helfen dir bei der Vorbereitung — die Vollständigkeit und Richtigkeit liegt als Betreiber bei dir. Im Zweifel ziehe einen Rechtsanwalt hinzu.
@endsection

@section('content')

  <div class="callout warn">
    <div class="ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.3 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg></div>
    <div>
      <p class="callout-title">Kein Rechtsrat</p>
      <p>{{ config('app.name') }} ist kein Rechtsanwalt und ersetzt keine rechtliche Beratung. Die bereitgestellten Werkzeuge und Informationen dienen der Orientierung. Für verbindliche Aussagen zu deiner individuellen Situation wende dich an einen Rechtsanwalt oder eine Rechtsanwaltsplattform.</p>
    </div>
  </div>

  <h2 id="impressum">Impressum ausfüllen</h2>
  <p>Das Impressum ist in Deutschland, Österreich und der Schweiz für gewerbliche und viele nicht-gewerbliche Websites gesetzlich verpflichtend (§ 5 DDG in Deutschland, § 5 ECG in Österreich, in der Schweiz nach dem UWG). Fehlende oder unvollständige Angaben können zu Abmahnungen führen.</p>
  <p>Das Impressum findest du unter <strong>Rechtliches</strong>. Fülle alle Pflichtfelder aus:</p>
  <ul>
    <li><strong>Name &amp; Anschrift</strong> — vollständige Adresse des Verantwortlichen</li>
    <li><strong>Kontakt</strong> — E-Mail-Adresse (Pflicht), Telefonnummer (empfohlen)</li>
    <li><strong>Handelsregister / USt-ID</strong> — falls vorhanden und gewerblich tätig</li>
    <li><strong>Weitere rechtliche Angaben</strong> — freies Feld, z.&nbsp;B. für den Verantwortlichen bei journalistisch-redaktionellen Angeboten</li>
  </ul>
  <p>Sobald die Pflichtangaben gespeichert sind, bekommt das Impressum eine eigene Seite und wird unten auf deiner Seite verlinkt. Prüfe nach der Erstellung, ob alle Angaben korrekt und vollständig sind.</p>

  <h2 id="datenschutz">Datenschutzerklärung ausfüllen</h2>
  <p>Die DSGVO verpflichtet Betreiber, transparent über die Verarbeitung personenbezogener Daten zu informieren. Unter <strong>Rechtliches</strong> findest du eine Vorlage, die du an dein Angebot anpasst. Deine Kontaktdaten übernimmt sie auf Wunsch aus dem Impressum.</p>

  <h3>Was die Vorlage abdeckt</h3>
  <ul>
    <li>Hosting und Server-Logs</li>
    <li>Kontaktformulare von {{ config('app.name') }}</li>
    <li>Alle Anbieter, die du über „Externe Inhalte“ einbinden kannst, z.&nbsp;B. YouTube, Google Maps oder Calendly</li>
    <li>Rechte der Besucher</li>
  </ul>
  <p>Die Vorlage erkennt nicht, welche Blöcke du nutzt. Prüfe deshalb selbst, ob alles passt.</p>

  <div class="callout tip">
    <div class="ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg></div>
    <div>
      <p class="callout-title">Datenschutzerklärung nach Änderungen aktualisieren</p>
      <p>Nutzt du etwas, das die Vorlage nicht nennt, ergänze es selbst. Mit <em>Vorlage neu erzeugen</em> setzt du den Text auf den aktuellen Standard zurück, deine eigenen Änderungen gehen dabei verloren.</p>
    </div>
  </div>

  <h2 id="cookie-consent">Cookie-Consent &amp; Drittanbieter</h2>
  <p>Sobald deine Seite Cookies setzt oder externe Scripts lädt, die Cookies setzen könnten, ist eine Einwilligung (Consent) der Besucher erforderlich — das gilt insbesondere für:</p>
  <ul>
    <li>YouTube (setzt Marketing-Cookies beim Laden)</li>
    <li>Google Maps (übermittelt IP-Adressen)</li>
    <li>Instagram-Embeds</li>
    <li>Buchungswidgets von Drittanbietern</li>
  </ul>
  <p>{{ config('app.name') }} zeigt für blockierte Embeds automatisch einen Consent-Platzhalter an: Der Besucher sieht zuerst einen Hinweis und kann den Inhalt aktiv freischalten. Das entspricht den Anforderungen des ePrivacy-Rechts und der DSGVO.</p>

  <h2 id="verantwortung">Verantwortung &amp; Haftungsausschluss</h2>
  <p>Als Betreiber deiner Seite bist du für alle veröffentlichten Inhalte verantwortlich — unabhängig davon, ob Texte, Bilder oder Links von dir stammen oder aus externen Quellen eingebettet wurden.</p>

  <div class="table-scroll" role="region" aria-labelledby="verantwortung" tabindex="0">
  <table>
    <thead>
      <tr><th>Inhalt</th><th>Verantwortung</th></tr>
    </thead>
    <tbody>
      <tr><td>Eigene Texte &amp; Bilder</td><td>Vollständig bei dir als Betreiber</td></tr>
      <tr><td>Eingebettete externe Inhalte</td><td>Du als Einbinder — prüfe Urheberrecht &amp; Lizenzen</td></tr>
      <tr><td>Verlinkte externe Seiten</td><td>Keine Haftung für verlinkte Inhalte, aber bewusst verlinken</td></tr>
      <tr><td>Formulardaten &amp; Anfragen</td><td>Du als Empfänger — Speicherung sicherstellen</td></tr>
    </tbody>
  </table>
  </div>

  <div class="callout">
    <div class="ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg></div>
    <div>
      <p class="callout-title">Unsicher bei einem konkreten Fall?</p>
      <p>Schreib uns — wir können allgemeine Orientierung geben, jedoch keine rechtliche Beratung ersetzen.</p>
    </div>
  </div>

@endsection

@section('related')
  <li><a href="{{ route('help.embed-blocks') }}"><b>Embeds richtig einbinden</b><span>Embeds &amp; Formulare · 5 Min · Leitfaden</span></a></li>
  <li><a href="{{ route('help.quickstart.user') }}"><b>Schnellstart für Nutzer</b><span>Erste Schritte · 5 Min · Schritt-für-Schritt</span></a></li>
  <li><a href="{{ route('help.faq') }}"><b>Häufige Fragen &amp; Antworten</b><span>Q&amp;A · Alle Themen</span></a></li>
@endsection
