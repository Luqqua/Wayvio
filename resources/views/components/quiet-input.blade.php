{{-- Text field that browsers and password managers leave alone: it stays locked until someone uses it --}}
@props(['id', 'autocomplete' => 'new-password'])

<input type="text" id="{{ $id }}" {{ $attributes->class('form-control') }} autocomplete="{{ $autocomplete }}" autocapitalize="off" autocorrect="off" spellcheck="false" aria-autocomplete="none" data-lpignore="true" data-1p-ignore="true" readonly onfocus="this.removeAttribute('readonly')" onpointerdown="this.removeAttribute('readonly')" ontouchstart="this.removeAttribute('readonly')" onblur="this.setAttribute('readonly', 'readonly')">
