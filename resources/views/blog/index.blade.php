@extends('blog.layout')

@section('main')
@php
  $isEn = $locale === 'en';
@endphp

<header class="page-head on-petrol">
  <div class="container">
    @if($isEn)
      <h1 class="page-title">Insights and perspectives on websites, branding and visibility.</h1>
      <p class="section-sub">Practical guides and insights on websites, link-in-bio pages, SEO and white-label setups for agencies.</p>
    @else
      <h1 class="page-title">Wissen und Perspektiven rund um Websites, Branding und Sichtbarkeit.</h1>
      <p class="section-sub">Praxiswissen und Hintergründe zu Websites, Link-in-Bio-Seiten, SEO und White-Label-Setups für Agenturen.</p>
    @endif
  </div>
</header>

<div class="container">
  <div class="post-list">
    @forelse($posts as $post)
      <a href="{{ url($post['path']) }}" class="post-row {{ $post['image'] === null ? 'no-thumb' : '' }}">
        <div>
          <div class="post-meta">
            <time datetime="{{ $post['published_at']->toDateString() }}">{{ $post['published_at']->locale($locale)->isoFormat('LL') }}</time>
            <span class="sep" aria-hidden="true"></span>
            <span>{{ $post['reading_minutes'] }} {{ $isEn ? 'min read' : 'Min. Lesezeit' }}</span>
          </div>
          <h2>{{ $post['title'] }}</h2>
          <p>{{ $post['description'] }}</p>
        </div>
        @if($post['image'] !== null)
          <div class="post-thumb">
            <img src="{{ asset($post['image']) }}" alt="" loading="{{ $loop->first ? 'eager' : 'lazy' }}" decoding="async">
          </div>
        @endif
      </a>
    @empty
      <p class="post-empty">{{ $isEn ? 'The first articles are coming soon.' : 'Hier erscheinen bald die ersten Artikel.' }}</p>
    @endforelse
  </div>
</div>
@endsection
