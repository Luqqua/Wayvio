{{-- Answer of the registration page while no new accounts are accepted --}}
<x-guest-layout :title="__('messages.auth.sign_up_title')">
    <x-auth-card>
        <h1>{{ __('messages.auth.sign_up_title') }}</h1>
        <p class="wv-access-lead">{{ __('New accounts cannot be created at the moment.') }}</p>

        <x-slot name="after">
            {{ __('messages.Already have an account?') }} <a href="{{ route('login') }}">{{ __('messages.Click here to sign in') }}.</a>
        </x-slot>
    </x-auth-card>
</x-guest-layout>
