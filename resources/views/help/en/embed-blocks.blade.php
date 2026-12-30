@extends('help.article-layout')

@section('meta_title', 'Embeds & Forms — Instagram, YouTube, Maps and contact forms | ' . config('app.name'))
@section('meta_description', 'Which providers are supported, how consent works, how to protect performance and set up a native contact form.')

@section('breadcrumb_trail')
  <span class="here">Embeds &amp; Forms</span>
@endsection
@section('art_title')Embeds &amp; Forms — embed content correctly and handle consent.@endsection
@section('art_lede')
  Smart Embed lets you integrate external content into your {{ config('app.name') }} page — from booking widgets to maps and social media feeds. This guide shows which embeds work, what to watch out for with consent, and how to set up a native contact form.
@endsection

@section('content')
  <h2 id="embed-block">How Smart Embed works</h2>
  <p>Add the block <strong>Smart Embed</strong>, choose the provider and paste the link. {{ config('app.name') }} only loads the content once the visitor agrees. The block adapts to any screen width.</p>
  <div class="callout tip"><div class="ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg></div><div><p class="callout-title">Use native blocks for simple content</p><p>For a simple link to Instagram, YouTube or Spotify a link block is usually enough. Embeds load additional scripts and take longer.</p></div></div>
  <h2 id="supported-embeds">Supported providers</h2>
  <div class="table-scroll" role="region" aria-labelledby="supported-embeds" tabindex="0">
  <table>
    <thead><tr><th>Provider</th><th>Type</th></tr></thead>
    <tbody>
      <tr><td>YouTube</td><td>Video / playlist</td></tr>
      <tr><td>Instagram</td><td>Post</td></tr>
      <tr><td>Spotify</td><td>Track / album / playlist / podcast</td></tr>
      <tr><td>Google Maps</td><td>Map / location</td></tr>
      <tr><td>Calendly</td><td>Appointments</td></tr>
      <tr><td>Tally</td><td>Form</td></tr>
      <tr><td>Gumroad</td><td>Product / shop</td></tr>
      <tr><td>Kit</td><td>Newsletter form</td></tr>
      <tr><td>Resmio</td><td>Restaurant booking / menu</td></tr>
    </tbody>
  </table>
  </div>
  <h2 id="consent">Consent handling</h2>
  <p>{{ config('app.name') }} automatically asks for consent before external content loads. If the visitor declines, a link in your button style appears instead.</p>
  <div class="callout warn"><div class="ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.3 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg></div><div><p class="callout-title">You are legally responsible</p><p>All third-party providers you embed must be listed in your <strong>privacy policy</strong>. The template under <strong>Legal</strong> covers the providers above. When in doubt, consult a lawyer.</p></div></div>
  <h2 id="performance">Protecting page performance</h2>
  <ul>
    <li>Keep only essential embeds active — each one adds loading time.</li>
    <li>Place heavier embeds lower on the page (below the fold).</li>
    <li>Check mobile performance after every change.</li>
    <li>Use no more than 2–3 embeds per page.</li>
  </ul>
  <h2 id="contact-form">Set up a native contact form</h2>
  <p>The <strong>Contact Form</strong> block works without a third-party service (from Basic). Submissions land directly in your dashboard under <strong>Forms</strong>, where you can also export them as CSV. You do not get an email for new submissions.</p>
@endsection

@section('related')
  <li><a href="{{ route('help.en.rechtssicherheit') }}"><b>Cookie consent &amp; third parties</b><span>Legal &amp; GDPR · 6 min · Guide</span></a></li>
  <li><a href="{{ route('help.en.quickstart.user') }}"><b>Quick start for users</b><span>Getting Started · 5 min · Step-by-step</span></a></li>
  <li><a href="{{ route('help.en.faq') }}"><b>FAQ</b><span>Q&amp;A · All answers</span></a></li>
@endsection
