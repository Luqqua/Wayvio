@extends('help.article-layout')

@section('meta_title', 'Q&A — Frequently Asked Questions | ' . config('app.name'))
@section('meta_description', 'Answers to the most common questions about setup, embed blocks, domains, SEO and agency workflows.')

@php
  $faqGroups = [
    ['title' => 'Setup and structure', 'items' => [
      ['q' => 'How do I start a hub without missing important steps?', 'a' => 'Start with the quick-start guide for your role. Define a primary conversion goal (e.g. booking or contact) — this guides all further decisions. Build the core blocks first (intro, offer, trust, CTA) and add optional elements in a second pass.'],
      ['q' => 'Which block order is recommended?', 'a' => 'A proven structure: Hero/intro, core offer, trust elements, primary CTA, then secondary details and links. This order helps both visitors and search engines quickly understand the page\'s focus.'],
      ['q' => 'How do I make the best use of pre-built templates?', 'a' => 'A template sets the look of your page, not its content. You can switch it at any time under Design, your blocks stay. Some templates have fixed colours, others you adjust yourself.'],
    ]],
    ['title' => 'Embed blocks', 'items' => [
      ['q' => 'When should I use an embed block?', 'a' => 'Use embeds for content from supported providers that has no block of its own (e.g. Calendly, Google Maps or Spotify). Native blocks are generally faster for simple content.'],
      ['q' => 'How do I prevent embeds from affecting performance?', 'a' => 'Keep only essential embeds active. Place heavier modules lower on the page. Check mobile performance after every change. Too many simultaneous embeds can significantly delay First Contentful Paint.'],
      ['q' => 'Do embeds need consent handling?', 'a' => 'Yes, and ' . config('app.name') . ' asks for it automatically: external content only loads once the visitor agrees. Make sure your privacy policy lists the providers you use.'],
    ]],
    ['title' => 'Domains and SSL', 'items' => [
      ['q' => 'Which DNS records do I need for a custom domain?', 'a' => 'A CNAME record pointing to <code>' . (config('custom-domains.cname_target') ?: 'customers.wayvio.de') . '</code>, created for whichever subdomain you choose — e.g. <code>www.yourdomain.com</code>, <code>hub.yourdomain.com</code>, or <code>www.hub.yourdomain.com</code>. The bare root domain (<code>yourdomain.com</code> with nothing in front of it) can never be connected directly, since a CNAME record cannot exist at the root of a DNS zone — set up a URL redirect from the root domain to your chosen subdomain at your domain provider so visitors without a subdomain still reach your page. Details and provider-specific notes are in the domains guide.'],
      ['q' => 'Why is my domain not active yet after the DNS update?', 'a' => 'DNS propagation may still be in progress. Wait until the TTL expires and check that only the required records are active. Duplicate or conflicting CNAME records are the most common cause of issues.'],
      ['q' => 'Can I use any subdomain, or does it have to be www?', 'a' => 'Any subdomain works — <code>www.yourdomain.com</code>, <code>hub.yourdomain.com</code>, even <code>www.hub.yourdomain.com</code> are all connected the same way via a CNAME record, with SSL automatically included. The only requirement is that it can\'t be the bare root domain on its own.'],
    ]],
    ['title' => 'SEO and visibility', 'items' => [
      ['q' => 'How do I optimise my page for search engines?', 'a' => 'From Pro you set a meaningful title (max. 60 chars) and description (max. 155 chars) under Meta tag. Structure your blocks with headings. ' . config('app.name') . ' handles all technical SEO basics out of the box.'],
      ['q' => 'Will my page be automatically indexed by Google?', 'a' => 'No. Pages are not indexed by default (noindex). With Pro or Agency you can choose "index, follow" for Robots under Meta tag so Google can include your page.'],
    ]],
    ['title' => 'Agency workflows', 'items' => [
      ['q' => 'How do I scale hub deployment for multiple clients?', 'a' => 'Use the same template for all clients, consistent naming conventions and a QA checklist for every handoff. A consistent rollout process minimises domain, content and SEO errors.'],
      ['q' => 'Which KPIs should I track for client hubs?', 'a' => 'Proven metrics: time-to-live per hub, domain/SSL error rate, conversion trend per hub and lead time from briefing to launch. Live analytics are available directly in the ' . config('app.name') . ' dashboard.'],
    ]],
  ];
  $faqSchemaItems = [];
  foreach ($faqGroups as $group) {
    foreach ($group['items'] as $item) {
      $faqSchemaItems[] = ['@type' => 'Question', 'name' => strip_tags($item['q']), 'acceptedAnswer' => ['@type' => 'Answer', 'text' => strip_tags($item['a'])]];
    }
  }
@endphp

@push('help-head')
  <script type="application/ld+json">
    {!! json_encode(['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $faqSchemaItems], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
  </script>
@endpush

@section('breadcrumb_trail')
  <span class="here">Q&amp;A</span>
@endsection
@section('art_title', 'Frequently Asked Questions')
@section('art_lede')
  This FAQ covers setup, embed blocks, domains, SEO and agency workflows — with direct, practical answers.
@endsection

@section('content')
  @foreach($faqGroups as $group)
    <h2>{{ $group['title'] }}</h2>
    @foreach($group['items'] as $item)
      <h3>{{ $item['q'] }}</h3>
      <p>{!! $item['a'] !!}</p>
    @endforeach
  @endforeach
@endsection

@section('related')
  <li><a href="{{ route('help.en.quickstart.user') }}"><b>Quick start for users</b><span>Getting Started · 5 min · Step-by-step</span></a></li>
  <li><a href="{{ route('help.en.domains') }}"><b>Connect domain &amp; set up DNS</b><span>Domains &amp; SSL · 4 min · Guide</span></a></li>
  <li><a href="{{ route('help.en.embed-blocks') }}"><b>Embed content correctly</b><span>Embeds &amp; Forms · 5 min · Guide</span></a></li>
@endsection
