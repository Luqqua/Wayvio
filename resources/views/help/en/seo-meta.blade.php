@extends('help.article-layout')
@section('meta_title', 'SEO & Meta Data — Title, Description, Open Graph & Favicon | ' . config('app.name'))
@section('meta_description', 'Fill in title, description, Open Graph fields, favicon and the robots setting correctly.')
@section('breadcrumb_trail')<span class="here">SEO &amp; Meta Data</span>@endsection
@section('art_title')SEO & Meta Data — title, description, Open Graph and favicon.@endsection
@section('art_lede')
  {{ config('app.name') }} handles the technical SEO basics and sets sensible defaults, even if you change nothing. From Pro you can adjust title, description, Open Graph fields, favicon and crawling under <strong>Meta tag</strong>. The image in the link preview is your profile picture.
@endsection
@section('content')
  <div class="callout tip"><div class="ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg></div><div><p class="callout-title">What {{ config('app.name') }} handles automatically</p><p>Clean HTML markup, canonical URLs, HTTPS and fast load times are active without configuration. All fields are optional — empty fields fall back to defaults.</p></div></div>
  <h2 id="title-meta">Title, description &amp; keywords</h2>
  <h3>Title</h3>
  <p>The title appears as the clickable headline in search results and in the browser tab. Keep it under <strong>60 characters</strong> and put the most important keyword as early as possible.</p>
  <ul>
    <li><strong>Good:</strong> <code>Photographer Berlin — Weddings &amp; Portraits · Jane Smith</code></li>
    <li><strong>Less good:</strong> <code>Welcome to my homepage — Jane Smith Photography Berlin</code></li>
  </ul>
  <h3>Description</h3>
  <p>The description appears as the text below the title in search results. Stay under <strong>155 characters</strong> and include a clear call to action.</p>
  <h3>SEO keywords</h3>
  <p>Search engines hardly use this field any more. Rather invest your time in title and description.</p>
  <h2 id="open-graph">Social sharing — Open Graph &amp; Twitter card</h2>
  <p>When someone shares your link, these fields are used for the preview card.</p>
  <div class="table-scroll" role="region" aria-labelledby="open-graph" tabindex="0">
  <table>
    <thead><tr><th>Field</th><th>Effect</th></tr></thead>
    <tbody>
      <tr><td>Open Graph title</td><td>Headline of the link preview</td></tr>
      <tr><td>Open Graph description</td><td>Text of the link preview</td></tr>
      <tr><td>Twitter card type</td><td>Display on X / Twitter (summary or summary_large_image)</td></tr>
      <tr><td>OG locale</td><td>Language of the page for social platforms (e.g. <code>en_GB</code>)</td></tr>
    </tbody>
  </table>
  </div>
  <h2 id="favicon">Favicon</h2>
  <p>The favicon appears in the browser tab and in bookmarks. Upload it under <strong>Meta tag → Favicon</strong> as PNG, JPG or WebP, up to 256 × 256 px.</p>
  <h2 id="robots">Robots &amp; canonical URL</h2>
  <p>With <strong>Robots</strong> you control whether search engines may index your page. Without a setting of your own it is not indexed. For Google to include it, choose <em>index, follow</em>.</p>
  <div class="table-scroll" role="region" aria-labelledby="robots" tabindex="0">
  <table>
    <thead><tr><th>Setting</th><th>Meaning</th></tr></thead>
    <tbody>
      <tr><td>index, follow</td><td>Index the page, follow links</td></tr>
      <tr><td>noindex, follow</td><td>Do not index, still follow links (default)</td></tr>
      <tr><td>index, nofollow</td><td>Index, but do not follow links</td></tr>
      <tr><td>noindex, nofollow</td><td>Neither index nor follow links</td></tr>
    </tbody>
  </table>
  </div>
  <p>If your page can be reached at several addresses, enter the preferred one as <strong>canonical URL</strong>.</p>
  <div class="callout warn"><div class="ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.3 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg></div><div><p class="callout-title">SEO takes time</p><p>Google typically indexes new pages within days to weeks. Visible ranking improvements develop over weeks and months — not overnight.</p></div></div>
@endsection
@section('related')
  <li><a href="{{ route('help.en.quickstart.user') }}"><b>Quick start for users</b><span>Getting Started · 5 min · Step-by-step</span></a></li>
  <li><a href="{{ route('help.en.rechtssicherheit') }}"><b>Imprint, privacy &amp; consent</b><span>Legal &amp; GDPR · 6 min · Guide</span></a></li>
  <li><a href="{{ route('help.en.domains') }}"><b>Connect your own domain</b><span>Domains &amp; SSL · 4 min · Guide</span></a></li>
@endsection
