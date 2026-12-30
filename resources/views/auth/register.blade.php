@php
    $legalAgreements = (array) config('legal.agreements', []);
    $agbVersion = trim((string) ($legalAgreements['agb']['version'] ?? '')) ?: 'unknown';
    $avvVersion = trim((string) ($legalAgreements['avv']['version'] ?? '')) ?: 'unknown';
    $registerIsEn = str_starts_with((string) app()->getLocale(), 'en');
    $registerLegalLocale = $registerIsEn ? 'en' : 'de';
    // The landing page hands over the name that was typed there
    $wantedPageName = request()->query('littlelink_name');
    $wantedPageName = is_string($wantedPageName) ? mb_substr(trim($wantedPageName), 0, 50) : '';
@endphp

<x-guest-layout :title="__('messages.auth.sign_up_title')">
    <x-auth-card>
        <h1>{{ __('messages.auth.sign_up_title') }}</h1>

        <x-auth-session-status :status="session('status')" />
        <x-auth-validation-errors :errors="$errors" />

        <form method="POST" action="{{ route('register') }}" data-autofill-allow="true">
            @csrf
            <x-auth-field id="name" name="name" :label="__('messages.Display Name')" value="{{ old('name') }}" required autofocus autocomplete="name" />

            <div>
                <label for="littlelink_name" class="form-label">{{ __('messages.Page URL') }}</label>
                <div class="input-group has-validation">
                    <span class="input-group-text" id="littlelink_name-host">{{ str_replace(['http://', 'https://'], '', url('')) }}/</span>
                    <input type="text" @class(['form-control', 'is-invalid' => $errors->has('littlelink_name')]) id="littlelink_name" name="littlelink_name" aria-describedby="littlelink_name-host littlelink_name-error" value="{{ old('littlelink_name', $wantedPageName) }}" required autocomplete="off" autocapitalize="none" spellcheck="false" data-stored="" data-check-url="{{ url('/validate-handle') }}">
                    <div class="invalid-feedback" id="littlelink_name-error" aria-live="polite" data-unchecked="{{ __('messages.page_name.unchecked') }}"></div>
                </div>
            </div>

            <x-auth-field id="email" name="email" type="email" :label="__('messages.Email')" value="{{ old('email') }}" required autocomplete="email" />

            @if (config('partners.show_partner_code_field_at_registration', false))
                <x-auth-field id="partner_code" name="partner_code" :label="__('messages.auth.partner_code')" :hint="__('messages.auth.partner_code_hint')" value="{{ old('partner_code', request('ref')) }}" autocomplete="off" />
            @endif

            <x-auth-field id="password" name="password" type="password" :label="__('messages.Password')" :hint="__('messages.Password must be at least 10 characters with uppercase and a number')" minlength="10" required autocomplete="new-password" />
            <x-auth-field id="password_confirmation" name="password_confirmation" type="password" :label="__('messages.Confirm Password')" minlength="10" required autocomplete="new-password" />

            @include('auth.partials.captcha', ['context' => \App\Services\Security\CaptchaVerifier::CONTEXT_REGISTER])

            <div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" name="accept_agb" id="accept_agb" value="1" required {{ old('accept_agb') ? 'checked' : '' }}>
                    <label class="form-check-label" for="accept_agb">
                        @if($registerIsEn)
                            I agree to the <a href="{{ route('pagesAgb', ['legal_lang' => $registerLegalLocale]) }}" target="_blank" rel="noopener">Terms of Service (version {{ $agbVersion }})</a>.
                        @else
                            Ich stimme den <a href="{{ route('pagesAgb', ['legal_lang' => $registerLegalLocale]) }}" target="_blank" rel="noopener">AGB (Version {{ $agbVersion }})</a> zu.
                        @endif
                    </label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" name="accept_avv" id="accept_avv" value="1" required {{ old('accept_avv') ? 'checked' : '' }}>
                    <label class="form-check-label" for="accept_avv">
                        @if($registerIsEn)
                            I agree to the <a href="{{ route('pagesAvv', ['legal_lang' => $registerLegalLocale]) }}" target="_blank" rel="noopener">Data Processing Agreement (version {{ $avvVersion }})</a>.
                        @else
                            Ich stimme dem <a href="{{ route('pagesAvv', ['legal_lang' => $registerLegalLocale]) }}" target="_blank" rel="noopener">AVV (Version {{ $avvVersion }})</a> zu.
                        @endif
                    </label>
                </div>
            </div>

            <button id="submit-btn" type="submit" class="btn btn-primary">{{ __('messages.Sign Up') }}</button>
        </form>

        <script src="{{ asset('assets/js/page-name.js') }}?v={{ filemtime(base_path('assets/js/page-name.js')) }}"></script>

        <x-slot name="after">
            {{ __('messages.Already have an account?') }} <a href="{{ route('login') }}">{{ __('messages.Click here to sign in') }}.</a>
        </x-slot>
    </x-auth-card>
</x-guest-layout>
