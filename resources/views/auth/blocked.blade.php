<x-guest-layout :title="__('messages.account_blocked')">
    <x-auth-card>
        <h1>{{ __('messages.account_blocked') }}</h1>
        <p class="wv-access-lead">{{ __('messages.account_blocked_text', ['email' => config('billing.notifications.support_email')]) }}</p>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-primary">{{ __('messages.Log out') }}</button>
        </form>
    </x-auth-card>
</x-guest-layout>
