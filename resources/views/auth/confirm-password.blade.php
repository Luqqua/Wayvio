<x-guest-layout :title="__('messages.Confirm Password')">
    <x-auth-card>
        <h1 class="visually-hidden">{{ __('messages.Confirm') }}</h1>
        <p class="wv-access-lead">{{ __('messages.auth_password') }}</p>

        <x-auth-validation-errors :errors="$errors" />

        <form method="POST" action="{{ route('password.confirm') }}">
            @csrf
            <x-auth-field id="password" name="password" type="password" :label="__('Password')" required autocomplete="current-password" />

            <button type="submit" class="btn btn-primary">{{ __('messages.Confirm') }}</button>
        </form>
    </x-auth-card>
</x-guest-layout>
