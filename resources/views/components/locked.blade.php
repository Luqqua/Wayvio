{{-- Names the plan a function needs and leads to the subscription. --}}
@props(['tier'])

<div {{ $attributes->class('wv-locked') }}>
    <i class="bi bi-lock" aria-hidden="true"></i>
    <p>{{ __('Available from :tier.', ['tier' => $tier]) }}</p>
    <a class="btn btn-primary" href="{{ url('/dashboard/subscription') }}">{{ __('Upgrade in subscription') }}</a>
</div>
