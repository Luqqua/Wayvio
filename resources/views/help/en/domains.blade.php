@extends('help.article-layout')

@section('meta_title', 'Connect your own domain — configure DNS correctly | ' . config('app.name'))
@section('meta_description', 'Step-by-step guide: connect your own domain, set DNS records, and let SSL certificates be issued automatically.')

@section('breadcrumb_trail')
  <span class="here">Domains &amp; SSL</span>
@endsection
@section('art_title')Connect your own domain with {{ config('app.name') }} — configure DNS correctly.@endsection
@section('art_lede')
  This guide walks you through connecting a domain like <code>yourdomain.com</code> to your {{ config('app.name') }} page. You create a DNS record at your provider and check at the end that connection and SSL certificate are in place. Custom domains are available from Pro.
@endsection

@section('content')

  <p>Before you start: you need access to your <strong>{{ config('app.name') }} account</strong> and your domain provider's <strong>DNS management panel</strong>. The setup takes 5–10 minutes — DNS propagation can take up to 24 hours but is usually complete within minutes.</p>

  <div class="callout tip">
    <div class="ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg></div>
    <div>
      <p class="callout-title">Don't have a domain yet?</p>
      <p>You can run your {{ config('app.name') }} page at <code>wayvio.de/your-name</code> first and add a custom domain later at any time.</p>
    </div>
  </div>

  <h2 id="step-1">1. Add domain in dashboard</h2>
  <p>Open <strong>Domain</strong> in the dashboard, enter your domain — e.g. <code>www.yourdomain.com</code> — and click <em>Connect domain</em>. The domain with nothing in front of it (<code>yourdomain.com</code>) cannot be connected directly, always use <code>www</code> or another name in front.</p>

  <h2 id="step-2">2. Add CNAME record at your provider</h2>
  <p>Log in to your domain provider and open DNS management. Create the following record:</p>

  <div class="table-scroll" role="region" aria-labelledby="step-2" tabindex="0">
  <table>
    <thead>
      <tr><th>Type</th><th>Host</th><th>Value</th><th>TTL</th></tr>
    </thead>
    <tbody>
      <tr><td><code>CNAME</code></td><td><code>www</code></td><td><code>{{ config('custom-domains.cname_target') ?: 'customers.wayvio.de' }}</code></td><td>3600</td></tr>
    </tbody>
  </table>
  </div>

  <p>Your page will then be accessible at <code>https://www.yourdomain.com</code>.</p>

  <div class="callout tip">
    <div class="ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg></div>
    <div>
      <p class="callout-title">Set up a redirect from the root domain</p>
      <p>So visitors who type <code>yourdomain.com</code> (without www) also reach your page, set up a <strong>URL redirect</strong> from <code>yourdomain.com</code> to <code>www.yourdomain.com</code> at your provider. Look for an option called "Redirect", "URL Forwarding", or similar in your provider's control panel.</p>
    </div>
  </div>

  <h2 id="step-3">3. Verify connection &amp; SSL</h2>
  <p>Back in the dashboard, run the check. {{ config('app.name') }} verifies the CNAME record and automatically issues an SSL certificate.</p>
  <ol>
    <li>Click <em>Verify</em> at your domain.</li>
    <li>It usually takes a few minutes until the record is found and the certificate is issued.</li>
    <li>Once the status shows <em>Active &amp; secure</em> and your page is published, it is live at <code>https://www.yourdomain.com</code>.</li>
  </ol>

  <h2 id="troubleshooting">Common issues</h2>
  <h3>The status does not change</h3>
  <p>DNS propagation can take up to 24 hours depending on provider. Check whether another record exists for the same host, it blocks the CNAME.</p>

  <h3>Visitors see an error page</h3>
  <p>Your page is not published yet. You change that under <strong>Page settings</strong>.</p>

@endsection

@section('related')
  <li><a href="{{ route('help.en.quickstart.user') }}"><b>Quick start for users</b><span>Getting Started · 5 min · Step-by-step</span></a></li>
  <li><a href="{{ route('help.en.faq') }}"><b>DNS &amp; SSL FAQ</b><span>Q&amp;A · All answers</span></a></li>
@endsection
