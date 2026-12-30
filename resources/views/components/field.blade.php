{{-- One labelled control. The slot is the control and uses the same id as "for".
     "limit" stands beside the label (id "<for>-limit"), "hint" below the control (id "<for>-hint"). --}}
@props(['label', 'for', 'hint' => null, 'error' => null, 'limit' => null])

<div {{ $attributes }}>
    @if ($limit)
        <div class="wv-label-row">
            <label class="form-label" for="{{ $for }}">{{ $label }}</label>
            <span class="form-text" id="{{ $for }}-limit">{{ $limit }}</span>
        </div>
    @else
        <label class="form-label" for="{{ $for }}">{{ $label }}</label>
    @endif
    {{ $slot }}
    @if ($hint)
        <div class="form-text" id="{{ $for }}-hint">{{ $hint }}</div>
    @endif
    @if ($error)
        <div class="invalid-feedback d-block">{{ $error }}</div>
    @endif
</div>
