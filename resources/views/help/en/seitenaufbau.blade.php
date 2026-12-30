@extends('help.article-layout')
@section('meta_title', 'Recommended Page Structure — optimal block order | ' . config('app.name'))
@section('meta_description', 'Which blocks in which order work best: the recommended page structure for local businesses, creatives, hospitality and link-in-bio pages.')
@section('breadcrumb_trail')<span class="here">Page Structure</span>@endsection
@section('art_title')Recommended Page Structure — the optimal block order for your hub.@endsection
@section('art_lede')
  The order of your blocks influences whether visitors stay or bounce. This guide shows proven structures for different goals — from local businesses to link-in-bio pages.
@endsection
@section('content')
  <h2 id="universal">The universal base structure</h2>
  <p>This order works for most goals and industries as a solid starting point:</p>
  <ol>
    <li><strong>Header area</strong> — who you are, what you offer. In one sentence. With profile photo or logo.</li>
    <li><strong>Primary CTA</strong> — the most important action as high up as possible: booking, contact, purchase. No scrolling needed.</li>
    <li><strong>Core offer</strong> — 2–4 specific services or products with brief benefit text.</li>
    <li><strong>Trust elements</strong> — reviews, references, logos, awards. Proof, not claims.</li>
    <li><strong>Secondary links</strong> — social media, portfolio, further pages. No distraction potential at the top, but accessible.</li>
  </ol>
  <div class="callout tip"><div class="ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg></div><div><p class="callout-title">The first visible area is decisive</p><p>What visitors see without scrolling (above the fold) determines whether they stay. The primary CTA must be visible here — without exception.</p></div></div>
  <h2 id="local-business">Structure for local businesses</h2>
  <p>For hair salons, restaurants, tradespeople, doctors, coaches and similar local services:</p>
  <ol>
    <li>Header area (name, short description, photo or logo)</li>
    <li>Link "Book appointment now" or telephone number "Call" — at the very top</li>
    <li>Services (3–5 services briefly described)</li>
    <li>Social Proof (reviews you enter yourself)</li>
    <li>Opening Hours</li>
    <li>Smart Embed: a Google Maps map</li>
    <li>Contact Form as fallback</li>
    <li>Page icons for your social media profiles</li>
  </ol>
  <h2 id="creatives">Structure for creatives &amp; freelancers</h2>
  <p>For photographers, designers, copywriters, musicians and other creatives:</p>
  <ol>
    <li>Header area (name and a short description of what sets you apart, in 5 words)</li>
    <li>Link to your most important project or an embedded video</li>
    <li>Link "Submit project enquiry" or "View portfolio"</li>
    <li>Social Proof (client reviews)</li>
    <li>Link to portfolio website or Behance/Dribbble</li>
    <li>Page icons for your social media profiles</li>
    <li>Contact form</li>
  </ol>
  <h2 id="link-in-bio">Structure for link-in-bio pages</h2>
  <p>For creators, influencers or anyone consolidating their bio links:</p>
  <ol>
    <li>Header area (profile photo, name, short bio)</li>
    <li>Most important link at the very top (e.g. latest YouTube upload, current drop)</li>
    <li>3–5 links sorted by relevance</li>
    <li>Page icons for your social media profiles</li>
    <li>Optional newsletter form from Kit via Smart Embed</li>
  </ol>
  <div class="callout warn"><div class="ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.3 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg></div><div><p class="callout-title">Maximum 8–10 blocks to start</p><p>Every additional block dilutes attention. Start with the minimum and only add when analytics shows what visitors are looking for.</p></div></div>
@endsection
@section('related')
  <li><a href="{{ route('help.en.block-editor') }}"><b>All block types overview</b><span>Block Stack · 6 min · Reference</span></a></li>
  <li><a href="{{ route('help.en.header-modi') }}"><b>Header modes</b><span>Block Stack · 4 min · Guide</span></a></li>
  <li><a href="{{ route('help.en.analytics') }}"><b>Understanding analytics</b><span>Analytics · 5 min · Guide</span></a></li>
@endsection
