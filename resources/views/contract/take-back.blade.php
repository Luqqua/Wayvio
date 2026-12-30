{{-- Behind the link in the mails about a cancellation. Works without a login and without JavaScript.
     Expects: $title. To take it back: $contract, $consequences, $hasFailed. Otherwise: $text, a key with ":email", $needsPayment, $nextCharge and $replacedEnd, both may be null. --}}
<x-guest-layout :title="$title">
    <x-auth-card>
        <h1>{{ $title }}</h1>
        @isset($contract)
            @if($hasFailed)
                <div class="alert alert-danger" role="alert">
                    <i class="bi bi-exclamation-triangle" aria-hidden="true"></i>
                    <div>@include('contract.partials.with-email', ['text' => 'contract.take_back.failed'])</div>
                </div>
            @endif

            <dl class="wv-details">
                <dt>{{ __('contract.labels.plan') }}</dt>
                <dd>{{ $contract->nextPlanName() !== null && $contract->paidUntil()
                    ? __('contract.order.plan_change', ['plan' => $contract->planName(), 'date' => displayDate($contract->paidUntil()), 'next' => $contract->nextPlanName()])
                    : $contract->planName() }}</dd>
                <dt>{{ __('contract.labels.price') }}</dt>
                <dd>{{ __('contract.order.price_order', ['price' => displayPrice($contract->renewalCents())]) }}</dd>
                <dt>{{ __('contract.labels.planned_end') }}</dt>
                <dd>{{ displayDate($contract->endsAt()) }}</dd>
            </dl>
            @foreach($consequences as $consequence)
                <p>{{ $consequence }}</p>
            @endforeach

            <form method="POST" action="{{ request()->getRequestUri() }}">
                <button type="submit" class="btn btn-primary">{{ __('contract.termination.take_back') }}</button>
            </form>
        @else
            <p>@include('contract.partials.with-email', ['text' => $text])</p>
            @if($needsPayment)
                <a class="btn btn-primary" href="{{ route('subscription.dashboard') }}">{{ __('Settle payment') }}</a>
            @endif
            @if($nextCharge)
                <p>{{ $nextCharge }}</p>
            @endif
            @if($replacedEnd)
                <p>{{ __('contract.take_back.done.replaced_end', ['date' => displayDate($replacedEnd)]) }} <a href="{{ route('contract.cancel') }}">{{ __('contract.termination.title') }}</a></p>
            @endif
        @endisset
    </x-auth-card>
</x-guest-layout>
