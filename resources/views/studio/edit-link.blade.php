@extends('layouts.sidebar')

@push('sidebar-stylesheets')
<script src="{{ asset('assets/external-dependencies/fontawesome.js') }}" defer></script>
@endpush

@section('content')
@php
  $isEditing = (int) ($LinkID ?? 0) > 0;
  $blockTypes = collect($LinkTypes)->map(function ($type): array {
      return [
          'name' => $type['typename'],
          'icon' => $type['icon'],
          'title' => block_text_translation_check($type['title']) ? bt($type['title']) : __('messages.block.title.' . $type['typename']),
          'description' => bt($type['description']) ?? __('messages.block.description.' . $type['typename']),
      ];
  });
  $currentType = $blockTypes->firstWhere('name', $typename);
@endphp

<div class="wv-page wv-page-form">
  <div class="wv-page-head">
    <h1>{{ $isEditing ? __('messages.blocks.edit') : __('messages.Add new Link') }}</h1>
  </div>

  @if ($errors->any())
    <div class="alert alert-danger" role="alert">
      <i class="bi bi-exclamation-triangle" aria-hidden="true"></i>
      <div>
        {{ __('messages.Please complete all required fields before saving.') }}
        @foreach ($errors->all() as $error)
          <div>{{ $error }}</div>
        @endforeach
      </div>
    </div>
  @endif

  @unless ($isEditing)
    <ul class="wv-picker" id="wv-block-picker" aria-label="{{ __('messages.Select Block') }}" @if ($typename !== '') hidden @endif>
      @foreach ($blockTypes as $type)
        <li>
          <button type="button" data-typeid="{{ $type['name'] }}" class="wv-pick{{ $type['name'] === 'link' ? ' is-default' : '' }}">
            <span class="wv-block-icon" aria-hidden="true"><i class="{{ $type['icon'] }}"></i></span>
            <span>
              <strong>{{ $type['title'] }}</strong>
              <small>{{ $type['description'] }}</small>
            </span>
          </button>
        </li>
      @endforeach
    </ul>
  @endunless

  <form class="card" action="{{ hubRoute('addLink') }}" method="post" id="my-form"
        data-form-url="{{ url('/studio/linkparamform_part') }}" data-loading-text="{{ __('messages.Loading...') }}" data-error-text="{{ __('messages.blocks.load_failed') }}" @if ($typename === '') hidden @endif>
    @method('POST')
    @csrf
    <input type="hidden" name="linkid" value="{{ $LinkID }}">
    <input type="hidden" name="page_id" value="{{ (int) ($selectedPageId ?? 0) }}">
    <input type="hidden" name="typename" value="{{ $typename }}">

    <div class="wv-current-block">
      <span class="wv-block-icon" aria-hidden="true"><i class="{{ $currentType['icon'] ?? 'bi bi-boxes' }}"></i></span>
      <h2 tabindex="-1">{{ $currentType['title'] ?? '' }}</h2>
      @unless ($isEditing)
        <button type="button" class="btn btn-outline-secondary btn-sm" id="btnLinkType">{{ __('messages.Select Block') }}</button>
      @endunless
    </div>

    <div class="card-body">
      <div id="link_params" class="wv-fields" aria-live="off"></div>
      <div class="wv-form-actions">
        <button type="submit" class="btn btn-primary">{{ __('messages.Save') }}</button>
        <button type="submit" class="btn btn-outline-secondary" name="param" value="add_more">{{ __('messages.Save and Add More') }}</button>
        <a class="btn btn-ghost" href="{{ url('studio/links') }}">{{ __('messages.Cancel') }}</a>
      </div>
    </div>
  </form>
</div>
@endsection

@push('sidebar-scripts')
@foreach (['assets/js/url-fields.js', 'assets/js/block-editor.js'] as $script)
<script src="{{ asset($script) }}?v={{ filemtime(base_path($script)) }}"></script>
@endforeach
@endpush
