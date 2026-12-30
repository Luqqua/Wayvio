@extends('help.article-layout')

@section('meta_title', 'Block-Stapel & Editor — alle Block-Typen & Anpassungen | ' . config('app.name'))
@section('meta_description', 'Wie der Block-Stapel-Mechanismus funktioniert: Blöcke hinzufügen, sortieren, anpassen. Übersicht aller Block-Typen und der Einstellungen für Farben und Hintergrund.')

@section('breadcrumb_trail')
  <span class="here">Block-Stapel &amp; Editor</span>
@endsection

@section('art_title')Block-Stapel & Editor — Blöcke wählen, stapeln und anpassen.@endsection

@section('art_lede')
  {{ config('app.name') }} verwendet keinen klassischen Texteditor. Stattdessen wählst du vorgefertigte Blöcke, stapelst sie untereinander und passt Inhalt und Farben an — ohne Code, ohne Drag-and-Drop-Chaos.
@endsection

@section('content')

  <div class="callout tip">
    <div class="ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg></div>
    <div>
      <p class="callout-title">Das Prinzip in einem Satz</p>
      <p>Jede Seite ist ein vertikaler Stapel von Blöcken. Du entscheidest, welche Blöcke enthalten sind und in welcher Reihenfolge sie erscheinen — kein leeres weißes Feld, kein Pixel-Rücken.</p>
    </div>
  </div>

  <h2 id="block-hinzufuegen">Block hinzufügen &amp; neu sortieren</h2>
  <p>Unter <strong>Blöcke</strong> siehst du deinen aktuellen Stapel und auf großen Bildschirmen daneben eine Vorschau. Um einen Block hinzuzufügen:</p>
  <ol>
    <li>Klicke auf <em>Neuen Block hinzufügen</em>.</li>
    <li>Wähle den gewünschten Typ aus, fülle ihn aus und speichere.</li>
    <li>Ziehe den neuen Block per Drag &amp; Drop an die gewünschte Position oder nutze die Pfeile nach oben und unten.</li>
  </ol>

  <h2 id="block-typen">Übersicht aller Block-Typen</h2>

  <h3>Links &amp; Kontakt</h3>
  <ul>
    <li><strong>Link im eigenen Design</strong> — Klickbarer Link zu jeder URL, im Stil deiner Buttons.</li>
    <li><strong>Link im Marken-Design</strong> — Link zu einer bekannten Website, mit deren Logo und Farben.</li>
    <li><strong>E-Mail-Adresse</strong> — Klickbare E-Mail-Adresse, öffnet direkt den Mail-Dialog.</li>
    <li><strong>Telefonnummer</strong> — Klickbare Telefonnummer, öffnet direkt den Anruf-Dialog.</li>
    <li><strong>vCard</strong> — Digitale Visitenkarte zum Speichern, mit Name, Adressen, Telefon und E-Mail.</li>
  </ul>

  <h3>Inhalt &amp; Struktur</h3>
  <ul>
    <li><strong>Text</strong> — Freier Fließtext, nicht klickbar. Ideal für kurze Beschreibungen oder „Über mich".</li>
    <li><strong>Überschrift</strong> — Visueller Abschnittstrenner, um Blöcke thematisch zu gruppieren.</li>
    <li><strong>Trennlinie</strong> — Horizontale Trennlinie für mehr Struktur.</li>
    <li><strong>Abstandshalter</strong> — Leerer Zwischenraum in einstellbarer Höhe.</li>
  </ul>

  <h3>Angebote &amp; Vertrauen</h3>
  <ul>
    <li><strong>Leistungen</strong> — Mobile-first Liste für Menüs, Produkte oder Services mit Preisen.</li>
    <li><strong>Vorteile</strong> — Bis zu drei Gründe, die für dich sprechen, in Karten mit Symbol.</li>
    <li><strong>Kundenbewertungen</strong> — Bis zu 5 Bewertungen mit Sternebewertung und Kundenname, ohne externe Skripte.</li>
  </ul>

  <h3>Kontakt &amp; Info</h3>
  <ul>
    <li><strong>Kontaktformular</strong> — Natives Formular ohne Drittanbieter. Einsendungen landen direkt in deinem Dashboard.</li>
    <li><strong>Öffnungszeiten</strong> — Strukturierte Wochentagsübersicht mit Uhrzeiten.</li>
  </ul>

  <h3>Externe Inhalte</h3>
  <ul>
    <li><strong>Externe Inhalte</strong> — Einbettung für YouTube, Instagram, Spotify, Google Maps, Calendly und weitere Anbieter — mit automatischem Consent-Banner vor dem Laden.</li>
  </ul>

  <p>Name, Kurzbeschreibung und Profilbild sind kein Block. Du bearbeitest sie unter <strong>Kopfbereich</strong>. Links zu deinen Social-Media-Profilen trägst du unter <strong>Blöcke → Seitensymbole</strong> ein, Impressum und Datenschutzerklärung unter <strong>Rechtliches</strong>.</p>

  <div class="callout warn">
    <div class="ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.3 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg></div>
    <div>
      <p class="callout-title">Weniger ist mehr</p>
      <p>Seiten mit mehr als 10–12 Blöcken verlieren Fokus und konvertieren schlechter. Starte mit dem Minimum, und ergänze nur dann, wenn du weißt, was deine Besucher suchen.</p>
    </div>
  </div>

  <h2 id="farben">Farben &amp; Hintergrund</h2>
  <p>Farben legst du für die ganze Seite fest, sie gelten für alle Blöcke.</p>

  <div class="table-scroll" role="region" aria-labelledby="farben" tabindex="0">
  <table>
    <thead>
      <tr><th>Einstellung</th><th>Wo zu finden</th><th>Wirkung</th></tr>
    </thead>
    <tbody>
      <tr><td>Vorlage</td><td>Design</td><td>Aussehen der ganzen Seite. Manche Vorlagen haben feste Farben.</td></tr>
      <tr><td>Hintergrund</td><td>Design</td><td>Vorlage, eigenes Bild (ab Basic), eine Farbe oder ein Verlauf</td></tr>
      <tr><td>Text- &amp; Akzentfarbe</td><td>Design</td><td>Texte, Icons und Rahmen der Buttons</td></tr>
      <tr><td>Button-Stil</td><td>Buttons</td><td>Farbe, Verlauf, Rahmen und Ecken der Buttons</td></tr>
    </tbody>
  </table>
  </div>


@endsection

@section('related')
  <li><a href="{{ route('help.quickstart.user') }}"><b>Schnellstart für Nutzer</b><span>Erste Schritte · 5 Min · Schritt-für-Schritt</span></a></li>
  <li><a href="{{ route('help.embed-blocks') }}"><b>Embeds richtig einbinden</b><span>Embeds &amp; Formulare · 5 Min · Leitfaden</span></a></li>
  <li><a href="{{ route('help.seo-meta') }}"><b>Title, Description &amp; Open Graph</b><span>SEO &amp; Meta-Daten · 5 Min · Anleitung</span></a></li>
@endsection
