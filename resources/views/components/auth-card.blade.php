@props(['brandUrl' => null])

<main {{ $attributes->merge(['class' => 'wv-access']) }}>
    @include('layouts.brand', ['brandUrl' => $brandUrl])

    <div class="card">
        {{ $slot }}
    </div>

    @isset($after)
        <p class="wv-access-after">{{ $after }}</p>
    @endisset
</main>
