{{-- Shown after a declaration was sent. Expects: $declaration, $downloadUrl. --}}
<x-guest-layout :title="$declaration->title()">
    <x-auth-card>
        <h1>{{ $declaration->title() }}</h1>
        @foreach($declaration->paragraphs() as $paragraph)
            <p>{{ $paragraph }}</p>
        @endforeach

        <dl class="wv-details">
            @foreach($declaration->rows() as $label => $value)
                <dt>{{ $label }}</dt>
                <dd>{!! nl2br(e($value), false) !!}</dd>
            @endforeach
        </dl>

        <p>{{ $declaration->outcome() }}</p>
        <a class="btn btn-primary d-print-none" href="{{ $downloadUrl }}" download>{{ __('contract.download') }}</a>
    </x-auth-card>
</x-guest-layout>
