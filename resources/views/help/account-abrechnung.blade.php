@extends('help.article-layout')

@section('meta_title', 'Account & Abrechnung — Plan, Rechnungen, 2FA & Kündigung | ' . config('app.name'))
@section('meta_description', 'Plan upgraden oder downgraden, Zahlungen einsehen, Zwei-Faktor-Authentifizierung aktivieren und Konto kündigen.')

@section('breadcrumb_trail')
  <span class="here">Account &amp; Abrechnung</span>
@endsection

@section('art_title')Account & Abrechnung — Plan, Rechnungen, Sicherheit und Kündigung.@endsection

@section('art_lede')
  Alles rund um deinen {{ config('app.name') }}-Account: Plan upgraden oder downgraden, Zahlungen einsehen, Zwei-Faktor-Authentifizierung einrichten und das Konto bei Bedarf kündigen.
@endsection

@section('content')

  <h2 id="plan-wechseln">Plan upgraden oder downgraden</h2>
  <p>Deinen Plan verwaltest du unter <strong>Abonnement</strong>. Dort siehst du deinen aktuellen Plan, alle verfügbaren Optionen und den nächsten Abrechnungszeitpunkt.</p>

  <h3>Upgrade</h3>
  <p>Ein Upgrade wird sofort wirksam. Du zahlst anteilig (pro-rata) für die restlichen Tage des laufenden Abrechnungszeitraums — die Differenz wird automatisch von deiner hinterlegten Zahlungsmethode abgezogen.</p>

  <h3>Downgrade</h3>
  <p>Ein Downgrade wird zum Ende des aktuellen Abrechnungszeitraums wirksam. Bis dahin behältst du alle Features deines aktuellen Plans. Stelle sicher, dass deine Seite nach dem Downgrade noch im neuen Plan-Umfang liegt — z.&nbsp;B. bei eigenen Domains oder der Zahl der Blöcke. Inhalte wie Formulareinsendungen oder Analytics-Daten, die das Kontingent des neuen Plans überschreiten, sind nach dem Downgrade nicht mehr einsehbar. Speichere solche Daten daher vorher lokal — Formulareinsendungen werden nach 30 Tagen gelöscht.</p>

  <h2 id="rechnungen">Zahlungen &amp; Rechnungen</h2>
  <p>Deine Zahlungen und Rechnungen kannst du unter <strong>Abonnement → Zahlung &amp; Rechnungen</strong> einsehen und als PDF herunterladen.</p>

  <h2 id="2fa">Zwei-Faktor-Authentifizierung (2FA)</h2>
  <p>Zwei-Faktor-Authentifizierung schützt deinen Account, selbst wenn dein Passwort kompromittiert wurde. Sie lässt sich direkt unter <strong>Einstellungen</strong> aktivieren und deaktivieren.</p>

  <div class="callout warn">
    <div class="ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.3 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg></div>
    <div>
      <p class="callout-title">Wiederherstellungscodes sicher aufbewahren</p>
      <p>Verlierst du dein Gerät und hast keine Wiederherstellungscodes, verlierst du möglicherweise den Zugang zu deinem Account. Speichere die Codes in einem Passwort-Manager oder drucke sie aus und bewahre sie sicher auf.</p>
    </div>
  </div>

  <h2 id="kuendigung">Abo kündigen oder Konto löschen</h2>
  <p>Dein Abo kündigst du unter <strong>Abonnement → Abo kündigen</strong> oder über <strong>Verträge hier kündigen</strong> unten auf der Website. Die Kündigung wird zum Ende des aktuellen Abrechnungszeitraums wirksam — bis dahin hast du weiterhin vollen Zugriff und kannst sie unter <strong>Abonnement</strong> zurücknehmen.</p>
  <p><strong>Zu einem späteren Datum kündigen.</strong> Du kannst auch ein Datum in den nächsten 11 Monaten wählen. Bis dahin verlängert sich dein Abo wie gewohnt, danach läuft es noch bis zum Ende des bezahlten Monats. Die Bestätigung nennt dir das genaue Ende und die letzte Abbuchung. Eine weitere Kündigung kann das Ende nur vorziehen. Willst du ein späteres Ende, nimm die Kündigung zurück und kündige neu.</p>
  <p><strong>Kauf oder Upgrade widerrufen.</strong> Als Verbraucher kannst du innerhalb von 14 Tagen ohne Angabe von Gründen widerrufen, unter <strong>Abonnement → Vertrag widerrufen</strong> oder per E-Mail. Den Eingang bestätigen wir sofort per E-Mail.</p>
  <p><strong>Kündigen oder widerrufen ohne Login.</strong> Dafür reichen dein Name und die E-Mail deines Kontos. Das geht auch, wenn du gerade mit einem anderen Konto angemeldet bist. Die Bestätigung geht immer an diese E-Mail. Hat jemand anderes für dich gekündigt, nimmst du die Kündigung direkt aus der E-Mail zurück.</p>
  <p><strong>Deine Kundennummer</strong> steht in deinen Abo-E-Mails, unter <strong>Abonnement</strong> und in den <strong>Einstellungen</strong>. Nenne sie, wenn du uns schreibst. Dann finden wir dein Konto schneller.</p>
  <p>Dein Konto löschst du unter <strong>Einstellungen → Konto löschen</strong>. Damit endet auch ein laufendes Abo sofort, und alle Daten werden dauerhaft gelöscht.</p>

  <div class="callout">
    <div class="ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg></div>
    <div>
      <p class="callout-title">Fragen zur Rechnung oder Abrechnung?</p>
      <p>Schreib uns an <a href="mailto:support@wayvio.de">support@wayvio.de</a> — wir klären Rechnungsfragen in der Regel innerhalb eines Werktags.</p>
    </div>
  </div>

@endsection

@section('related')
  <li><a href="{{ route('help.quickstart.user') }}"><b>Schnellstart für Nutzer</b><span>Erste Schritte · 5 Min · Schritt-für-Schritt</span></a></li>
  <li><a href="{{ route('help.quickstart.agency') }}"><b>Schnellstart für Agenturen</b><span>Agentur &amp; White-Label · 8 Min · Schritt-für-Schritt</span></a></li>
  <li><a href="{{ route('help.faq') }}"><b>Häufige Fragen &amp; Antworten</b><span>Q&amp;A · Alle Themen</span></a></li>
@endsection
