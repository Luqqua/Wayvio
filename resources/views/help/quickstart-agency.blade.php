@extends('help.article-layout')

@section('meta_title', 'Agentur-Account — Hubs zentral verwalten | ' . config('app.name'))
@section('meta_description', 'Warum ein Agentur-Account? Hubs anlegen, zwischen Kunden wechseln, eigene Domain, Analytics und Meta-Daten pro Hub.')

@section('breadcrumb_trail')
  <span class="here">Agentur &amp; White-Label</span>
@endsection

@section('art_title')Agentur-Account — mehrere Kunden-Hubs zentral verwalten.@endsection

@section('art_lede')
  Mit einem Agentur-Account verwaltest du bis zu {{ config('tiers.agency.billing_max_hubs', 10) }} Hubs aus einer einzigen Oberfläche. Jeder Hub ist vollständig isoliert — eigene Domain, eigene Analytics, eigene Meta-Daten — und lässt sich mit wenigen Klicks wechseln.
@endsection

@section('content')

  <h2 id="warum-agentur">Warum ein Agentur-Account?</h2>
  <p>Ein Standard-Account ist für einen einzelnen Hub gedacht. Sobald du mehrere Kunden betreust, wird der Agentur-Account relevant: Du erhältst eine zentrale Hub-Verwaltung, einen schnellen Workspace-Wechsel direkt in der Sidebar und White-Label-Optionen für dein eigenes Branding — alles ohne separate Logins pro Kunde.</p>

  <h2 id="hubs-verwalten">Hubs anlegen und verwalten</h2>
  <p>Alle deine Kunden-Hubs findest du unter <strong>Hubs</strong>. Dort siehst du auf einen Blick, wie viele deiner gebuchten Slots belegt sind, und kannst neue Hubs anlegen oder bestehende verwalten.</p>
  <p>Beim Anlegen eines neuen Hubs vergibst du einen <strong>Anzeigenamen</strong> und eine <strong>URL-Endung</strong> — aus der URL-Endung entsteht die Standard-Adresse des Hubs (<code>wayvio.de/deine-endung</code>). Sobald eine eigene Domain verbunden ist, wird diese stattdessen verwendet.</p>
  <p>Jeder Hub kann einzeln <strong>öffentlich oder privat</strong> geschaltet, <strong>deaktiviert</strong> (Slot bleibt belegt, Hub ist nicht erreichbar) oder bei Bedarf <strong>endgültig gelöscht</strong> werden.</p>

  <div class="callout tip">
    <div class="ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg></div>
    <div>
      <p class="callout-title">Slots</p>
      <p>Dein Plan legt fest, wie viele Hubs du gleichzeitig betreiben kannst. Deaktivierte Hubs belegen weiterhin einen Slot — erst nach endgültigem Löschen wird der Slot freigegeben.</p>
    </div>
  </div>

  <h2 id="workspace-wechsel">Zwischen Hubs wechseln</h2>
  <p>In der Sidebar findest du unter <strong>Deine Hubs</strong> den aktuell aktiven Hub. Mit <strong>Hub wechseln</strong> wählst du einen anderen aus. Alle Einstellungen, der Block-Editor und die Vorschau beziehen sich dann auf diesen Hub.</p>

  <h2 id="domain-pro-hub">Eigene Domain pro Hub</h2>
  <p>Jeder Hub kann mit einer eigenen Custom Domain verbunden werden. Die Domain wird im Hub-Kontext unter <strong>Domain</strong> eingetragen — unabhängig von allen anderen Hubs. So kann jeder Kunde unter seiner eigenen Domain erreichbar sein. Alternativ lässt sich über <a href="{{ route('help.white-label') }}">White-Label</a> eine globale Agentur-Domain einrichten, unter der dann alle Hubs erreichbar sind — statt der Standard-Domain wayvio.de.</p>

  <h2 id="analytics-meta">Analytics und Meta-Daten pro Hub</h2>
  <p>Analytics und Meta-Daten sind immer hubspezifisch. Wechselst du den aktiven Workspace, siehst du ausschließlich die Daten des jeweiligen Hubs — Seitenaufrufe, Klicks und Conversion-Daten sind nicht hub-übergreifend vermischt. Ebenso sind Meta-Daten wie Seitentitel, Beschreibung und Open-Graph-Felder pro Hub individuell einstellbar.</p>

@endsection

@section('related')
  <li><a href="{{ route('help.quickstart.user') }}"><b>Schnellstart für Nutzer</b><span>Erste Schritte · 5 Min · Schritt-für-Schritt</span></a></li>
  <li><a href="{{ route('help.white-label') }}"><b>White-Label einrichten</b><span>Agentur &amp; White-Label · 5 Min · Leitfaden</span></a></li>
  <li><a href="{{ route('help.domains') }}"><b>Domain verbinden — SSL wird automatisch eingerichtet</b><span>Domains &amp; SSL · 4 Min · Anleitung</span></a></li>
@endsection
