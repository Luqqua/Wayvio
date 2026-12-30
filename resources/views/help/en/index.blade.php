@extends('help.layout')

@section('meta_title', config('app.name') . ' — Help Center')
@section('meta_description', 'Guides, step-by-step instructions and answers — from your first block stack to white-label agency setup.')

@section('main')

<header class="page-head on-petrol">
  <div class="container">
    <h1 class="page-title">How can we help?</h1>
    <p class="section-sub">Guides, step-by-step instructions and answers — from your first block stack to white-label agency setup.</p>
  </div>
</header>

<section class="section">
  <div class="container">
    <div class="section-head">
      <h2 class="section-title">These guides help most people.</h2>
    </div>
    <div class="sheet guides">
      <a href="{{ route('help.en.quickstart.user') }}" class="guide">
        <h3>From zero to live in 5 minutes: your first block stack.</h3>
        <p>Choose a template, stack blocks, connect a domain — the fastest way to your first published page.</p>
        <span class="guide-meta">Getting Started · 5 min · Step-by-step</span>
      </a>
      <a href="{{ route('help.en.domains') }}" class="guide">
        <h3>Connect your own domain — configure DNS correctly.</h3>
        <p>CNAME record and automatic SSL: what to enter at your domain provider.</p>
        <span class="guide-meta">Domains &amp; SSL · 4 min · Guide</span>
      </a>
      <a href="{{ route('help.en.embed-blocks') }}" class="guide">
        <h3>Embed content correctly — Instagram, YouTube, Maps and forms.</h3>
        <p>Which embeds are allowed, how to handle consent and protect page performance.</p>
        <span class="guide-meta">Embeds &amp; Forms · 5 min · Guide</span>
      </a>
      <a href="{{ route('help.en.analytics') }}" class="guide">
        <h3>Understand analytics — reading visitors, clicks and conversions.</h3>
        <p>All metrics explained: CTR, traffic sources and how to optimise with data.</p>
        <span class="guide-meta">Analytics · 5 min · Guide</span>
      </a>
    </div>
  </div>
</section>

<section class="section topics-section">
  <div class="container">
    <div class="section-head">
      <h2 class="section-title">Choose a topic.</h2>
      <p class="section-sub">Sorted by topic — from onboarding to white-label.</p>
    </div>
    <div class="topics">
      <article class="topic">
        <div>
          <h3>Getting Started</h3>
          <p>Set up your account, choose a template, and publish your first block stack.</p>
        </div>
        <ul>
          <li><a href="{{ route('help.en.quickstart.user') }}">Quick start: hub live in 5 minutes</a></li>
          <li><a href="{{ route('help.en.seitenaufbau') }}">Recommended page structure</a></li>
          <li><a href="{{ route('help.en.analytics') }}">Understanding analytics &amp; click data</a></li>
        </ul>
      </article>
      <article class="topic">
        <div>
          <h3>Block Stack &amp; Editor</h3>
          <p>Choose, stack, reorder and customise blocks — no classic editor, pure stacking.</p>
        </div>
        <ul>
          <li><a href="{{ route('help.en.block-editor') }}">All block types overview</a></li>
          <li><a href="{{ route('help.en.header-modi') }}">Header area: logo, title or description in focus</a></li>
        </ul>
      </article>
      <article class="topic">
        <div>
          <h3>Domains &amp; SSL</h3>
          <p>Connect your own domain, use sub-domains and understand automatic SSL certificates.</p>
        </div>
        <ul>
          <li><a href="{{ route('help.en.domains') }}">Connect domain — SSL is set up automatically</a></li>
        </ul>
      </article>
      <article class="topic">
        <div>
          <h3>Legal &amp; GDPR</h3>
          <p>Imprint, privacy policy and cookie consent — tools for preparation. Final review is your responsibility.</p>
        </div>
        <ul>
          <li><a href="{{ route('help.en.rechtssicherheit') }}">Imprint, privacy policy &amp; cookie consent</a></li>
        </ul>
      </article>
      <article class="topic">
        <div>
          <h3>SEO &amp; Meta Data</h3>
          <p>Title tags, descriptions, link previews and technical basics for better discoverability.</p>
        </div>
        <ul>
          <li><a href="{{ route('help.en.seo-meta') }}">Title, description, Open Graph &amp; indexing</a></li>
        </ul>
      </article>
      <article class="topic">
        <div>
          <h3>Embeds &amp; Forms</h3>
          <p>Instagram, YouTube, Spotify, Maps, Calendly — and native contact forms without third parties.</p>
        </div>
        <ul>
          <li><a href="{{ route('help.en.embed-blocks') }}">Embed content: YouTube, Maps, Instagram &amp; more</a></li>
        </ul>
      </article>
      <article class="topic">
        <div>
          <h3>Q&amp;A &amp; FAQ</h3>
          <p>Setup, embeds, domains, SEO and agency workflows — direct answers to the most common questions.</p>
        </div>
        <ul>
          <li><a href="{{ route('help.en.faq') }}">All questions &amp; answers</a></li>
        </ul>
      </article>
      <article class="topic">
        <div>
          <h3>Account &amp; Billing</h3>
          <p>Switch plans, manage payment details, download invoices, cancel account.</p>
        </div>
        <ul>
          <li><a href="{{ route('help.en.account-abrechnung') }}">Plans, invoices, 2FA &amp; cancellation</a></li>
        </ul>
      </article>
      <article class="topic">
        <div>
          <h3>Agency &amp; White-Label</h3>
          <p>Manage multiple clients centrally, use your own brand.</p>
        </div>
        <ul>
          <li><a href="{{ route('help.en.quickstart.agency') }}">Agency account &amp; hub management</a></li>
          <li><a href="{{ route('help.en.white-label') }}">White-label: your own logo &amp; branding</a></li>
        </ul>
      </article>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head">
      <h2 class="section-title">Two paths to get started.</h2>
      <p class="section-sub">Whether you're publishing a first page or managing multiple client hubs: here's the fastest entry point.</p>
    </div>
    <div class="paths">
      <a href="{{ route('help.en.quickstart.user') }}" class="path on-petrol">
        <h3>Quick start for users</h3>
        <p>From an empty template to a published page in 5 minutes: profile, block stack, CTA and links.</p>
        <span class="btn btn-lg btn-accent">Open user guide</span>
      </a>
      <a href="{{ route('help.en.quickstart.agency') }}" class="path">
        <h3>Quick start for agencies</h3>
        <p>Create client hubs, switch between them and use your own brand.</p>
        <span class="btn btn-lg btn-primary">Open agency guide</span>
      </a>
    </div>
  </div>
</section>

<section class="section on-teal">
  <div class="container">
    <h2 class="section-title">Didn't find what you were looking for?</h2>
    <p class="section-sub">Write to us directly — we usually respond within 24 hours on business days, often much faster. Pro and agency customers have prioritised support.</p>
    <div class="contact-actions">
      <a href="mailto:support@wayvio.de" class="btn btn-primary btn-lg">Contact support</a>
      <a href="{{ route('help.en.faq') }}" class="btn btn-outline btn-lg">All Q&amp;A</a>
    </div>
  </div>
</section>

@endsection
