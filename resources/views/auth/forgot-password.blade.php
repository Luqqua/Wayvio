<x-guest-layout :title="__('messages.Forgot your password?')">
    <x-auth-card>
        <h1>{{ __('messages.Forgot your password?') }}</h1>
        <p class="wv-access-lead">{{ __('messages.No problem') }}</p>

        <x-auth-session-status tone="success" :status="session('status')" />
        <x-auth-validation-errors :errors="$errors" />

        <form method="POST" action="{{ route('password.email') }}" data-autofill-allow="true">
            @csrf
            <x-auth-field id="email" name="email" type="email" :label="__('messages.Email')" value="{{ old('email') }}" required autofocus />

            @include('auth.partials.captcha', ['context' => \App\Services\Security\CaptchaVerifier::CONTEXT_PASSWORD_RESET])

            <button type="submit" class="btn btn-primary">{{ __('messages.Email Password Reset Link') }}</button>
        </form>
    </x-auth-card>
</x-guest-layout>
