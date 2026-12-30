<x-guest-layout :title="__('messages.Verification Status')">
    <x-auth-card :brand-url="url('')">
        <h1 class="visually-hidden">{{ __('messages.Verification Status') }}</h1>
        <p class="wv-access-lead">{{ __('messages.auth_thanks') }}</p>

        <x-auth-validation-errors :errors="$errors" />
        <x-auth-session-status tone="success" :status="session('status') == 'verification-link-sent' ? __('messages.auth_verification') : null" />

        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn btn-primary">{{ __('messages.Resend Verification Email') }}</button>
        </form>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline-secondary">{{ __('messages.Log out') }}</button>
        </form>
    </x-auth-card>
</x-guest-layout>
