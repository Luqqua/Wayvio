@php
  $shareDomains = array_filter(explode(',', str_replace(' ', '', (string) env('SUPPORTED_DOMAINS'))));
  $shareTargets = $shareDomains !== []
    ? array_map(fn (string $domain): array => ['https://'.$domain.'/'.$usrhandl, $domain], $shareDomains)
    : [[$profileUrl, str_replace(['http://', 'https://'], '', parse_url($profileUrl, PHP_URL_HOST) ?: url(''))]];
@endphp
<div class="wv-topbar">
  <div class="wv-topbar-page">
    <button type="button" class="btn btn-ghost btn-icon d-lg-none" data-wv-rail-open aria-controls="wv-rail" aria-expanded="false" aria-label="{{ __('messages.shell.menu') }}"><i class="bi bi-list" aria-hidden="true"></i></button>
    <div class="wv-topbar-name">
      <a class="mw-100" href="{{ $profileUrl }}" target="_blank" rel="noopener">{{ preg_replace('#^https?://#', '', $profileUrl) }}</a>
      <span class="wv-status {{ $activeEditorPublished ? 'is-on' : 'is-warn' }}">{{ $activeEditorPublished ? __('messages.hub.publish.status_published') : __('messages.hub.publish.status_unpublished') }}</span>
    </div>
  </div>
  <div class="wv-topbar-actions">
    <div class="dropdown">
      <button type="button" class="btn btn-ghost btn-icon dropdown-toggle" id="wv-share" data-bs-toggle="dropdown" aria-expanded="false" aria-label="{{ __('messages.Share your profile') }}"><i class="bi bi-share" aria-hidden="true"></i></button>
      <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="wv-share">
        <li><h6 class="dropdown-header">{{ __('messages.Share your profile:') }}</h6></li>
        @foreach($shareTargets as [$shareUrl, $shareLabel])
          <li><button type="button" class="dropdown-item share-button" data-share="{{ $shareUrl }}"><i class="bi bi-files" aria-hidden="true"></i>{{ $shareLabel }}</button></li>
        @endforeach
        <li><hr class="dropdown-divider"></li>
        <li><button type="button" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#staticBackdrop"><i class="bi bi-qr-code-scan" aria-hidden="true"></i>{{ __('messages.QR Code') }}</button></li>
      </ul>
    </div>
    <a class="btn btn-outline-secondary btn-sm d-none d-md-inline-flex" href="{{ $profileUrl }}" target="_blank" rel="noopener">{{ __('messages.View Page') }}</a>
    @if($canPublishActiveHub)
      <form method="POST" action="{{ hubRoute('page.publication') }}" data-wv-confirm="{{ __('messages.hub.publish.confirm_publish_title') }}" data-wv-confirm-body="{{ __('messages.hub.publish.confirm_publish_body') }}" data-wv-confirm-action="{{ __('messages.hub.publish.action_publish') }}">
        @csrf
        <input type="hidden" name="publish" value="1">
        <button type="submit" class="btn btn-primary btn-sm">{{ __('messages.hub.publish.action_publish') }}</button>
      </form>
    @endif
  </div>
</div>
