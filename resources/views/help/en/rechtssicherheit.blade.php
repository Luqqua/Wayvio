@extends('help.article-layout')
@section('meta_title', 'Legal & GDPR — Imprint, Privacy Policy, Cookie Consent | ' . config('app.name'))
@section('meta_description', 'Imprint, privacy policy and cookie consent: what Wayvio prepares and what you fill in. Tools to help you prepare — final review is your responsibility.')
@section('breadcrumb_trail')<span class="here">Legal &amp; GDPR</span>@endsection
@section('art_title')Legal & GDPR — imprint, privacy policy and cookie consent.@endsection
@section('art_lede')
  {{ config('app.name') }} provides tools for imprint, privacy policy and cookie consent. They help you prepare — completeness and accuracy is your responsibility as operator. When in doubt, consult a lawyer.
@endsection
@section('content')
  <div class="callout warn"><div class="ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.3 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg></div><div><p class="callout-title">Not legal advice</p><p>{{ config('app.name') }} is not a lawyer and does not replace legal consultation. The tools and information provided are for orientation only. For binding advice on your specific situation, consult a qualified lawyer.</p></div></div>
  <h2 id="imprint">Filling in the imprint</h2>
  <p>In many countries, commercial and semi-commercial websites are legally required to display an imprint with full contact details. Go to <strong>Legal</strong> and fill in all required fields:</p>
  <ul>
    <li><strong>Name &amp; address</strong> — full postal address of the responsible person</li>
    <li><strong>Contact</strong> — email address (required), phone number (recommended)</li>
    <li><strong>Company registration / VAT ID</strong> — if applicable</li>
  </ul>
  <p>Once the required details are saved, the imprint gets its own page and is linked at the bottom of your page.</p>
  <h2 id="privacy">Filling in the privacy policy</h2>
  <p>GDPR requires operators to transparently inform visitors about personal data processing. Under <strong>Legal</strong> you find a template that you adapt to your offer. It can take your contact details from the imprint.</p>
  <h3>What the template covers</h3>
  <ul>
    <li>Hosting and server logs</li>
    <li>{{ config('app.name') }} contact forms</li>
    <li>All providers you can embed with Smart Embed, e.g. YouTube, Google Maps or Calendly</li>
    <li>Rights of your visitors</li>
  </ul>
  <p>The template does not detect which blocks you use. Check yourself whether everything fits. If you use something the template does not mention, add it.</p>
  <h2 id="cookie-consent">Cookie consent &amp; third parties</h2>
  <p>External content such as YouTube, Google Maps, Instagram or booking widgets needs the consent of your visitors. {{ config('app.name') }} asks for it automatically: the content only loads once the visitor agrees. There is nothing to set up.</p>
  <h2 id="responsibility">Responsibility &amp; disclaimer</h2>
  <div class="table-scroll" role="region" aria-labelledby="responsibility" tabindex="0">
  <table>
    <thead><tr><th>Content</th><th>Responsibility</th></tr></thead>
    <tbody>
      <tr><td>Your own texts &amp; images</td><td>Fully with you as operator</td></tr>
      <tr><td>Embedded external content</td><td>You as embedder — check copyright &amp; licences</td></tr>
      <tr><td>Linked external pages</td><td>No liability for linked content, but link consciously</td></tr>
      <tr><td>Form data &amp; enquiries</td><td>You as recipient — ensure secure transmission &amp; storage</td></tr>
    </tbody>
  </table>
  </div>
@endsection
@section('related')
  <li><a href="{{ route('help.en.embed-blocks') }}"><b>Embed content correctly</b><span>Embeds &amp; Forms · 5 min · Guide</span></a></li>
  <li><a href="{{ route('help.en.quickstart.user') }}"><b>Quick start for users</b><span>Getting Started · 5 min · Step-by-step</span></a></li>
  <li><a href="{{ route('help.en.faq') }}"><b>FAQ</b><span>Q&amp;A · All answers</span></a></li>
@endsection
