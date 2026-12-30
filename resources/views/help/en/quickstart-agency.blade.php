@extends('help.article-layout')

@section('meta_title', 'Agency account — manage hubs in one place | ' . config('app.name'))
@section('meta_description', 'Why an agency account? Create hubs, switch between clients, custom domain, analytics and meta data per hub.')

@section('breadcrumb_trail')
  <span class="here">Agency &amp; White-Label</span>
@endsection
@section('art_title')Agency account — manage several client hubs in one place.@endsection
@section('art_lede')
  With an agency account you manage up to {{ config('tiers.agency.billing_max_hubs', 10) }} hubs from a single interface. Each hub has its own domain, analytics and meta data, and you switch between them with a few clicks.
@endsection

@section('content')
  <h2 id="why-agency">Why an agency account?</h2>
  <p>A standard account is meant for a single hub. With an agency account you manage several hubs in one place, switch between them in the sidebar and use your own branding — without separate logins per client.</p>
  <h2 id="manage-hubs">Creating and managing hubs</h2>
  <p>You find all your hubs under <strong>Hubs</strong>. There you see how many of your slots are used and can create new hubs or manage existing ones.</p>
  <p>For a new hub you choose a display name and a URL ending. The URL ending becomes the address of the hub (<code>wayvio.de/your-ending</code>). Once a custom domain is connected, it is used instead.</p>
  <p>Each hub can be published or hidden, deactivated (it keeps its slot but cannot be reached) or permanently deleted.</p>
  <div class="callout tip"><div class="ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg></div><div><p class="callout-title">Slots</p><p>Your plan determines how many hubs you can run at the same time. Deactivated hubs still use a slot — it only becomes free once the hub is permanently deleted.</p></div></div>
  <h2 id="switch-hubs">Switching between hubs</h2>
  <p>In the sidebar, <strong>Your hubs</strong> shows the active hub. With <strong>Switch hub</strong> you choose another one. All settings, blocks and the preview then refer to this hub.</p>
  <h2 id="domain-per-hub">Custom domain per hub</h2>
  <p>Each hub can have its own domain. You enter it under <strong>Domain</strong> while the hub is active. Alternatively, <a href="{{ route('help.en.white-label') }}">White-Label</a> lets you set up one agency domain for all hubs.</p>
  <h2 id="analytics-meta">Analytics and meta data per hub</h2>
  <p>Analytics, form submissions and meta data always belong to one hub. When you switch hubs, you only see the data of that hub.</p>
@endsection

@section('related')
  <li><a href="{{ route('help.en.white-label') }}"><b>Your own logo &amp; branding</b><span>White-Label · 6 min · Guide</span></a></li>
  <li><a href="{{ route('help.en.domains') }}"><b>Connect domain &amp; set up DNS</b><span>Domains &amp; SSL · 4 min · Guide</span></a></li>
  <li><a href="{{ route('help.en.embed-blocks') }}"><b>Embed content correctly</b><span>Embeds &amp; Forms · 5 min · Guide</span></a></li>
@endsection
