@extends('layouts.sidebar')

@push('sidebar-stylesheets')
<script src="{{ asset('assets/external-dependencies/fontawesome.js') }}" defer></script>
@endpush

@section('content')
@php
  $blocks = $links->getCollection()
      ->filter(fn ($link) => isset($buttonNames[$link->button_id]) && $buttonNames[$link->button_id] !== 'icon')
      ->values();
  $addBlockUrl = route('showButtons', ['page_id' => $activePageId]);
  $mainPlatforms = [
      'instagram' => 'Instagram',
      'tiktok' => 'TikTok',
      'youtube' => 'YouTube',
      'facebook' => 'Facebook',
      'x-twitter' => 'X',
      'snapchat' => 'Snapchat',
  ];
  $morePlatforms = [
      'mastodon' => 'Mastodon',
      'github' => 'GitHub',
      'twitch' => 'Twitch',
      'linkedin' => 'LinkedIn',
      'discord' => 'Discord',
      'reddit' => 'Reddit',
      'pinterest' => 'Pinterest',
      'telegram' => 'Telegram',
      'whatsapp' => 'WhatsApp',
      'behance' => 'Behance',
      'dribbble' => 'Dribbble',
      'bluesky' => 'Bluesky',
      'threads' => 'Threads',
  ];
@endphp

<div class="wv-page">
  <div class="wv-page-head">
    <h1>{{ __('messages.My Links') }}</h1>
    <div class="wv-page-actions">
      <button type="button" class="btn btn-outline-secondary d-xl-none" data-wv-preview-open aria-haspopup="dialog">{{ rtrim(trim(__('messages.Preview')), ':') }}</button>
      <a class="btn btn-outline-secondary" href="#icons">{{ __('messages.Page Icons') }}</a>
      <a class="btn btn-primary" href="{{ $addBlockUrl }}"><i class="bi bi-plus-lg" aria-hidden="true"></i>{{ __('messages.Add new Link') }}</a>
    </div>
  </div>

  <div class="wv-with-preview">
    <div class="wv-with-preview-main">
      <x-feedback />

      @if ($blocks->isEmpty())
        <div class="card wv-empty">
          <p>{{ __('messages.No Link Added') }}</p>
          <a class="btn btn-primary" href="{{ $addBlockUrl }}"><i class="bi bi-plus-lg" aria-hidden="true"></i>{{ __('messages.Add new Link') }}</a>
        </div>
      @else
        <div>
          <ul class="wv-stack" id="links-table-body" aria-label="{{ __('messages.My Links') }}"
              data-page="{{ $links->currentPage() }}" data-per-page="{{ $pagePage }}" data-sort-url="{{ hubRoute('sortLinks') }}"
              data-position-text="{{ __('messages.blocks.position') }}" data-error-text="{{ __('messages.blocks.sort_failed') }}">
            @foreach ($blocks as $link)
              @include('studio.block-row', ['buttonName' => (string) $buttonNames[$link->button_id]])
            @endforeach
          </ul>
          <div class="visually-hidden" id="wv-stack-status" role="status" aria-live="polite"></div>
          @if ($blocks->count() > 3)
            <a class="wv-stack-add" href="{{ $addBlockUrl }}"><i class="bi bi-plus-lg" aria-hidden="true"></i>{{ __('messages.Add new Link') }}</a>
          @endif
        </div>
      @endif

      @if ($links->hasPages())
        {{ $links->links() }}
      @endif

      <section class="card" id="icons" aria-labelledby="icons-title">
        <div class="card-header"><h2 class="card-title" id="icons-title">{{ __('messages.Page Icons') }}</h2></div>
        <div class="card-body">
          <form class="wv-fields" action="{{ hubRoute('editIcons') }}" method="post">
            @csrf
            <div class="wv-platforms">
              @foreach ($mainPlatforms as $platform => $platformLabel)
                @include('studio.page-icon-row')
              @endforeach
            </div>
            <details class="wv-more" id="more-page-icons" @if ($pageIcons->hasAny(array_keys($morePlatforms))) open @endif>
              <summary>{{ __('messages.More platforms') }}</summary>
              <div class="wv-platforms">
                @foreach ($morePlatforms as $platform => $platformLabel)
                  @include('studio.page-icon-row')
                @endforeach
              </div>
            </details>
            <div class="wv-form-actions">
              <button type="submit" class="btn btn-primary">{{ __('messages.Save') }}</button>
            </div>
          </form>
          @foreach ($mainPlatforms + $morePlatforms as $platform => $platformLabel)
            @if ($pageIcons->has($platform))
              <form id="delete-page-icon-{{ $platform }}" method="POST" action="{{ hubRoute('deleteLink', $pageIcons[$platform]->id) }}"
                    data-wv-confirm="{{ __('messages.Delete') }}" data-wv-confirm-body="{{ __('messages.confirm_delete', ['title' => $platformLabel]) }}"
                    data-wv-confirm-action="{{ __('messages.Delete') }}" data-wv-confirm-danger hidden>
                @csrf
                @method('DELETE')
              </form>
            @endif
          @endforeach
        </div>
      </section>
    </div>

    @include('layouts.hub-preview', ['previewSlug' => $activePageSlug])
  </div>
</div>
@endsection

@push('sidebar-scripts')
@foreach (['assets/js/url-fields.js', 'assets/js/block-list.js'] as $script)
<script src="{{ asset($script) }}?v={{ filemtime(base_path($script)) }}"></script>
@endforeach
@endpush
