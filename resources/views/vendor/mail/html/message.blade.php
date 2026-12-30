@php
    $mailFooterLocale = strtolower((string) app()->getLocale());
    $mailFooterIsEnglish = str_starts_with($mailFooterLocale, 'en');
    $mailFooterSupportEmail = config('billing.notifications.support_email') ?: env('BILLING_SUPPORT_EMAIL', env('MAIL_FROM_ADDRESS', 'support@wayvio.de'));
    $mailFooterImprintUrl = route('pagesImprint', ['legal_lang' => $mailFooterIsEnglish ? 'en' : 'de']);
    $mailFooterPrivacyUrl = route('pagesPrivacy', ['legal_lang' => $mailFooterIsEnglish ? 'en' : 'de']);
@endphp

<x-mail::layout>
{{-- Header --}}
<x-slot:header>
<x-mail::header :url="config('app.url')">
{{ config('app.name') }}
</x-mail::header>
</x-slot:header>

{{-- Body --}}
{{ $slot }}

{{-- Subcopy --}}
@isset($subcopy)
<x-slot:subcopy>
<x-mail::subcopy>
{{ $subcopy }}
</x-mail::subcopy>
</x-slot:subcopy>
@endisset

{{-- Footer --}}
<x-slot:footer>
<x-mail::footer>
@if ($mailFooterIsEnglish)
This email was sent automatically by Wayvio. Please do not reply directly to this message.

For questions, contact us at [{{ $mailFooterSupportEmail }}](mailto:{{ $mailFooterSupportEmail }}).

Wayvio  
[Legal notice]({{ $mailFooterImprintUrl }}) · [Privacy policy]({{ $mailFooterPrivacyUrl }})
@else
Diese E-Mail wurde automatisch von Wayvio gesendet. Bitte antworte nicht direkt auf diese Nachricht.

Bei Fragen erreichst du uns unter [{{ $mailFooterSupportEmail }}](mailto:{{ $mailFooterSupportEmail }}).

Wayvio  
[Impressum]({{ $mailFooterImprintUrl }}) · [Datenschutz]({{ $mailFooterPrivacyUrl }})
@endif
</x-mail::footer>
</x-slot:footer>
</x-mail::layout>
