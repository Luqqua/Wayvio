@extends('help.article-layout')

@section('meta_title', 'Eigene Domain verbinden — DNS konfigurieren | ' . config('app.name'))
@section('meta_description', 'Schritt-für-Schritt-Anleitung: eigene Domain verbinden, DNS-Einträge setzen, SSL-Zertifikat automatisch ausstellen lassen.')

@section('breadcrumb_trail')
  <span class="here">Domains &amp; SSL</span>
@endsection

@section('art_title')Eigene Domain mit {{ config('app.name') }} verbinden — DNS sauber konfigurieren.@endsection

@section('art_lede')
  In dieser Anleitung verbindest du eine Domain wie <code>deinname.de</code> mit deinem {{ config('app.name') }}-Auftritt. Du legst einen DNS-Eintrag bei deinem Anbieter an und prüfst am Ende, ob die Verbindung und das SSL-Zertifikat stehen. Eigene Domains gibt es ab Pro.
@endsection

@section('content')

  <p>Bevor du startest: Du brauchst Zugriff auf deinen <strong>{{ config('app.name') }}-Account</strong> und auf das <strong>DNS-Verwaltungs-Panel</strong> deines Domain-Providers (z.&nbsp;B. Strato, IONOS, GoDaddy). Die Umstellung dauert in der Regel 5–10 Minuten — die DNS-Verbreitung kann anschließend bis zu 24 Stunden dauern, ist meist aber innerhalb weniger Minuten abgeschlossen.</p>

  <div class="callout tip">
    <div class="ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg></div>
    <div>
      <p class="callout-title">Du hast noch keine Domain?</p>
      <p>Du kannst deine {{ config('app.name') }}-Seite zunächst unter <code>wayvio.de/dein-name</code> betreiben und die eigene Domain später jederzeit nachreichen.</p>
    </div>
  </div>

  <h2 id="schritt-1">1. Domain im Dashboard hinzufügen</h2>
  <p>Öffne im Dashboard <strong>Domain</strong>, trage deine Wunsch-Domain ein — z.&nbsp;B. <code>www.deinname.de</code> — und klicke auf <em>Domain verbinden</em>. Die Domain ohne etwas davor (<code>deinname.de</code>) lässt sich nicht direkt verbinden, nimm immer <code>www</code> oder einen anderen Namen davor.</p>

  <h2 id="schritt-2">2. CNAME-Eintrag beim Provider hinterlegen</h2>
  <p>Logge dich beim Anbieter deiner Domain ein und öffne die DNS-Verwaltung. Lege folgenden Eintrag an:</p>

  <div class="table-scroll" role="region" aria-labelledby="schritt-2" tabindex="0">
  <table>
    <thead>
      <tr><th>Typ</th><th>Host</th><th>Wert</th><th>TTL</th></tr>
    </thead>
    <tbody>
      <tr><td><code>CNAME</code></td><td><code>www</code></td><td><code>{{ config('custom-domains.cname_target') ?: 'customers.wayvio.de' }}</code></td><td>3600</td></tr>
    </tbody>
  </table>
  </div>

  <p>Deine Seite ist damit unter <code>https://www.deinname.de</code> erreichbar.</p>

  <div class="callout tip">
    <div class="ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg></div>
    <div>
      <p class="callout-title">Weiterleitung von der Root-Domain einrichten</p>
      <p>Damit Besucher, die <code>deinname.de</code> (ohne www) eingeben, ebenfalls ankommen, richte zusätzlich eine <strong>URL-Weiterleitung</strong> von <code>deinname.de</code> auf <code>www.deinname.de</code> bei deinem Provider ein. Diese Option findest du je nach Anbieter unter „Weiterleitung", „Redirect" oder „URL-Forwarding".</p>
    </div>
  </div>

  <h2 id="schritt-3">3. Verbindung &amp; SSL prüfen</h2>
  <p>Zurück im Dashboard kannst du den Verbindungs-Check starten. {{ config('app.name') }} prüft, ob der CNAME-Eintrag korrekt gesetzt ist und stellt automatisch ein SSL-Zertifikat aus.</p>

  <ol>
    <li>Klicke im Dashboard bei deiner Domain auf <em>Jetzt prüfen</em>.</li>
    <li>Meist dauert es wenige Minuten, bis der Eintrag gefunden und das Zertifikat erstellt ist.</li>
    <li>Sobald der Status auf <em>Aktiv &amp; sicher</em> steht und deine Seite veröffentlicht ist, ist deine Seite über <code>https://www.deinname.de</code> erreichbar.</li>
  </ol>

  <h2 id="troubleshooting">Häufige Probleme</h2>

  <h3>Der Status ändert sich nicht</h3>
  <p>Die DNS-Verbreitung kann je nach Provider bis zu 24 Stunden dauern. Prüfe, ob es für denselben Host noch einen anderen Eintrag gibt, er blockiert den CNAME.</p>

  <h3>Besucher sehen eine Fehlerseite</h3>
  <p>Deine Seite ist noch nicht veröffentlicht. Das änderst du unter <strong>Seiteneinstellungen</strong>.</p>

  <h3>Domain zeigt auf alte Seite</h3>
  <p>Browser-Cache und CDN-Layer können alte Inhalte für kurze Zeit zwischenspeichern. Teste mit einem Incognito-Fenster und warte nach dem Wechsel ein paar Minuten.</p>

  <div class="callout">
    <div class="ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg></div>
    <div>
      <p class="callout-title">Funktioniert nach 24 h immer noch nicht?</p>
      <p>Schreib uns mit der Domain und einem Screenshot deines DNS-Panels — wir schauen dann gemeinsam drauf.</p>
    </div>
  </div>

@endsection

@section('related')
  <li><a href="{{ route('help.faq') }}"><b>DNS &amp; SSL — häufige Fragen</b><span>Q&amp;A · 4 Min · Antworten</span></a></li>
  <li><a href="{{ route('help.quickstart.user') }}"><b>Schnellstart für Nutzer</b><span>Erste Schritte · 5 Min · Schritt-für-Schritt</span></a></li>
  <li><a href="{{ route('help.embed-blocks') }}"><b>Embeds richtig einbinden</b><span>Embeds &amp; Formulare · 5 Min · Leitfaden</span></a></li>
@endsection
