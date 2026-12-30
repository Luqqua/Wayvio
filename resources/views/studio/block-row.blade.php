{{-- One block in the list. Expects $link, $buttonName and $blockTypes. --}}
@php
  $blockType = trim((string) $link->type);
  if ($blockType === '') {
      $blockType = ['space' => 'spacer', 'heading' => 'heading', 'text' => 'text'][$buttonName] ?? 'predefined';
  }
  $typeLabel = __('messages.block.title.' . $blockType);
  if ($typeLabel === 'messages.block.title.' . $blockType) {
      $typeLabel = ucfirst(str_replace('_', ' ', $blockType));
  }

  $title = trim(strip_tags((string) ($link->studio_title ?? $link->title)));
  $isSpacer = $blockType === 'spacer';
  if ($isSpacer || $blockType === 'separator' || $title === '') {
      $title = $typeLabel;
  }
  $typeHint = $title === $typeLabel ? '' : $typeLabel;
  if (!empty($link->studio_uses_fallback_title)) {
      $typeHint = trim($typeHint . ' · ' . __('messages.blocks.auto_title'), ' ·');
  }

  $isLockedForm = $blockType === 'hub_contact_form'
      && !app(\App\Services\Forms\FormsAccess::class)->formsAllowedForHub(\App\Models\User::findOrFail($link->user_id));

  $websiteIcons = app(\App\Services\Links\WebsiteIconService::class);
  $iconClass = $blockTypes[$blockType]->icon ?? 'bi bi-link';
  $iconImage = null;
  if (in_array($buttonName, ['custom', 'custom_website'], true) && in_array($blockType, ['link', 'predefined'], true)) {
      $customIcon = strtolower(trim((string) $link->custom_icon));
      $customIcon = [
          'fa-newspaper-o' => 'fa-newspaper',
          'fa-file-text-o' => 'fa-file-lines',
          'fa-lightbulb-o' => 'fa-lightbulb',
      ][$customIcon] ?? $customIcon;
      $usesWebsiteIcon = $buttonName === 'custom_website';
      if (preg_match('/^(fa|bi)-[a-z0-9-]+$/', $customIcon, $iconFamily) === 1 && !($usesWebsiteIcon && $customIcon === 'fa-external-link')) {
          $iconClass = $iconFamily[1] . ' ' . $customIcon;
      } elseif ($usesWebsiteIcon) {
          $iconImage = $websiteIcons->url((int) $link->id);
      }
  } elseif ($blockType === 'predefined' && file_exists(base_path("assets/wayvio/icons/{$buttonName}.svg"))) {
      $iconImage = asset("assets/wayvio/icons/{$buttonName}.svg");
  }
  $canReloadIcon = $buttonName === \App\Services\Links\WebsiteIconService::BUTTON_NAME;
@endphp
<li class="wv-block" data-id="{{ $link->id }}">
  <span class="wv-block-handle" title="{{ __('messages.blocks.drag') }}" aria-hidden="true"><i class="bi bi-grip-vertical"></i></span>
  <span class="wv-block-icon{{ $iconImage ? ' has-image' : '' }}" aria-hidden="true">
    @if ($iconImage)
      <img src="{{ $iconImage }}" alt="" width="20" height="20" onerror="this.onerror=null; this.src='{{ asset('assets/wayvio/icons/website.svg') }}';">
    @else
      <i class="{{ $iconClass }}"></i>
    @endif
  </span>
  <div class="wv-block-text">
    <a class="wv-block-title" href="{{ hubRoute('showLink', $link->id) }}" title="{{ $title }}">{{ $title }}</a>
    <span class="wv-block-note{{ $isLockedForm ? ' is-hint' : '' }}">
      @if ($typeHint !== '')<span class="wv-block-type">{{ $typeHint }}</span>@endif
      @if ($isLockedForm)
        <span>{{ __('messages.forms.tier_locked.basic') }}</span>
      @elseif ($buttonName === 'vcard')
        <a href="{{ url('vcard/' . $link->id) }}" target="_blank" rel="noopener">{{ __('messages.Download') }}</a>
      @elseif ($isSpacer)
        <span>{{ __('messages.Spacing height') }}: {{ $link->title }}</span>
      @elseif (!empty($link->link))
        <a href="{{ $link->link }}" target="_blank" rel="noopener" title="{{ $link->link }}">{{ preg_replace('~^(https?://|mailto:|tel:)~i', '', $link->link) }}</a>
      @endif
    </span>
  </div>
  @if ($typeHint !== '')<span class="badge" aria-hidden="true">{{ $typeHint }}</span>@endif
  <div class="wv-block-menu">
    <button type="button" class="btn btn-ghost btn-icon wv-block-more" data-wv-block-more aria-expanded="false" aria-controls="wv-block-actions-{{ $link->id }}" aria-label="{{ __('messages.blocks.actions') }}: {{ $title }}"><i class="bi bi-three-dots-vertical" aria-hidden="true"></i></button>
    <div class="wv-block-actions" id="wv-block-actions-{{ $link->id }}">
      <button type="button" class="btn btn-ghost btn-icon" data-wv-move="up" title="{{ __('messages.blocks.move_up') }}"><i class="bi bi-arrow-up" aria-hidden="true"></i><span>{{ __('messages.blocks.move_up') }}<span class="visually-hidden">: {{ $title }}</span></span></button>
      <button type="button" class="btn btn-ghost btn-icon" data-wv-move="down" title="{{ __('messages.blocks.move_down') }}"><i class="bi bi-arrow-down" aria-hidden="true"></i><span>{{ __('messages.blocks.move_down') }}<span class="visually-hidden">: {{ $title }}</span></span></button>
      <a class="btn btn-ghost btn-icon" href="{{ hubRoute('showLink', $link->id) }}" title="{{ __('messages.Edit') }}"><i class="bi bi-pencil" aria-hidden="true"></i><span>{{ __('messages.Edit') }}<span class="visually-hidden">: {{ $title }}</span></span></a>
      @if ($canReloadIcon)
        <form method="POST" action="{{ hubRoute('clearIcon', $link->id) }}">
          @csrf
          <button type="submit" class="btn btn-ghost btn-icon" title="{{ __('messages.blocks.reload_icon') }}"><i class="bi bi-arrow-repeat" aria-hidden="true"></i><span>{{ __('messages.blocks.reload_icon') }}<span class="visually-hidden">: {{ $title }}</span></span></button>
        </form>
      @endif
      <form method="POST" action="{{ hubRoute('deleteLink', $link->id) }}" data-wv-confirm="{{ __('messages.Delete') }}" data-wv-confirm-body="{{ __('messages.confirm_delete', ['title' => $title]) }}" data-wv-confirm-action="{{ __('messages.Delete') }}" data-wv-confirm-danger>
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-ghost btn-icon is-danger" title="{{ __('messages.Delete') }}"><i class="bi bi-trash" aria-hidden="true"></i><span>{{ __('messages.Delete') }}<span class="visually-hidden">: {{ $title }}</span></span></button>
      </form>
    </div>
  </div>
</li>
