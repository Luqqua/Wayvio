{{-- Withdrawal from a contract (§ 356a BGB). Works without JavaScript, unless a guest has to pass Turnstile.
     Expects: $title, $user (null unless it is opened for the own contract), $contractName. --}}

<x-guest-layout :title="$title">
    <x-auth-card>
        <h1>{{ $title }}</h1>
        <p>{{ __('contract.withdrawal.statement') }}</p>

        <x-auth-validation-errors :errors="$errors" />

        <form method="POST" action="{{ route('contract.withdraw') }}" data-autofill-allow="true">
            @csrf
            <input type="hidden" name="token" value="{{ old('token', (string) Str::uuid()) }}">
            <dl class="wv-details">
                <dt>{{ __('contract.labels.contract') }}</dt>
                <dd>{{ $contractName }}</dd>
            </dl>
            @include('contract.partials.customer', ['emailLabel' => __('contract.withdrawal.email')])
            <a href="{{ route('pagesWithdrawal', ['legal_lang' => app()->getLocale() === 'de' ? 'de' : 'en']) }}" target="_blank" rel="noopener">{{ __('contract.confirmation.withdrawal') }}</a>

            @include('contract.partials.captcha')
            <button type="submit" class="btn btn-primary">{{ __('contract.withdrawal.submit') }}</button>
        </form>
    </x-auth-card>
</x-guest-layout>
