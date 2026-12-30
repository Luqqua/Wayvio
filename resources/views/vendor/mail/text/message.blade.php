@php
    $mailFooterLocale = strtolower((string) app()->getLocale());
    $mailFooterIsEnglish = str_starts_with($mailFooterLocale, 'en');
    $mailFooterSupportEmail = config('billing.notifications.support_email') ?: env('BILLING_SUPPORT_EMAIL', env('MAIL_FROM_ADDRESS', 'support@wayvio.de'));
    $mailFooterImprintUrl = route('pagesImprint', ['legal_lang' => $mailFooterIsEnglish ? 'en' : 'de']);
    $mailFooterPrivacyUrl = route('pagesPrivacy', ['legal_lang' => $mailFooterIsEnglish ? 'en' : 'de']);
@endphp

{!! strip_tags($header ?? '') !!}

{{-- The usual mails start with a Markdown heading and end with a Markdown link, here both are plain text --}}
{!! preg_replace('/\A\s*# /', '', strip_tags($slot)) !!}
@isset($subcopy)

{!! preg_replace('/\[(\S+)\]\(\1\)/', '$1', strip_tags($subcopy)) !!}
@endisset

@if ($mailFooterIsEnglish)
This email was sent automatically by Wayvio. Please do not reply directly to this message.

For questions, contact us at {{ $mailFooterSupportEmail }}.

Wayvio
Legal notice: {{ $mailFooterImprintUrl }}
Privacy policy: {{ $mailFooterPrivacyUrl }}
@else
Diese E-Mail wurde automatisch von Wayvio gesendet. Bitte antworte nicht direkt auf diese Nachricht.

Bei Fragen erreichst du uns unter {{ $mailFooterSupportEmail }}.

Wayvio
Impressum: {{ $mailFooterImprintUrl }}
Datenschutz: {{ $mailFooterPrivacyUrl }}
@endif
