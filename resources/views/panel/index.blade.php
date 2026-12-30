@extends('layouts.sidebar')

{{-- One main action per view. While a payment is open or the page is a draft, that is the button for it. --}}
@php($mainButton = $overview['payment_open'] || $pageIsDraft ? 'btn-outline-secondary' : 'btn-primary')

@section('content')
<div class="wv-page">
  <header class="wv-page-head">
    <h1>{{ __('messages.Dashboard') }}</h1>
    @if($isAgency)
      <div class="wv-page-actions">
        <a class="btn {{ $mainButton }}" href="{{ route('agency.hubs.index') }}">{{ __('messages.home.manage_hubs') }}</a>
      </div>
    @else
      <div class="wv-page-actions is-pair">
        @if(!$pageIsDraft)
          <button type="button" class="btn btn-outline-secondary share-button" data-share="{{ $pageUrl }}">{{ __('messages.home.share') }}</button>
        @endif
        <a class="btn {{ $mainButton }}" href="{{ route('showLinks') }}">{{ __('messages.home.edit_blocks') }}</a>
      </div>
    @endif
  </header>

  <div class="wv-home{{ $isLong ? ' is-long' : '' }}" @if($isWaiting) data-wv-numbers="{{ route('dashboard.numbers') }}" @endif>
    @if($overview['payment_open'])
      <section class="alert alert-danger wv-home-wide" aria-label="{{ __('Open payment') }}">
        <i class="bi bi-exclamation-triangle" aria-hidden="true"></i>
        <div>
          <strong>{{ __('We could not collect your latest payment.') }}</strong>
          <p>{{ $overview['is_free'] ? __('Until it is paid, your account is on the Free plan.') : __('Please update your payment method, otherwise your account will soon switch to the Free plan.') }}</p>
          <a class="btn {{ $pageIsDraft ? 'btn-outline-secondary' : 'btn-primary' }}" href="{{ route('subscription.dashboard') }}#open-payment">{{ __('Settle payment') }}</a>
        </div>
      </section>
    @endif

    @include('panel.onboarding-checklist')

    @include('panel.home.overview')

    <div class="wv-home-side">
      @include('panel.home.week')
      @include('panel.home.details')
    </div>
  </div>
</div>

{{-- Shown by dashboard-home.js when the numbers cannot be fetched at all --}}
@if($isWaiting)
  @php($unavailable = ['isWaiting' => false, 'week' => null])
  <template id="wv-home-unavailable">
    @if($hasMessages)
      <ul>@include('panel.home.messages', $unavailable)</ul>
    @endif
    @include('panel.home.week', $unavailable)
    @include('panel.home.details', $unavailable)
  </template>
@endif
<script src="{{ asset('assets/js/dashboard-home.js') }}?v={{ filemtime(base_path('assets/js/dashboard-home.js')) }}"></script>
@endsection
