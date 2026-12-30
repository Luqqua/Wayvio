{{-- Only guests pass Turnstile. It needs JavaScript, so without it the page names the other way. Expects: $user. --}}
@if(! $user && app(\App\Services\Security\CaptchaVerifier::class)->isConfigured(\App\Services\Security\CaptchaVerifier::CONTEXT_CONTRACT))
    @include('auth.partials.captcha', ['context' => \App\Services\Security\CaptchaVerifier::CONTEXT_CONTRACT])
    <noscript><p>@include('contract.partials.with-email', ['text' => 'contract.guest.no_script'])</p></noscript>
    @error('captcha')
        <p>@include('contract.partials.with-email', ['text' => 'contract.guest.help'])</p>
    @enderror
@endif
