@extends('wayvio.layout')

@php
    $hubAppearance = hubAppearance($userinfo->id, $userinfo->theme ?? null);
    $hubPageClass = 'is-legal';
@endphp

@section('content')
    @push('wayvio-head')
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="robots" content="noindex,follow">
        <title>{{ $imprint_title }} - {{ $userinfo->name }}</title>
        @include('wayvio.modules.favicon')
        @include('wayvio.modules.assets')
    @endpush

    @push('wayvio-head-end')
        @include('wayvio.modules.theme')
    @endpush

    @push('wayvio-content')
        @php
            $normalizeCountry = static function ($country) {
                $value = trim((string) $country);
                if ($value === '') {
                    return '';
                }

                $lower = function_exists('mb_strtolower')
                    ? mb_strtolower($value, 'UTF-8')
                    : strtolower($value);

                if (in_array($lower, ['germany', 'deutschland', 'de', 'deu'], true)) {
                    return __('messages.imprint.country_germany');
                }

                return function_exists('mb_convert_case')
                    ? mb_convert_case($lower, MB_CASE_TITLE, 'UTF-8')
                    : ucfirst($lower);
            };

            $displayCountry = $normalizeCountry($imprint_country ?? '');
            $hasLegalGroup = !empty($imprint_vat_id)
                || !empty($imprint_business_id)
                || !empty($imprint_register_name)
                || !empty($imprint_register_court)
                || !empty($imprint_register_number)
                || !empty($imprint_supervisory_authority)
                || !empty($imprint_chamber)
                || !empty($imprint_professional_title)
                || !empty($imprint_professional_state)
                || !empty($imprint_professional_rules)
                || !empty($imprint_liquidation_notice)
                || !empty($imprint_additional_text);

            $domainResolver = app(\App\Services\Domains\DomainUrlResolver::class);
            $profileOwner = $domainResolver->ownerForPageUser($userinfo);
            $profileUrl = $domainResolver->profileUrlForEditor($profileOwner, $userinfo);
        @endphp

        <a class="hub-back" href="{{ $profileUrl }}">{{ __('messages.imprint.back_to_page') }}</a>
        <main class="hub-sheet">
            <h1>{{ $imprint_title }}</h1>
            <p class="hub-sheet-note">{{ __('messages.imprint.intro') }}</p>

            <section>
                <h2>{{ __('messages.imprint.group.provider') }}</h2>
                <address>{{ $imprint_name }}@if(!empty($imprint_legal_form)) ({{ $imprint_legal_form }})@endif
                    @if(!empty($imprint_represented_by))
                    <br>{!! nl2br(e(__('messages.imprint.represented_by') . ': ' . $imprint_represented_by)) !!}
                    @endif
                    <br>{{ $imprint_street }}
                    <br>{{ trim($imprint_postal_code . ' ' . $imprint_city) }}
                    @if($displayCountry !== '')
                    <br>{{ $displayCountry }}
                    @endif
                </address>
            </section>

            <section>
                <h2>{{ __('messages.imprint.group.contact') }}</h2>
                <p><a href="mailto:{{ $imprint_email }}">{{ $imprint_email }}</a></p>
                @if(!empty($imprint_phone))
                <p>{{ $imprint_phone }}</p>
                @endif
                @if(!empty($imprint_fax))
                <p>{{ $imprint_fax }}</p>
                @endif
            </section>

            @if(!empty($imprint_contact_form_enabled))
            <x-forms.embed form-key="imprint_contact" :hub="$userinfo" context="imprint" />
            @endif

            @if($hasLegalGroup)
            <section>
                <h2>{{ __('messages.imprint.group.legal') }}</h2>
                @if(!empty($imprint_vat_id))
                <p>{{ __('messages.imprint.vat_id') }}: {{ $imprint_vat_id }}</p>
                @endif
                @if(!empty($imprint_business_id))
                <p>{{ __('messages.imprint.business_id') }}: {{ $imprint_business_id }}</p>
                @endif
                @if(!empty($imprint_register_name) || !empty($imprint_register_court) || !empty($imprint_register_number))
                <p>
                    @if(!empty($imprint_register_name))
                        {{ __('messages.imprint.register') }}: {{ $imprint_register_name }}<br>
                    @endif
                    @if(!empty($imprint_register_court))
                        {{ __('messages.imprint.register_court') }}: {{ $imprint_register_court }}<br>
                    @endif
                    @if(!empty($imprint_register_number))
                        {{ __('messages.imprint.register_number') }}: {{ $imprint_register_number }}
                    @endif
                </p>
                @endif
                @if(!empty($imprint_supervisory_authority))
                <p>{!! nl2br(e(__('messages.imprint.supervisory_authority') . ': ' . $imprint_supervisory_authority)) !!}</p>
                @endif
                @if(!empty($imprint_chamber) || !empty($imprint_professional_title) || !empty($imprint_professional_state) || !empty($imprint_professional_rules))
                <p>
                    @if(!empty($imprint_chamber))
                        {{ __('messages.imprint.chamber') }}: {{ $imprint_chamber }}<br>
                    @endif
                    @if(!empty($imprint_professional_title))
                        {{ __('messages.imprint.professional_title') }}: {{ $imprint_professional_title }}<br>
                    @endif
                    @if(!empty($imprint_professional_state))
                        {{ __('messages.imprint.professional_state') }}: {{ $imprint_professional_state }}<br>
                    @endif
                    @if(!empty($imprint_professional_rules))
                        {{ __('messages.imprint.professional_rules') }}: {!! nl2br(e($imprint_professional_rules)) !!}
                    @endif
                </p>
                @endif
                @if(!empty($imprint_liquidation_notice))
                <p>{!! nl2br(e(__('messages.imprint.liquidation') . ': ' . $imprint_liquidation_notice)) !!}</p>
                @endif
                @if(!empty($imprint_additional_text))
                <p>{!! nl2br(e($imprint_additional_text)) !!}</p>
                @endif
            </section>
            @endif
        </main>

        @include('wayvio.modules.footer', ['info' => $information->first()])
    @endpush
@endsection
