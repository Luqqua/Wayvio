@props(['id', 'label', 'error' => null])

<div class="hub-field">
  <label for="{{ $id }}">{{ $label }}</label>
  {{ $slot }}
  @if($error)
    <p id="{{ $id }}-error" class="hub-alert"><i class="bi bi-exclamation-circle-fill" aria-hidden="true"></i><span>{{ $error }}</span></p>
  @endif
</div>
