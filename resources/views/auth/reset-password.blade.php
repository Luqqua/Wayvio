<x-guest-layout :title="__('messages.Reset Password')">
    <x-auth-card>
        <h1>{{ __('messages.Reset Password') }}</h1>
        <p class="wv-access-lead">{{ __('messages.Enter a new password') }}</p>

        <x-auth-validation-errors :errors="$errors" />

        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            <input type="hidden" name="token" value="{{ old('token', $request->route('token')) }}">
            <input type="hidden" name="reset_context" value="{{ old('reset_context', $resetContext) }}">

            <x-auth-field id="reset_email" type="email" :label="__('messages.Email')" value="{{ $resetEmail }}" readonly disabled />
            <x-auth-field id="password" name="password" type="password" :label="__('messages.Password')" :hint="__('messages.Password must be at least 10 characters with uppercase and a number')" minlength="10" required />
            <x-auth-field id="password_confirmation" name="password_confirmation" type="password" :label="__('messages.Confirm Password')" required />

            <div class="wv-access-row">
                <div class="form-check">
                    <input id="remember_me" class="form-check-input" type="checkbox" name="remember">
                    <label for="remember_me" class="form-check-label">{{ __('messages.Remember Me') }}</label>
                </div>
                <a href="{{ route('password.request') }}">{{ __('messages.Forgot Password?') }}</a>
            </div>

            <button type="submit" class="btn btn-primary">{{ __('messages.Reset Password') }}</button>
        </form>
    </x-auth-card>
</x-guest-layout>
