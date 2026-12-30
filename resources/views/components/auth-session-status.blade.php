@props(['status', 'tone' => 'info'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'alert alert-'.$tone, 'role' => 'status']) }}>
        <i class="bi {{ $tone === 'success' ? 'bi-check-circle-fill' : 'bi-info-circle' }}" aria-hidden="true"></i>
        <div>{{ $status }}</div>
    </div>
@endif
