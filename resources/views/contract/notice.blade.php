{{-- One sentence with the support address instead of a form. Expects: $title, $text, a key with ":email". --}}
<x-guest-layout :title="$title">
    <x-auth-card>
        <h1>{{ $title }}</h1>
        <p>@include('contract.partials.with-email', ['text' => $text])</p>
    </x-auth-card>
</x-guest-layout>
