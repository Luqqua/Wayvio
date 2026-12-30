@extends('help.layout')

@section('main')
@php
  $artLocale = str_starts_with(request()->path(), 'help/en') ? 'en' : 'de';
@endphp
<header class="doc-head">
  <div class="container">
    <nav class="breadcrumb" aria-label="{{ $artLocale === 'en' ? 'Breadcrumb' : 'Brotkrumen' }}">
      <a href="{{ $artLocale === 'en' ? route('help.en.index') : route('help.index') }}">{{ $artLocale === 'en' ? 'Help Center' : 'Hilfezentrum' }}</a>
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
      @yield('breadcrumb_trail')
    </nav>
    <h1 class="art-title">@yield('art_title')</h1>
    <p class="art-lede">@yield('art_lede')</p>
  </div>
</header>

<div class="doc-body">
  <div class="container doc-grid">
    <article class="article">
      @yield('content')
    </article>

    @hasSection('related')
      <aside class="doc-aside" aria-labelledby="related-title">
        <h2 id="related-title">{{ $artLocale === 'en' ? 'Related Articles' : 'Verwandte Artikel' }}</h2>
        <ul class="related-list">
          @yield('related')
        </ul>
      </aside>
    @endif
  </div>
</div>
@endsection
