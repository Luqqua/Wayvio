@extends('blog.layout')

@php
  $isEn = $locale === 'en';
  $canonicalUrl = wayvioCanonicalUrl($post['path']);

  $structuredData = [
    '@context' => 'https://schema.org',
    '@type' => 'BlogPosting',
    'headline' => $post['title'],
    'description' => $post['description'],
    'inLanguage' => $locale,
    'datePublished' => $post['published_at']->toAtomString(),
    'dateModified' => $lastModified->toAtomString(),
    'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => $canonicalUrl],
    'author' => ['@type' => 'Organization', 'name' => config('app.name'), 'url' => wayvioCanonicalUrl('/')],
    'publisher' => ['@type' => 'Organization', 'name' => config('app.name'), 'url' => wayvioCanonicalUrl('/')],
  ];
  if ($post['image'] !== null) {
    $structuredData['image'] = [wayvioCanonicalUrl($post['image'])];
  }
@endphp

@push('blog-head')
<meta property="article:published_time" content="{{ $post['published_at']->toAtomString() }}">
<meta property="article:modified_time" content="{{ $lastModified->toAtomString() }}">
<script type="application/ld+json">{!! json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush

@section('main')
<header class="doc-head">
  <div class="container">
    <p class="breadcrumb"><a href="{{ url($isEn ? '/blog/en' : '/blog') }}">{{ $isEn ? 'All articles' : 'Alle Artikel' }}</a></p>
    <h1 class="art-title">{{ $post['title'] }}</h1>
    @if($introHtml !== '')
      <div class="art-intro">{!! $introHtml !!}</div>
    @endif
    <div class="post-meta">
      <time datetime="{{ $post['published_at']->toDateString() }}">{{ $post['published_at']->locale($locale)->isoFormat('LL') }}</time>
      <span class="sep" aria-hidden="true"></span>
      <span>{{ $readingMinutes }} {{ $isEn ? 'min read' : 'Min. Lesezeit' }}</span>
      @if($post['updated_at'] !== null)
        <span class="sep" aria-hidden="true"></span>
        <span>{{ $isEn ? 'Updated' : 'Aktualisiert' }} <time datetime="{{ $post['updated_at']->toDateString() }}">{{ $post['updated_at']->locale($locale)->isoFormat('LL') }}</time></span>
      @endif
    </div>
  </div>
</header>

<div class="doc-body">
  <div class="container doc-grid">
    <div>
    @if($post['image'] !== null)
      <figure class="art-cover">
        <img src="{{ asset($post['image']) }}" alt="{{ $post['title'] }}" @if($post['image_width']) width="{{ $post['image_width'] }}" height="{{ $post['image_height'] }}" @endif fetchpriority="high" decoding="async">
      </figure>
    @endif

    <article class="article">
      {!! $bodyHtml !!}
    </article>
    </div>

    @if($relatedPosts !== [])
      <aside class="doc-aside" aria-labelledby="related-title">
        <h2 id="related-title">{{ $isEn ? 'More articles' : 'Weitere Artikel' }}</h2>
        <ul class="related-list">
          @foreach($relatedPosts as $relatedPost)
            <li><a href="{{ url($relatedPost['path']) }}"><b>{{ $relatedPost['title'] }}</b><span>{{ $relatedPost['published_at']->locale($locale)->isoFormat('LL') }}</span></a></li>
          @endforeach
        </ul>
      </aside>
    @endif
  </div>
</div>
@endsection
