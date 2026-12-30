{{-- One setting per row with a switch. Rows belong inside .wv-settings.
     Sends "value" when it is on and "off" when it is off, nothing when "off" is false. --}}
@props(['id', 'name', 'title', 'note' => null, 'checked' => false, 'disabled' => false, 'value' => '1', 'off' => '0'])

<div class="wv-setting">
    <div class="wv-setting-text">
        <label for="{{ $id }}">{{ $title }}</label>
        @if ($note)
            <span id="{{ $id }}-note">{{ $note }}</span>
        @endif
    </div>
    <div class="form-check form-switch">
        @if ($off !== false)
            <input type="hidden" name="{{ $name }}" value="{{ $off }}">
        @endif
        <input class="form-check-input" type="checkbox" role="switch" id="{{ $id }}" name="{{ $name }}" value="{{ $value }}"{{ $checked ? ' checked' : '' }}{{ $disabled ? ' disabled' : '' }}@if ($note) aria-describedby="{{ $id }}-note"@endif>
    </div>
</div>
