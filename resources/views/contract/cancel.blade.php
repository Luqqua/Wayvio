{{-- Cancellation (§ 312k BGB). Only these fields may stand here: no menu, no offers, no explanations (BGH, I ZR 200/25).
     Works without JavaScript, unless a guest has to pass Turnstile. The browser checks nothing: it would also check the date
     while it is hidden, and then the button would do nothing.
     Expects: $title, $user and $contract (null unless it is opened for the own contract), $contractName, $days, the first and the last one to choose. --}}
@php
    $types = [
        'ordinary' => __('contract.termination.types.ordinary'),
        'extraordinary' => __('contract.termination.types.extraordinary') . ', ' . __('contract.termination.checked_by_hand'),
    ];
    $times = [
        'earliest' => $contract?->paidUntil()
            ? __('contract.termination.when.earliest_dated', ['date' => displayDate($contract->paidUntil())])
            : __('contract.termination.when.earliest'),
        'date' => __('contract.termination.when.date'),
    ];
@endphp

<x-guest-layout :title="$title">
    <x-auth-card>
        <h1>{{ $title }}</h1>

        <x-auth-validation-errors :errors="$errors" />
        @if($contract?->isCancelled() && $contract->endsAt())
            <p>{{ __('contract.termination.' . ($contract->canEndEarlier() ? 'can_end_earlier' : 'already_ends'), ['date' => displayDate($contract->endsAt())]) }} <a href="{{ route('contract.withdraw', ['own' => 1]) }}">{{ __('contract.withdrawal.button') }}</a></p>
        @endif

        <form method="POST" action="{{ route('contract.cancel') }}" data-autofill-allow="true" novalidate>
            @csrf
            <input type="hidden" name="token" value="{{ old('token', (string) Str::uuid()) }}">
            <dl class="wv-details">
                <dt>{{ __('contract.labels.contract') }}</dt>
                <dd>{{ $contractName }}</dd>
            </dl>
            @include('contract.partials.customer', ['emailLabel' => __('contract.termination.email')])

            <fieldset>
                <legend class="visually-hidden">{{ __('contract.labels.type') }}</legend>
                @foreach($types as $type => $label)
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="type" id="type-{{ $type }}" value="{{ $type }}" @checked(old('type', 'ordinary') === $type)>
                        <label class="form-check-label" for="type-{{ $type }}">{{ $label }}</label>
                    </div>
                @endforeach
            </fieldset>

            {{-- The reason only shows for an extraordinary termination and the date only if it is chosen, ui.css does it --}}
            <div class="wv-contract-reason">
                <label class="form-label" for="reason">{{ __('contract.termination.reason') }}</label>
                <textarea class="form-control" id="reason" name="reason" rows="3" maxlength="2000">{{ old('reason') }}</textarea>
            </div>

            <fieldset>
                <legend class="visually-hidden">{{ __('contract.labels.end') }}</legend>
                @foreach($times as $time => $label)
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="when" id="when-{{ $time }}" value="{{ $time }}" @checked(old('when', 'earliest') === $time)>
                        <label class="form-check-label" for="when-{{ $time }}">{{ $label }}</label>
                    </div>
                @endforeach
            </fieldset>

            <div class="wv-contract-date">
                <x-auth-field id="end-on" name="end_on" type="date" :label="__('contract.termination.end_on')" value="{{ old('end_on') }}" min="{{ $days[0]->toDateString() }}" max="{{ $days[1]->toDateString() }}" />
            </div>

            @include('contract.partials.captcha')
            <button type="submit" class="btn btn-primary">{{ __('contract.termination.submit') }}</button>
        </form>
    </x-auth-card>
</x-guest-layout>
