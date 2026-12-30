{{-- A text with a link to the support address. Expects: $text, a key with ":email". --}}
@php($supportEmail = e(\App\Services\Contract\ContractMail::supportEmail()))
{!! __($text, ['email' => '<a href="mailto:'.$supportEmail.'">'.$supportEmail.'</a>']) !!}
