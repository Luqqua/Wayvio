@extends('help.article-layout')
@section('meta_title', 'Block Stack & Editor — all block types & customisation | ' . config('app.name'))
@section('meta_description', 'How the block stack works: add, reorder and customise blocks. Overview of all block types and the settings for colours and background.')
@section('breadcrumb_trail')<span class="here">Block Stack &amp; Editor</span>@endsection
@section('art_title')Block Stack & Editor — choose, stack and customise blocks.@endsection
@section('art_lede')
  {{ config('app.name') }} doesn't use a classic text editor. Instead, you choose pre-built blocks, stack them vertically and customise content and colours — no code, no drag-and-drop chaos.
@endsection
@section('content')
  <div class="callout tip"><div class="ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg></div><div><p class="callout-title">The principle in one sentence</p><p>Every page is a vertical stack of blocks. You decide which blocks are included and in what order — no blank canvas, no pixel wrestling.</p></div></div>
  <h2 id="add-block">Adding &amp; reordering blocks</h2>
  <p>Under <strong>Blocks</strong> you see your current stack and, on large screens, a preview next to it. To add a block:</p>
  <ol>
    <li>Click <em>Add new Block</em>.</li>
    <li>Choose the type, fill it in and save.</li>
    <li>Drag the new block to the position you want or use the up and down arrows.</li>
  </ol>
  <h2 id="block-types">Overview of all block types</h2>
  <h3>Links &amp; contact</h3>
  <ul>
    <li><strong>Link in your style</strong> — clickable link to any URL, in the style of your buttons.</li>
    <li><strong>Link in brand style</strong> — link to a well-known website, with its logo and colours.</li>
    <li><strong>Email address</strong> — clickable email address, opens a new message.</li>
    <li><strong>Telephone number</strong> — clickable phone number, starts a call.</li>
    <li><strong>vCard</strong> — digital business card to save, with name, addresses, phone and email.</li>
  </ul>
  <h3>Content &amp; structure</h3>
  <ul>
    <li><strong>Text</strong> — free-form text, not clickable. Ideal for short descriptions or "about me".</li>
    <li><strong>Heading</strong> — groups your blocks into sections.</li>
    <li><strong>Separator</strong> — horizontal line between two blocks.</li>
    <li><strong>Spacer</strong> — empty space with adjustable height.</li>
  </ul>
  <h3>Offers &amp; trust</h3>
  <ul>
    <li><strong>Services</strong> — list for menus, products or services, with prices if you like.</li>
    <li><strong>USP Cards</strong> — up to three reasons to choose you, each with an icon.</li>
    <li><strong>Social Proof</strong> — up to 5 customer reviews with stars and name, without external scripts.</li>
  </ul>
  <h3>Contact &amp; info</h3>
  <ul>
    <li><strong>Contact Form</strong> — native form without third parties. Submissions go directly to your dashboard.</li>
    <li><strong>Opening Hours</strong> — structured overview of weekdays and times.</li>
  </ul>
  <h3>External content</h3>
  <ul>
    <li><strong>Smart Embed</strong> — content from YouTube, Instagram, Spotify, Google Maps, Calendly and other providers. It only loads once visitors agree.</li>
  </ul>
  <p>Your name, description and profile picture are not a block. You edit them under <strong>Header area</strong>. Links to your social media profiles go under <strong>Blocks → Page Icons</strong>, imprint and privacy policy under <strong>Legal</strong>.</p>
  <div class="callout warn"><div class="ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.3 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg></div><div><p class="callout-title">Less is more</p><p>Pages with more than 10–12 blocks lose focus and convert worse. Start with the minimum, and only add more once analytics show what your visitors are looking for.</p></div></div>
  <h2 id="colours">Colours &amp; background</h2>
  <p>You set colours for the whole page, they apply to all blocks.</p>
  <div class="table-scroll" role="region" aria-labelledby="colours" tabindex="0">
  <table>
    <thead><tr><th>Setting</th><th>Where</th><th>Effect</th></tr></thead>
    <tbody>
      <tr><td>Template</td><td>Design</td><td>Look of the whole page. Some templates have fixed colours.</td></tr>
      <tr><td>Background</td><td>Design</td><td>Template, your own image (from Basic), one colour or a gradient</td></tr>
      <tr><td>Text &amp; accent color</td><td>Design</td><td>Texts, icons and button borders</td></tr>
      <tr><td>Button style</td><td>Buttons</td><td>Colour, gradient, border and corners of the buttons</td></tr>
    </tbody>
  </table>
  </div>
@endsection
@section('related')
  <li><a href="{{ route('help.en.quickstart.user') }}"><b>Quick start for users</b><span>Getting Started · 5 min · Step-by-step</span></a></li>
  <li><a href="{{ route('help.en.header-modi') }}"><b>Header modes</b><span>Block Stack · 4 min · Guide</span></a></li>
  <li><a href="{{ route('help.en.seo-meta') }}"><b>SEO &amp; meta data</b><span>SEO · 5 min · Guide</span></a></li>
@endsection
