@extends('help.article-layout')

@section('meta_title', 'Quick Start for Users — Hub live in 5 minutes | ' . config('app.name'))
@section('meta_description', 'Step-by-step guide for users: set up account, choose template, build block stack and publish your page.')

@section('breadcrumb_trail')
  <span class="here">Getting Started</span>
@endsection
@section('art_title')Quick Start for Users — from empty template to published page.@endsection
@section('art_lede')
  This guide takes you through account setup, template selection, block stack and going live — in 5 minutes. No code, no technical knowledge required — {{ config('app.name') }} is an all-in-one solution out of the box.
@endsection

@section('content')

  <div class="callout tip">
    <div class="ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg></div>
    <div>
      <p class="callout-title">What is the block stack mechanism?</p>
      <p>{{ config('app.name') }} doesn't use a classic editor. You choose pre-built blocks (e.g. links, services, opening hours, contact form) and stack them on top of each other. The order is set by drag &amp; drop — that's it.</p>
    </div>
  </div>

  <h2 id="step-1">1. Set up your account</h2>
  <p>Register with your email address and confirm your account via the link sent to you. You set your name, short description and profile picture under <strong>Header area</strong> — all of it can be changed at any time.</p>

  <h2 id="step-2">2. Choose a template</h2>
  <p>You choose a template under <strong>Design</strong>. It sets the look of your page, your blocks stay when you switch.</p>

  <figure>
    <img src="{{ asset('assets/landingpage/en/templates.webp') }}?v={{ filemtime(base_path('assets/landingpage/en/templates.webp')) }}" width="1532" height="1120" alt="Template selection" loading="lazy" decoding="async">
    <figcaption>Every template is a starting point. Some have fixed colours, others you adjust yourself.</figcaption>
  </figure>

  <h2 id="step-3">3. Build your block stack</h2>
  <p>Under <strong>Blocks</strong> you see your current block stack and, on large screens, a preview next to it. Add blocks, reorder them by drag &amp; drop and edit their content.</p>

  <h3>Recommended base structure</h3>
  <ol>
    <li><strong>Header area</strong> — name, short description, image</li>
    <li><strong>Core offer</strong> — what you provide, in 1–2 sentences</li>
    <li><strong>Primary CTA</strong> — booking, contact form or most important link at the top</li>
    <li><strong>Trust elements</strong> — reviews, references, logos</li>
    <li><strong>Further links</strong> — social media, portfolio, secondary CTAs</li>
  </ol>

  <div class="callout warn">
    <div class="ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.3 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg></div>
    <div>
      <p class="callout-title">Keep a clear focus</p>
      <p>Too many blocks dilute the goal of your page. Start with the minimum (header area, most important link, 2–3 more links) and only add more when you know what your visitors need.</p>
    </div>
  </div>

  <h2 id="step-4">4. Set SEO &amp; meta data</h2>
  <p>From Pro you can set title and description for search engines and social media under <strong>Meta tag</strong>. For Google to include your page, choose <em>index, follow</em> under Robots there. Without this setting it does not appear on Google.</p>
  <ul>
    <li><strong>Title</strong> — max. 60 characters, main keyword first</li>
    <li><strong>Meta description</strong> — max. 155 characters, include a call to action</li>
  </ul>

  <h2 id="step-5">5. Check legal requirements</h2>
  <p>{{ config('app.name') }} provides tools for imprint and privacy policy. <strong>Important:</strong> these tools help you prepare — completeness and final review is your responsibility as the operator. If in doubt, consult a lawyer.</p>

  <h2 id="step-6">6. Publish &amp; connect domain</h2>
  <p>Click <em>Publish</em> under <strong>Page settings</strong> — your page is immediately accessible at <code>wayvio.de/your-name</code>. From Pro you can connect your own domain under <strong>Domain</strong>.</p>

  <h3>Pre-launch checklist</h3>
  <ul>
    <li>Primary CTA is visible without scrolling</li>
    <li>All links open correctly (including on mobile)</li>
    <li>Preview viewed on smartphone</li>
    <li>Imprint and privacy policy filled in under <strong>Legal</strong></li>
  </ul>

@endsection

@section('related')
  <li><a href="{{ route('help.en.domains') }}"><b>Connect your own domain</b><span>Domains &amp; SSL · 4 min · Guide</span></a></li>
  <li><a href="{{ route('help.en.embed-blocks') }}"><b>Embed content correctly</b><span>Embeds &amp; Forms · 5 min · Guide</span></a></li>
  <li><a href="{{ route('help.en.faq') }}"><b>Frequently asked questions</b><span>Q&amp;A · All topics</span></a></li>
@endsection
