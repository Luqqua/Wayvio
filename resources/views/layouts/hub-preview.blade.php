{{-- Live view of a hub: a column from 1200 px, below that a dialog behind [data-wv-preview-open].
     assets/js/dashboard-shell.js moves the frame and offers window.wvPreview.reload().
     Expects $previewSlug. --}}
@php
  $previewTitle = rtrim(trim(__('messages.Preview')), ':');
@endphp
<aside class="wv-preview" data-wv-preview aria-labelledby="wv-preview-title">
  <h2 id="wv-preview-title">{{ $previewTitle }}</h2>
  <iframe id="frPreview1" title="{{ $previewTitle }}" loading="lazy" src="{{ url('/' . $previewSlug) }}?studio_preview=1">{{ __('messages.No compatible browser') }}</iframe>
</aside>
<dialog class="wv-dialog wv-preview-dialog" id="wv-preview-dialog" aria-labelledby="wv-preview-dialog-title">
  <div class="wv-dialog-head">
    <h2 id="wv-preview-dialog-title">{{ $previewTitle }}</h2>
    <button type="button" class="btn-close" data-wv-preview-close aria-label="{{ __('messages.Close') }}"></button>
  </div>
</dialog>
