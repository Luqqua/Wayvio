<x-guest-layout :title="__('messages.Sign In')">
    <x-auth-card>
        <h1>{{ __('messages.Sign In') }}</h1>
        <p class="wv-access-lead">{{ __('messages.Login to stay connected') }}.</p>

        <x-auth-session-status :status="session('status')" />
        <x-auth-validation-errors :errors="$errors" />

        <form method="POST" action="{{ route('login') }}" data-autofill-allow="true">
            @csrf
            <x-auth-field id="email" name="email" type="email" :label="__('messages.Email')" value="{{ old('email') }}" required autofocus autocomplete="username" />
            <x-auth-field id="password" name="password" type="password" :label="__('messages.Password')" required autocomplete="current-password" />

            @include('auth.partials.captcha', ['context' => \App\Services\Security\CaptchaVerifier::CONTEXT_LOGIN])

            <div class="wv-access-row">
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" name="remember" id="remember_me">
                    <label class="form-check-label" for="remember_me">{{ __('messages.Remember Me') }}</label>
                </div>
                <a href="{{ route('password.request') }}">{{ __('messages.Forgot Password?') }}</a>
            </div>

            <button type="submit" class="btn btn-primary">{{ __('messages.Sign In') }}</button>
        </form>

        @if (app(\App\Services\Security\RegistrationGate::class)->isOpen())
            <x-slot name="after">
                {{ __('messages.Don’t have an account?') }} <a href="{{ route('register') }}">{{ __('messages.Click here to sign up') }}.</a>
            </x-slot>
        @endif
    </x-auth-card>
</x-guest-layout>
