@extends('layouts.sidebar')

@section('content')
@php
    $legalLocale = $privacyLocale ?? app()->getLocale();
    $legalText = static fn (string $key): string => (string) __('messages.legal.' . $key, [], $legalLocale);
    $legalDocuments = [
        'imprint' => __('messages.imprint.default_title'),
        'privacy' => $legalText('privacy.section_title'),
    ];
@endphp

<div class="wv-page">
  <div class="wv-page-head">
    <div>
      <h1>{{ $legalText('banner.title') }}</h1>
      <p class="wv-page-note">{{ $legalText('banner.subtitle') }} {{ $legalText('banner.missing_data_notice') }} {{ $legalText('banner.privacy_mandatory_notice') }}</p>
    </div>
  </div>

  <div class="wv-sections">
    <x-feedback />

    <nav class="card wv-jump" aria-label="{{ $legalText('banner.title') }}">
      @foreach ($legalDocuments as $document => $documentTitle)
        <a class="wv-row-link" href="{{ url()->full() }}#legal-{{ $document }}">
          <span>{{ $documentTitle }}</span>
          <span>
            <span class="wv-status {{ ($legalStatus[$document] ?? false) ? 'is-on' : 'is-warn' }}">{{ $legalText(($legalStatus[$document] ?? false) ? 'status.live' : 'status.not_shown') }}</span>
            <i class="bi bi-chevron-down" aria-hidden="true"></i>
          </span>
        </a>
      @endforeach
    </nav>

    <x-section id="legal-imprint" :title="$legalDocuments['imprint']">
      <form class="card" action="{{ hubRoute('saveLegal') }}" method="post" autocomplete="off" data-lpignore="true">
        @csrf
        <input type="hidden" name="page_id" value="{{ (int) ($selectedPageId ?? 0) }}">
        <input type="hidden" name="linkid" value="{{ (int) ($imprintLinkId ?? 0) }}">
        <div class="card-body wv-fields">
          @include('imprint.form')
          <div class="wv-form-actions">
            <button type="submit" class="btn btn-primary">{{ __('messages.Save') }}</button>
            <a class="btn btn-ghost" href="{{ url('studio/links') }}">{{ __('messages.Cancel') }}</a>
          </div>
        </div>
      </form>
    </x-section>

    <x-section id="legal-privacy" :title="$legalDocuments['privacy']" :note="$legalText('privacy.always_required_notice')">
      <div class="alert alert-warning">
        <i class="bi bi-exclamation-triangle" aria-hidden="true"></i>
        <div><strong>{{ $legalText('privacy.disclaimer_title') }}</strong> {{ $legalText('privacy.disclaimer_text') }}</div>
      </div>

      <form class="wv-section-body" id="privacy-form" action="{{ hubRoute('savePrivacyAllLayers') }}" method="post" autocomplete="off" data-lpignore="true"
            data-source-imprint="{{ $legalText('privacy.layer1.source.imprint') }}" data-source-custom="{{ $legalText('privacy.layer1.source.custom') }}">
        @csrf
        <input type="hidden" name="page_id" value="{{ (int) ($selectedPageId ?? 0) }}">
        {{-- Enter in a field uses the first submit button. Without this one it would be "regenerate" and replace the own text. --}}
        <button type="submit" class="visually-hidden" name="layer2_action" value="save" tabindex="-1" aria-hidden="true">{{ $legalText('privacy.action.save_all') }}</button>

        @include('studio.legal.layer1')
        @include('studio.legal.layer2')
        @include('studio.legal.layer3')

        <div class="card">
          <div class="card-header"><h3 class="card-title" id="privacy-preview-title">{{ $legalText('privacy.live_output') }}</h3></div>
          <div class="card-body wv-fields">
            <p class="wv-card-note">{{ $legalText('privacy.preview_rule') }}</p>
            <div class="privacy-preview" tabindex="0" role="region" aria-labelledby="privacy-preview-title">{{ $privacyLiveOutput ?? '' }}</div>
          </div>
        </div>

        <div class="wv-form-actions">
          <button type="submit" name="layer2_action" value="save" class="btn btn-primary">{{ $legalText('privacy.action.save_all') }}</button>
        </div>
      </form>
    </x-section>
  </div>
</div>
@endsection

@push('sidebar-scripts')
<script src="{{ asset('assets/js/legal-editor.js') }}?v={{ filemtime(base_path('assets/js/legal-editor.js')) }}"></script>
@endpush
