<x-guest-layout :title="__('messages.Two-factor authentication')">
    <x-auth-card>
        <h1>{{ __('messages.Two-factor authentication') }}</h1>
        <p class="wv-access-lead">{{ __('messages.Enter the code from your authenticator app or a recovery code') }}</p>

        <x-auth-session-status :status="session('status')" />
        <x-auth-validation-errors :errors="$errors" />

        <form method="POST" action="{{ route('two-factor.challenge.store') }}" data-autofill-allow="true">
            @csrf
            <x-auth-field id="code" name="code" :label="__('messages.Authentication code')" autocapitalize="none" autocomplete="one-time-code" :placeholder="__('messages.auth.code_placeholder')" required autofocus />

            <button type="submit" class="btn btn-primary">{{ __('messages.Verify') }}</button>
        </form>
    </x-auth-card>
</x-guest-layout>
