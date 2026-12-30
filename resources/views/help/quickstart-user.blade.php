@extends('help.article-layout')

@section('meta_title', 'Schnellstart für Nutzer — Hub in 5 Minuten live | ' . config('app.name'))
@section('meta_description', 'Schritt-für-Schritt-Guide für Nutzer: Account einrichten, Template wählen, Block-Stapel aufbauen und Seite veröffentlichen.')

@section('breadcrumb_trail')
  <span class="here">Erste Schritte</span>
@endsection

@section('art_title')Schnellstart für Nutzer — von leerer Vorlage zur veröffentlichten Seite.@endsection

@section('art_lede')
  Dieser Guide führt dich in 5 Minuten durch Account, Template-Auswahl, Block-Stapel und Live-Schaltung. Kein Code, keine technischen Vorkenntnisse nötig — {{ config('app.name') }} ist die All-in-One-Lösung direkt out of the box.
@endsection

@section('content')

  <div class="callout tip">
    <div class="ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg></div>
    <div>
      <p class="callout-title">Was ist der Block-Stapel-Mechanismus?</p>
      <p>{{ config('app.name') }} verwendet keinen klassischen Editor. Du wählst vorgefertigte Blöcke (z.&nbsp;B. Links, Leistungen, Öffnungszeiten, Kontaktformular) und stapelst sie untereinander. Die Reihenfolge bestimmst du per Drag &amp; Drop — fertig.</p>
    </div>
  </div>

  <h2 id="schritt-1">1. Account einrichten</h2>
  <p>Registriere dich mit deiner E-Mail-Adresse und bestätige dein Konto über den zugesandten Link. Name, Kurzbeschreibung und Profilbild legst du unter <strong>Kopfbereich</strong> fest — alles ist später jederzeit änderbar.</p>

  <h2 id="schritt-2">2. Template auswählen</h2>
  <p>Unter <strong>Design</strong> wählst du ein Template. Es bestimmt das Aussehen deiner Seite, deine Blöcke bleiben beim Wechsel erhalten. Manche Templates haben feste Farben, andere passt du selbst an.</p>

  <h2 id="schritt-3">3. Block-Stapel aufbauen</h2>
  <p>Unter <strong>Blöcke</strong> siehst du deinen aktuellen Block-Stapel und auf großen Bildschirmen daneben eine Vorschau. Füge Blöcke hinzu, sortiere sie per Drag &amp; Drop neu und passe die Inhalte an.</p>

  <h3>Empfohlene Basisstruktur</h3>
  <ol>
    <li><strong>Kopfbereich</strong> — Name, kurze Beschreibung, Bild</li>
    <li><strong>Kernangebot</strong> — Was du anbietest, in 1–2 Sätzen</li>
    <li><strong>Primärer CTA</strong> — Buchung, Kontaktformular oder wichtigster Link ganz oben</li>
    <li><strong>Vertrauenselemente</strong> — Bewertungen, Referenzen, Logos</li>
    <li><strong>Weitere Links</strong> — Social Media, Portfolio, Sekundär-CTAs</li>
  </ol>

  <div class="callout warn">
    <div class="ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.3 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg></div>
    <div>
      <p class="callout-title">Einen klaren Fokus behalten</p>
      <p>Zu viele Blöcke verwässern das Ziel deiner Seite. Starte mit dem Minimum (Kopfbereich, wichtigster Link, 2–3 weitere Links) und ergänze erst dann, wenn du weißt, was deine Besucher brauchen.</p>
    </div>
  </div>

  <h2 id="schritt-4">4. SEO &amp; Meta-Daten setzen</h2>
  <p>Ab Pro kannst du unter <strong>Meta-Tag</strong> Seitentitel und Beschreibung für Suchmaschinen und Social Media anpassen. Damit Google deine Seite aufnimmt, wähle dort unter Robots <em>index, follow</em>. Ohne diese Einstellung erscheint sie nicht bei Google.</p>
  <ul>
    <li><strong>Title</strong> — max. 60 Zeichen, dein Hauptkeyword vorne</li>
    <li><strong>Meta-Description</strong> — max. 155 Zeichen, Call-to-Action einbauen</li>
  </ul>

  <h2 id="schritt-5">5. Rechtssicherheit prüfen</h2>
  <p>{{ config('app.name') }} bietet Werkzeuge für Impressum und Datenschutzerklärung an. <strong>Wichtig:</strong> Diese Werkzeuge unterstützen dich bei der Vorbereitung — die Vollständigkeit und finale Kontrolle liegt bei dir als Betreiber. Im Zweifel bitte einen Rechtsanwalt hinzuziehen.</p>

  <h2 id="schritt-6">6. Veröffentlichen &amp; Domain verbinden</h2>
  <p>Klicke unter <strong>Seiteneinstellungen</strong> auf <em>Veröffentlichen</em> — deine Seite ist sofort unter <code>wayvio.de/dein-name</code> erreichbar. Ab Pro kannst du unter <strong>Domain</strong> eine eigene Domain verbinden.</p>

  <h3>Vor dem Launch prüfen</h3>
  <ul>
    <li>Primärer CTA ist ohne Scrollen sichtbar</li>
    <li>Alle Links öffnen sich korrekt (auch auf Mobile)</li>
    <li>Vorschau auf dem Smartphone angesehen</li>
    <li>Impressum und Datenschutz unter <strong>Rechtliches</strong> ausgefüllt</li>
  </ul>

  <div class="callout">
    <div class="ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg></div>
    <div>
      <p class="callout-title">Fragen während des Setups?</p>
      <p>Im Q&amp;A-Bereich findest du Antworten auf die häufigsten Fragen — oder schreib uns direkt.</p>
    </div>
  </div>

@endsection

@section('related')
  <li><a href="{{ route('help.domains') }}"><b>Eigene Domain verbinden</b><span>Domains &amp; SSL · 4 Min · Anleitung</span></a></li>
  <li><a href="{{ route('help.embed-blocks') }}"><b>Embeds richtig einbinden</b><span>Embeds &amp; Formulare · 5 Min · Leitfaden</span></a></li>
  <li><a href="{{ route('help.faq') }}"><b>Häufige Fragen &amp; Antworten</b><span>Q&amp;A · Alle Themen</span></a></li>
@endsection
