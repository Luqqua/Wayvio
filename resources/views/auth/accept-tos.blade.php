@php
    $requiredTypes = is_array($requiredAgreementTypes ?? null) ? $requiredAgreementTypes : [];
    $snapshots = is_array($agreementSnapshots ?? null) ? $agreementSnapshots : [];
    $tosIsEn = str_starts_with((string) app()->getLocale(), 'en');
    $tosLegalLocale = $tosIsEn ? 'en' : 'de';
    // A new version for someone who has agreed to an earlier one
    $isNewVersion = ($agreedBefore ?? false) && in_array('agb', $requiredTypes, true);
    $tosChanges = $isNewVersion ? (string) config("legal.agreements.agb.changes.{$tosLegalLocale}") : '';
    $tosSupportEmail = config('legal.provider.email') ?: 'support@wayvio.de';
@endphp

<x-guest-layout :title="__('messages.auth.agreements_title')">
    <x-auth-card>
        <h1>{{ __('messages.auth.agreements_title') }}</h1>
        <p class="wv-access-lead">{{ $tosIsEn ? 'Please accept the required agreements before you continue.' : 'Bitte akzeptiere die erforderlichen Vereinbarungen, bevor du fortfährst.' }}</p>
        @if ($tosChanges !== '')
            <p>{{ $tosIsEn ? 'New in the Terms of Service: ' : 'Neu in den AGB: ' }}{{ $tosChanges }}</p>
        @endif

        <x-auth-validation-errors :errors="$errors" />

        <form method="POST" action="{{ route('tos.accept.store') }}">
            @csrf
            <div>
                @foreach (array_intersect(['agb', 'avv'], $requiredTypes) as $type)
                    @php
                        $snapshot = is_array($snapshots[$type] ?? null) ? $snapshots[$type] : [];
                        $label = $tosIsEn
                            ? ($type === 'agb' ? 'the Terms of Service' : 'the Data Processing Agreement')
                            : (string) ($snapshot['label'] ?? strtoupper($type));
                        $url = (string) ($snapshot['url'] ?? url('/pages/' . $type));
                        if (!str_contains($url, 'legal_lang=')) {
                            $url .= (str_contains($url, '?') ? '&' : '?') . 'legal_lang=' . $tosLegalLocale;
                        }
                        $version = (string) ($snapshot['version'] ?? 'unknown');
                    @endphp

                    <div class="form-check">
                        <input
                            type="checkbox"
                            class="form-check-input"
                            name="accept_{{ $type }}"
                            id="accept_{{ $type }}"
                            value="1"
                            required
                        >
                        <label class="form-check-label" for="accept_{{ $type }}">
                            {{ $tosIsEn ? 'I accept' : 'Ich akzeptiere' }} {{ $label }}
                            <a href="{{ $url }}" target="_blank" rel="noopener">({{ $tosIsEn ? 'version' : 'Version' }} {{ $version }})</a>.
                        </label>
                    </div>
                @endforeach
            </div>

            <button id="submit-btn" type="submit" class="btn btn-primary">{{ $tosIsEn ? 'Continue' : 'Weiter' }}</button>
        </form>

        @if (auth()->check() && \App\Services\Contract\CustomerContract::of(auth()->user())->exists())
            <p>
                @if ($tosIsEn)
                    You can <a href="{{ route('contract.cancel', ['own' => 1]) }}">cancel</a> or <a href="{{ route('contract.withdraw', ['own' => 1]) }}">withdraw from</a> a contract without agreeing.
                @else
                    Einen Vertrag kannst du auch ohne Zustimmung <a href="{{ route('contract.cancel', ['own' => 1]) }}">kündigen</a> oder <a href="{{ route('contract.withdraw', ['own' => 1]) }}">widerrufen</a>.
                @endif
            </p>
        @endif

        @if ($isNewVersion)
            <p class="wv-access-lead">
                {{ $tosIsEn
                    ? 'If you do not agree, the previous version continues to apply to you and your pages stay online. The dashboard opens once you have agreed. You can cancel or have your account deleted by e-mail to'
                    : 'Stimmst du nicht zu, gilt für dich weiter die bisherige Version und deine Seiten bleiben online. Das Dashboard öffnet sich erst mit deiner Zustimmung. Kündigen oder dein Konto löschen lassen kannst du per E-Mail an' }}
                <a href="mailto:{{ $tosSupportEmail }}">{{ $tosSupportEmail }}</a>.
            </p>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline-secondary">{{ $tosIsEn ? 'Log out' : 'Abmelden' }}</button>
            </form>
        @endif
    </x-auth-card>
</x-guest-layout>
