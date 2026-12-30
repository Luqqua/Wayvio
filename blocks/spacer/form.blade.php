@php($spacerHeight = old('height', $params->height ?? 5))
<div class="wv-range">
    <label class="form-label" for="height">{{ __('messages.Spacing height') }}</label>
    <output for="height">{{ $spacerHeight }}</output>
    <input type="range" class="form-range" id="height" name="height" value="{{ $spacerHeight }}" oninput="this.previousElementSibling.value = this.value">
</div>
