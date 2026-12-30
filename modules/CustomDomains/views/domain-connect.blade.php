{{-- Panel for one custom domain: its state, or the form to connect one. Data comes from /account/domains (assets/js/domain-settings.js).
     $prefix for the ids, $list: address of the list, $payload: scope and page of a new domain, $placeholder, $texts: empty, pattern, pendingPattern, loadFailed, saveFailed,
     $pageIsPublished, $wayvioPageUrl, $unpublishedText, $publishSettingsUrl, $publishElsewhere: hint when the publish settings cannot be linked --}}
@php
    $domainPanel = [
        'list' => $list,
        'url' => url('/account/domains'),
        'payload' => $payload,
        'pattern' => $texts['pattern'],
        'pendingPattern' => $texts['pendingPattern'],
        'openable' => $pageIsPublished,
        'states' => [
            'verificationFailed' => ['bg-danger', __('Domain check failed')],
            'notCheckedYet' => ['bg-warning', __('Not checked yet')],
            'certificateFailed' => ['bg-danger', __('Certificate failed')],
            'activeSecure' => ['bg-success', __('Active & secure')],
            'almostReady' => ['bg-info', __('Almost ready - certificate is being issued')],
        ],
        'errors' => [
            'generic' => __('Error'),
            'load' => $texts['loadFailed'],
            'save' => $texts['saveFailed'],
            'verify' => __('Failed to verify domain.'),
            'remove' => __('Failed to remove domain.'),
            'empty' => __('Please enter a domain.'),
        ],
    ];
@endphp

<div class="card" data-wv-domain="{{ json_encode($domainPanel) }}">
  <div class="card-body wv-fields">
    <div id="{{ $prefix }}-panel" data-wv-domain-panel tabindex="-1" aria-live="polite" aria-busy="true"></div>

    <template data-wv-domain-none>
      <p class="wv-card-note">{{ $texts['empty'] }}</p>
    </template>

    <template data-wv-domain-one>
      <div class="wv-fields">
        <div>
          <div class="wv-section-switch">
            <h3 class="wv-domain-name"></h3>
            <span class="badge"></span>
          </div>
          <p class="wv-card-note" data-pattern></p>
        </div>
        <div class="wv-form-actions">
          <button type="button" class="btn btn-primary" data-verify>{{ __('Verify') }}</button>
          <a class="btn btn-outline-secondary" href="{{ $wayvioPageUrl ?? '' }}" target="_blank" rel="noopener" data-open>{{ $pageIsPublished ? __('Open domain') : __('Open on Wayvio') }}</a>
          <form data-remove data-wv-confirm="{{ __('Remove this domain?') }}" data-wv-confirm-action="{{ __('Remove domain') }}" data-wv-confirm-danger
                data-wv-confirm-body="{{ __('Your page will no longer be reachable at this address. To use it again you have to add it, set up DNS and wait for a new certificate.') }}">
            <button type="submit" class="btn btn-outline-danger">{{ __('Remove domain') }}</button>
          </form>
        </div>
        <p class="wv-card-note">{{ __('A domain is already configured. Remove it before adding another one.') }}</p>
        @if (!$pageIsPublished)
          <div class="alert alert-warning">
            <i class="bi bi-exclamation-triangle" aria-hidden="true"></i>
            <div>
              {{ $unpublishedText }}
              @if ($publishSettingsUrl)
                <a href="{{ $publishSettingsUrl }}">{{ __('Go to publish settings') }}</a>
              @else
                {{ $publishElsewhere ?? '' }}
              @endif
            </div>
          </div>
        @endif
      </div>
    </template>

    <form data-wv-domain-form hidden>
      <x-field :label="__('Connect a new domain')" for="{{ $prefix }}-input">
        <div class="wv-inline">
          <x-quiet-input id="{{ $prefix }}-input" :placeholder="$placeholder" inputmode="url" aria-describedby="{{ $prefix }}-errors" />
          <button type="submit" class="btn btn-primary">{{ __('Connect domain') }}</button>
        </div>
      </x-field>
    </form>

    <div class="alert alert-danger" id="{{ $prefix }}-errors" role="alert" data-wv-domain-error hidden></div>
  </div>
</div>
