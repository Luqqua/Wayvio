@extends('help.article-layout')
@section('meta_title', 'White-Label — your own logo & branding on client hubs | ' . config('app.name'))
@section('meta_description', 'White-label for agencies: one domain for all hubs and your own logo instead of Wayvio branding.')
@section('breadcrumb_trail')<span class="here">White-Label</span>@endsection
@section('art_title')White-Label — your own logo and branding on all client hubs.@endsection
@section('art_lede')
  With white-label you set up your own agency domain and your own logo — on every hub you manage. Visitors no longer see {{ config('app.name') }} there.
@endsection
@section('content')
  <div class="callout tip"><div class="ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg></div><div><p class="callout-title">White-label is an agency feature</p><p>You find all options under <strong>Branding</strong> in the sidebar. The entry is only visible with the Agency plan.</p></div></div>
  <h2 id="why-white-label">Why white-label?</h2>
  <p>As an agency you deliver finished hubs to your clients. With white-label their visitors see your brand and your domain instead of {{ config('app.name') }}.</p>
  <h2 id="agency-domain">Agency domain</h2>
  <p>You can set up one domain for all your hubs. The URL ending of each hub is added as a path:</p>
  <ul>
    <li><code>www.youragency.com/client-a</code></li>
    <li><code>www.youragency.com/client-b</code></li>
  </ul>
  <p>Enter the domain under <strong>Branding → Agency Domain</strong>. Then create the CNAME record shown there at your domain provider and click <em>Verify</em>. Until the check has passed, the domain is not active.</p>
  <h2 id="agency-branding">Agency branding</h2>
  <p>By default the {{ config('app.name') }} logo appears at the bottom of a hub. With agency branding you replace it with your own.</p>
  <p>Upload a logo (JPG, PNG or WebP) and, if you like, enter a link for it, e.g. to your agency website. The logo applies to all your hubs, you can hide it for each hub under <strong>Page settings</strong>.</p>
@endsection
@section('related')
  <li><a href="{{ route('help.en.quickstart.agency') }}"><b>Agency quick start</b><span>Agency · 8 min · Step-by-step</span></a></li>
  <li><a href="{{ route('help.en.account-abrechnung') }}"><b>Upgrade plan</b><span>Account &amp; Billing · 4 min · Guide</span></a></li>
@endsection
