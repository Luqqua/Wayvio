{{-- One social profile in the page icons form. Expects $platform and $platformLabel. --}}
@php
  $platformLink = (string) old($platform, $pageIcons[$platform]->link ?? '');
@endphp
<div class="wv-platform">
  <label for="page-icon-{{ $platform }}"><i class="fab fa-{{ $platform }}" aria-hidden="true"></i>{{ $platformLabel }}</label>
  <x-https-field :name="$platform" :id="'page-icon-' . $platform" :value="$platformLink" />
  @if ($pageIcons->has($platform))
    <button type="submit" form="delete-page-icon-{{ $platform }}" class="btn btn-ghost btn-icon is-danger" aria-label="{{ __('messages.Delete') }}: {{ $platformLabel }}" title="{{ __('messages.Delete') }}"><i class="bi bi-trash" aria-hidden="true"></i></button>
  @endif
</div>
