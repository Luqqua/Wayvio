@extends('help.article-layout')

@section('meta_title', 'Analytics verstehen — Seitenaufrufe, Klicks & Herkunft | ' . config('app.name'))
@section('meta_description', 'Das Analytics-Dashboard von Wayvio verstehen: Seitenaufrufe, Link-Klicks, Klickrate und Herkunft deiner Besucher auswerten.')

@section('breadcrumb_trail')
  <span class="here">Analytics</span>
@endsection

@section('art_title')Analytics verstehen — Seitenaufrufe, Klicks und Herkunft richtig lesen.@endsection

@section('art_lede')
  Das Analytics-Dashboard zeigt dir, wie Besucher mit deinem Hub interagieren. Dieser Leitfaden erklärt alle Kennzahlen, zeigt dir wie du Schwachstellen erkennst und hilft dir, datenbasiert zu optimieren.
@endsection

@section('content')

  <div class="callout tip">
    <div class="ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg></div>
    <div>
      <p class="callout-title">Kein externes Tracking nötig</p>
      <p>{{ config('app.name') }} zählt Seitenaufrufe und Klicks ohne Cookies. Du brauchst kein Google Analytics oder Meta Pixel — alle relevanten Daten sind direkt im Dashboard.</p>
    </div>
  </div>

  <h2 id="uebersicht">Das Analytics-Dashboard im Überblick</h2>
  <p>Öffne <strong>Analytics</strong>. Oben siehst du die Kennzahlen für den gewählten Zeitraum (Standard: 7 Tage):</p>

  <div class="table-scroll" role="region" aria-labelledby="uebersicht" tabindex="0">
  <table>
    <thead>
      <tr><th>Kennzahl</th><th>Was sie bedeutet</th><th>Gut, wenn…</th></tr>
    </thead>
    <tbody>
      <tr><td><strong>Seitenaufrufe</strong></td><td>Wie oft deine Seite geöffnet wurde</td><td>der Wert über die Zeit wächst</td></tr>
      <tr><td><strong>Link-Klicks</strong></td><td>Klicks auf alle deine Links zusammen</td><td>er mit den Seitenaufrufen steigt</td></tr>
      <tr><td><strong>CTR</strong></td><td>Klicks geteilt durch Seitenaufrufe</td><td>er gleich bleibt oder steigt</td></tr>
      <tr><td><strong>Momentum</strong></td><td>Letzter abgeschlossener Tag im Vergleich zum Durchschnitt davor (bei „1 Tag“ je Stunde, ab 90 Tagen je Monat)</td><td>er im Plus liegt</td></tr>
      <tr><td><strong>Top-Land</strong></td><td>Land mit den meisten Aufrufen (ab Basic)</td><td>es zu deinem Angebot passt</td></tr>
    </tbody>
  </table>
  </div>

  <h2 id="klick-details">Klicks pro Link auswerten</h2>
  <p>Unter <strong>Link-Klick-Ranking</strong> siehst du deine Links nach Klicks sortiert. So erkennst du sofort, welche Aufmerksamkeit bekommen.</p>

  <h3>Was du aus den Klickdaten ableitest</h3>
  <ul>
    <li><strong>Primärer CTA hat wenig Klicks</strong> → Er ist zu weit unten oder nicht auffällig genug — nach oben verschieben oder optisch hervorheben.</li>
    <li><strong>Social-Links haben viele Klicks, CTA wenige</strong> → Besucher wollen mehr über dich wissen, bevor sie handeln — Vertrauenselemente (Bewertungen, Beschreibung) ergänzen.</li>
    <li><strong>Ein Link hat fast alle Klicks</strong> → Das ist dein Conversion-Treiber — mehr solche Elemente oder höher positionieren.</li>
    <li><strong>Kein Link hat Klicks</strong> → Besucher springen ab — prüfe Ladezeit, Mobile-Darstellung und ob der erste sichtbare Inhalt sofort relevant ist.</li>
  </ul>

  <h2 id="zeitraum">Zeiträume</h2>
  <p>Den Zeitraum wählst du oben auf der Seite. Wie weit du zurückblicken kannst, hängt von deinem Tarif ab:</p>
  <ul>
    <li><strong>Free</strong> — 7 Tage</li>
    <li><strong>Basic</strong> — 90 Tage</li>
    <li><strong>Pro und Agency</strong> — 365 Tage</li>
  </ul>

  <h2 id="traffic-quellen">Herkunft deiner Besucher</h2>
  <ul>
    <li><strong>Länderverteilung</strong> — aus welchen Ländern deine Besucher kommen (ab Basic)</li>
    <li><strong>Referrer-Aufschlüsselung</strong> — welche Websites auf dich verlinken (ab Basic)</li>
    <li><strong>UTM-Kombinationen</strong> — welche Kampagne Besucher bringt (ab Pro)</li>
  </ul>
  <p>Aufrufe aus Lesezeichen, eingetippten Adressen und vielen Apps haben keinen Referrer.</p>

  <div class="callout">
    <div class="ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg></div>
    <div>
      <p class="callout-title">UTM-Parameter für Kampagnen nutzen</p>
      <p>Hänge an Links in E-Mail-Newslettern oder Anzeigen UTM-Parameter an — z.&nbsp;B. <code>?utm_source=instagram&amp;utm_medium=bio</code> — um den Traffic exakt einer Quelle zuzuordnen.</p>
    </div>
  </div>

  <h2 id="optimieren">Datenbasiert optimieren</h2>
  <p>Eine einfache Optimierungsroutine, die sich in der Praxis bewährt hat:</p>
  <ol>
    <li><strong>Wöchentlich</strong> — CTR und die drei meistgeklickten Links kurz checken.</li>
    <li><strong>Monatlich</strong> — Verlauf der Seitenaufrufe ansehen, eine konkrete Änderung testen (z.&nbsp;B. CTA-Text oder -Position).</li>
    <li><strong>Quartalsweise</strong> — Gesamtstrategie prüfen: stimmt das primäre Conversion-Ziel noch mit den Klickdaten überein?</li>
  </ol>

  <div class="callout warn">
    <div class="ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.3 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg></div>
    <div>
      <p class="callout-title">Immer eine Änderung auf einmal</p>
      <p>Wenn du mehrere Dinge gleichzeitig änderst, kannst du nicht zuordnen, was den Unterschied gemacht hat. Teste immer nur eine Variable pro Messzeitraum.</p>
    </div>
  </div>

@endsection

@section('related')
  <li><a href="{{ route('help.seitenaufbau') }}"><b>Vorgeschlagener Seitenaufbau</b><span>Erste Schritte · 5 Min · Leitfaden</span></a></li>
  <li><a href="{{ route('help.quickstart.user') }}"><b>Schnellstart für Nutzer</b><span>Erste Schritte · 5 Min · Schritt-für-Schritt</span></a></li>
  <li><a href="{{ route('help.seo-meta') }}"><b>SEO &amp; Meta-Daten</b><span>SEO &amp; Meta · 5 Min · Anleitung</span></a></li>
@endsection
