@extends('layouts.sidebar')

@php
  $plans = collect($plan_cards ?? []);
  $agencyMinHubCount = max(2, (int) ($agency_hub_min ?? 2));
  $agencyMaxHubCount = max($agencyMinHubCount, (int) ($agency_hub_max ?? 10));
  $agencyCurrentHubCount = max($agencyMinHubCount, (int) ($agency_hub_count ?? $agencyMinHubCount));
  $agencyDefaultHubCount = max($agencyMinHubCount, min($agencyMaxHubCount, $agencyCurrentHubCount));
  $freePlanSlug = config('tiers.default_free_slug', 'free');
  $featuredPlanSlug = config('tiers.admin_tier_slug', 'business');
  $currentPlanSlug = $current_tier['slug'] ?? $freePlanSlug;
  $startsNewSubscription = (bool) ($starts_new_subscription ?? ($currentPlanSlug === $freePlanSlug));
  $manageInPortal = (bool) ($manage_in_portal ?? false);
  $manualBillingSubscription = (bool) ($manual_billing_subscription ?? false);
  $billingSupportEmail = trim((string) ($billing_support_email ?? 'support@wayvio.de'));
  if ($billingSupportEmail === '') {
    $billingSupportEmail = 'support@wayvio.de';
  }
  $hasActivePaidSubscription = (bool) ($has_paid_entitlement ?? !$startsNewSubscription);
  $hasPendingChange = (bool) ($has_pending_change ?? false);
  $currentPlanCard = $plans->first(function ($plan) use ($currentPlanSlug) {
    return (string) ($plan->slug ?? '') === (string) $currentPlanSlug;
  });
  $currentBlocksPerSite = (int) ($current_tier['max_links_per_page'] ?? ($currentPlanCard->max_links_per_page ?? 10));
  $legalLocale = app()->getLocale() === 'de' ? 'de' : 'en';
  $renewalDate = $expires_at ? displayDate(\Illuminate\Support\Carbon::parse($expires_at)) : '';
  $canTakeBack = $take_back_consequences !== [] && $currentPlanCard;
@endphp

@section('content')
<div class="wv-page">
  <header class="wv-page-head">
    <div>
      <h1>{{ __('Subscription') }}</h1>
      <p class="wv-page-note">{{ $manualBillingSubscription ? __('Your individual subscription is managed manually by Wayvio.') : __('Manage your monthly Stripe subscription and agency capacity from one place.') }}</p>
    </div>
    @if($manageInPortal)
      <div class="wv-page-actions">
        <button type="button" class="btn btn-outline-secondary billing-portal-btn">{{ __('Payment & invoices') }}</button>
      </div>
    @endif
  </header>

  {{-- Filled by the script below. Sticky, because the buttons that lead here can be far down the page --}}
  <div class="wv-billing-messages">
    <div class="alert alert-success d-none" id="sub-success" role="status"></div>
    <div class="alert alert-danger d-none" id="sub-errors" role="alert"></div>
    <div class="alert d-none" id="checkout-status-box" role="status" aria-live="polite">
      <strong id="checkout-status-title"></strong>
      <p id="checkout-status-message"></p>
      <div class="progress">
        <div class="progress-bar progress-bar-striped progress-bar-animated" id="checkout-status-progress" style="width: 8%;"></div>
      </div>
      <p id="checkout-status-help"></p>
    </div>
  </div>

  <div class="wv-panels">
    @if($payment_open ?? false)
      <section class="alert alert-danger" id="open-payment" aria-label="{{ __('Open payment') }}">
        <i class="bi bi-exclamation-triangle" aria-hidden="true"></i>
        <div>
          <p>{{ __('We could not collect your latest payment.') }}
            {{ $startsNewSubscription ? __('Until it is paid, your account is on the Free plan.') : __('Please update your payment method, otherwise your account will soon switch to the Free plan.') }}</p>
          <button type="button" class="btn btn-primary billing-portal-btn">{{ __('Settle payment') }}</button>
        </div>
      </section>
    @endif

    @if($canTakeBack)
      <section class="alert alert-warning" id="planned-end" aria-label="{{ __('contract.labels.planned_end') }}">
        <i class="bi bi-exclamation-triangle" aria-hidden="true"></i>
        <div>
          <p>{{ $cancellation_notice }}</p>
          <button
            type="button"
            class="btn btn-primary plan-action-btn"
            data-action="change"
            data-tier="{{ $currentPlanCard->id }}"
            data-slug="{{ $currentPlanSlug }}"
            data-plan-name="{{ $currentPlanCard->name }}"
            data-current-plan="1"
            data-has-pending-change="1"
            data-take-back="1"
            data-current-hub-count="{{ $currentPlanSlug === 'agency' ? $agencyCurrentHubCount : 0 }}"
          >{{ __('contract.termination.take_back') }}</button>
        </div>
      </section>
    @endif

    <section class="card" aria-label="{{ __('Current plan') }}">
      <dl class="wv-figures">
        <div>
          <dt>{{ __('Current plan') }}</dt>
          <dd>{{ $current_tier['name'] ?? 'Free' }}</dd>
        </div>
        <div>
          <dt>{{ __('Blocks/site') }}</dt>
          <dd>{{ $currentBlocksPerSite }}</dd>
        </div>
        @if($manualBillingSubscription)
          <div>
            <dt>{{ __('Term') }}</dt>
            <dd>{{ __('Individual') }}</dd>
          </div>
        @elseif($hasActivePaidSubscription && $expires_at)
          <div>
            <dt>{{ __('Current period ends') }}</dt>
            <dd>{{ $renewalDate }}</dd>
          </div>
        @endif
        @if($expired)
          <div>
            <dt>{{ __('Status') }}</dt>
            <dd class="is-bad">{{ __('Expired') }}</dd>
          </div>
        @elseif($in_grace_period)
          <div>
            <dt>{{ __('Status') }}</dt>
            <dd class="is-warn">{{ __('In grace period') }}</dd>
          </div>
        @endif
      </dl>
      <div class="card-body wv-billing-model">
        <h2>{{ $manualBillingSubscription ? __('Individual subscription') : __('Monthly Stripe subscription') }}</h2>
        <p class="wv-card-note">{{ $manualBillingSubscription ? __('Manually managed') : __('New subscriptions start in Stripe Checkout. Only monthly billing is enabled right now; longer billing cycles stay disabled until a later release.') }}</p>
        @if($manualBillingSubscription)
          <p class="wv-card-note">{{ __('Changes') }}: {{ __('Please contact support') }}, <a href="mailto:{{ $billingSupportEmail }}">{{ $billingSupportEmail }}</a></p>
        @elseif($hasActivePaidSubscription)
          <p class="wv-card-note">{{ __('Upgrades apply immediately and show an estimated prorated Stripe charge. Downgrades and cancellations take effect at the end of the current billing period.') }}</p>
        @endif
        @foreach(array_filter([$canTakeBack ? '' : $cancellation_notice, $downgrade_notice]) as $notice)
          <div class="alert alert-warning">
            <i class="bi bi-exclamation-triangle" aria-hidden="true"></i>
            <div>{{ $notice }}</div>
          </div>
        @endforeach
      </div>
    </section>

    @if($manualBillingSubscription)
      <section class="card wv-settings">
        <div class="wv-setting">
          <div class="wv-setting-text">
            <strong>{{ __('Cancel subscription') }}</strong>
            <span>{{ __('Please contact support') }}: <a href="mailto:{{ $billingSupportEmail }}">{{ $billingSupportEmail }}</a></span>
          </div>
        </div>
      </section>
    @elseif($can_cancel)
      <section class="card wv-settings">
        <div class="wv-setting">
          <div class="wv-setting-text">
            <strong>{{ __('Cancel subscription') }}</strong>
            <span>{{ __('To the end of the current billing period or to a later date. Your access remains active until then.') }}</span>
          </div>
          <a class="btn btn-outline-danger" href="{{ route('contract.cancel', ['own' => 1]) }}">{{ __('Cancel now') }}</a>
        </div>
      </section>
    @endif

    <div class="card wv-plans" id="plan-carousel">
      @foreach($plans as $plan)
        @php
          $isAgency = ($plan->slug ?? '') === 'agency';
          $isCurrent = (bool) ($plan->is_current ?? false);
          $isUpgrade = (bool) ($plan->is_upgrade ?? false);
          $isPaidUpgrade = !$manualBillingSubscription && (bool) ($plan->is_paid_upgrade ?? ($hasActivePaidSubscription && $isUpgrade && !$startsNewSubscription));
          $isDowngrade = (bool) ($plan->is_downgrade ?? false);
          $isPendingTarget = (bool) ($plan->is_pending_target ?? false);
          $agencyIncludedHubs = $isAgency ? max(2, (int) ($plan->included_hubs ?? $agencyMinHubCount)) : null;
          $agencyExtraHubPrice = $isAgency ? max(0, (int) ($plan->extra_hub_price_1m ?? 899)) : null;
          $upgradePreviewAvailable = $isPaidUpgrade && (bool) ($plan->upgrade_preview_available ?? false);
          $upgradePreviewAmountDueNow = isset($plan->upgrade_preview_amount_due_now) && is_numeric($plan->upgrade_preview_amount_due_now)
            ? (int) $plan->upgrade_preview_amount_due_now
            : null;
          $upgradePreviewLabel = $upgradePreviewAmountDueNow !== null
            ? displayPrice($upgradePreviewAmountDueNow, (string) ($plan->upgrade_preview_currency ?? 'eur'))
            : null;
          $canCheckout = !$manualBillingSubscription
            && $startsNewSubscription
            && !$isCurrent
            && !empty($plan->id)
            && ($plan->slug ?? '') !== $freePlanSlug;
          $canChange = !$manualBillingSubscription
            && $hasActivePaidSubscription
            && !empty($plan->id)
            && (!$isCurrent || $isAgency || $hasPendingChange);
          $isCurrentAgency = $isCurrent && $isAgency && $hasActivePaidSubscription && !$hasPendingChange;
          $isScheduledTargetLocked = ($hasPendingChange && $isPendingTarget)
            || (($plan->slug ?? '') === $freePlanSlug && $cancel_at_period_end && !$can_cancel);
          $actionMode = $canCheckout ? 'checkout' : ($canChange ? 'change' : 'disabled');
          $canChoose = $actionMode !== 'disabled';
          $canKeep = $isCurrent && $hasPendingChange && $canChange;
          $keepLabel = $cancel_at_period_end ? __('contract.termination.take_back') : __('Keep :plan', ['plan' => $plan->name]);
          $isFeaturedCard = !$isCurrent && !$hasActivePaidSubscription && ($plan->slug ?? '') === $featuredPlanSlug;
          $buttonClass = !$canChoose
            ? 'btn-outline-secondary'
            : (($isCurrent || $isFeaturedCard) ? 'btn-primary' : 'btn-outline-secondary');
          $planSlug = (string) ($plan->slug ?? '');
          $blockCount = max(1, (int) ($plan->max_links_per_page ?? 10));
          $agencyExtraHubPriceLabel = displayPrice($isAgency ? $agencyExtraHubPrice : 899);
          $planFocus = '';
          $planSummary = '';
          $featureRows = [];
          $planCheckoutCta = null;

          if ($planSlug === 'free') {
            $planFocus = __('Entry point for hobby projects.');
            $planSummary = __('Ideal to get to know Wayvio.');
            $featureRows = [
              __('1 hub included'),
              __('Up to :count blocks per hub', ['count' => $blockCount]),
              __('Intuitive editor'),
              __('Header and hero blocks'),
              __('Basic analytics'),
            ];
            $planCheckoutCta = __('Start free');
          } elseif ($planSlug === 'basic') {
            $planFocus = __('Personalization and professional look.');
            $planSummary = __('For creators who take their branding seriously.');
            $featureRows = [
              __('1 hub included'),
              __('Up to :count blocks per hub', ['count' => $blockCount]),
              __('Remove Wayvio branding'),
              __('Contact forms (90-day submission history)'),
              __('Advanced analytics (90-day history)'),
            ];
            $planCheckoutCta = __('Upgrade now');
          } elseif ($planSlug === 'pro') {
            $planFocus = __('Full control and SEO.');
            $planSummary = __('Perfect for professionals and growing brands.');
            $featureRows = [
              __('Everything in Basic, plus:'),
              __('Custom domain'),
              __('Full SEO control (meta tags)'),
              __('UTM parameter analysis'),
              __('Analytics history (1 year)'),
              __('Form submissions (365-day history)'),
            ];
            $planCheckoutCta = __('Choose Pro');
          } elseif ($planSlug === 'agency') {
            $planFocus = __('Scaling and client management.');
            $planSummary = __('The complete solution for teams and agencies.');
            $featureRows = [
              __('Everything in Pro, plus:'),
              __(':count hubs included, up to :max total', ['count' => $agencyIncludedHubs, 'max' => $agencyMaxHubCount]),
              __('Full white label (custom domain and logo)'),
              __('Additional hubs for :price each', ['price' => $agencyExtraHubPriceLabel]),
              __('Analytics history (1 year)'),
              __('Up to :count blocks per hub', ['count' => $blockCount]),
            ];
            $planCheckoutCta = __('Create agency account');
          }
        @endphp
        <article class="plan-card{{ $isCurrent ? ' is-current' : '' }}" aria-labelledby="plan-{{ $planSlug }}"{!! $isCurrent ? ' aria-current="true"' : '' !!}>
          <header>
            <h2 id="plan-{{ $planSlug }}">{{ $plan->name }}</h2>
            <p class="wv-plan-price">
              <span
                class="plan-price-value {{ $isAgency ? 'agency-total-price' : '' }}"
                @if($isAgency)
                  data-base-price="{{ (int) ($plan->price_1m ?? 0) }}"
                  data-extra-price="{{ $agencyExtraHubPrice }}"
                  data-included-hubs="{{ $agencyIncludedHubs }}"
                @endif
              >{{ displayPrice((int) ($plan->price_1m ?? 0)) }}</span>
              {{ __('/mo') }}
            </p>
            @if($planFocus !== '')
              <p>{{ $planFocus }} {{ $planSummary }}</p>
            @endif
          </header>
          <ul aria-label="{{ __('Features:') }}">
            @foreach($featureRows as $featureRow)
              <li>{{ $featureRow }}</li>
            @endforeach
          </ul>
          <div class="wv-plan-extra">
            @if($isAgency)
              <label class="form-label" for="agency-hub-count">{{ __('Agency slots incl. owner (:min-:max)', ['min' => $agencyMinHubCount, 'max' => $agencyMaxHubCount]) }}</label>
              <input
                type="number"
                id="agency-hub-count"
                min="{{ $agencyMinHubCount }}"
                max="{{ $agencyMaxHubCount }}"
                step="1"
                class="form-control agency-hub-count"
                value="{{ $agencyDefaultHubCount }}"
                aria-describedby="agency-hub-count-hint"
                @disabled($manualBillingSubscription)
              >
              <div class="form-text" id="agency-hub-count-hint">
                {{ __('Owner page counts as one slot; remaining slots can be used for managed hubs.') }}
                {{ __('Need more than :total total hubs (:extra extra)? Contact support.', ['total' => $agencyMaxHubCount, 'extra' => $agencyMaxHubCount - $agencyIncludedHubs]) }}
              </div>
            @endif
          </div>
          <footer>
            @if(!$manualBillingSubscription)
              @if($isPaidUpgrade)
                <p class="form-text">
                  @if($upgradePreviewAvailable && $upgradePreviewLabel)
                    {{ __('Estimated prorated charge now:') }} {{ $upgradePreviewLabel }}
                  @else
                    {{ __('contract.order.amount_unknown') }}
                  @endif
                </p>
              @endif
              @if($actionMode === 'change' && $planSlug === $freePlanSlug && !$isScheduledTargetLocked)
                <a class="btn {{ $buttonClass }}" href="{{ route('contract.cancel', ['own' => 1]) }}">{{ __('Cancel at period end') }}</a>
              @else
                <button
                  type="button"
                  class="btn {{ $buttonClass }} plan-action-btn"
                  data-action="{{ $actionMode }}"
                  data-tier="{{ $plan->id }}"
                  data-slug="{{ $plan->slug }}"
                  data-plan-name="{{ $plan->name }}"
                  data-monthly-price-cents="{{ (int) ($plan->price_1m ?? 0) }}"
                  @if($planSlug !== $freePlanSlug) data-service="{{ \App\Services\Contract\PlanOffer::service($planSlug) }}" @endif
                  data-is-paid-upgrade="{{ $isPaidUpgrade ? 1 : 0 }}"
                  data-is-downgrade="{{ $isDowngrade ? 1 : 0 }}"
                  data-current-plan="{{ $isCurrent ? 1 : 0 }}"
                  data-take-back="{{ $isCurrent && $canTakeBack ? 1 : 0 }}"
                  data-has-pending-change="{{ $hasPendingChange ? 1 : 0 }}"
                  data-current-hub-count="{{ ($isCurrent && $isAgency) ? $agencyCurrentHubCount : 0 }}"
                  data-current-label="{{ $canKeep ? $keepLabel : __('Current plan') }}"
                  data-update-label="{{ $isAgency && $hasActivePaidSubscription ? __('Update agency hubs') : __('Current plan') }}"
                  @disabled(!$canChoose || $isCurrentAgency || $isScheduledTargetLocked)
                >
                  @if($startsNewSubscription && $planCheckoutCta && !$isCurrent)
                    {{ $planCheckoutCta }}
                  @elseif($canKeep)
                    {{ $keepLabel }}
                  @elseif($isCurrent)
                    {{ __('Current plan') }}
                  @elseif($isScheduledTargetLocked)
                    {{ __('Already scheduled') }}
                  @elseif($actionMode === 'change' && $isDowngrade)
                    {{ __('Switch to :plan on renewal', ['plan' => $plan->name]) }}
                  @elseif($actionMode === 'change' && $isPaidUpgrade)
                    {{ __('Upgrade to :plan now', ['plan' => $plan->name]) }}
                  @elseif($actionMode === 'change')
                    {{ __('Switch to :plan now', ['plan' => $plan->name]) }}
                  @elseif($actionMode === 'checkout' && $planCheckoutCta)
                    {{ $planCheckoutCta }}
                  @else
                    {{ __('Start :plan monthly', ['plan' => $plan->name]) }}
                  @endif
                </button>
              @endif
            @endif
          </footer>
        </article>
      @endforeach
    </div>

    <section class="card wv-settings">
      <div class="wv-setting">
        <div class="wv-setting-text">
          <strong>{{ __('contract.labels.customer_number') }}</strong>
          <span>{{ __('contract.customer_number_note') }}</span>
        </div>
        <strong>{{ $customer_number }}</strong>
      </div>
    </section>

    @if($can_withdraw)
      <section class="card wv-settings">
        <div class="wv-setting">
          <div class="wv-setting-text">
            <strong>{{ __('contract.withdrawal.title') }}</strong>
            <span>{{ __('contract.withdrawal.note') }}</span>
          </div>
          <a class="btn btn-outline-secondary" href="{{ route('contract.withdraw', ['own' => 1]) }}">{{ __('contract.withdrawal.button') }}</a>
        </div>
      </section>
    @endif
  </div>

  <div class="modal fade" id="billing-action-confirm-modal" tabindex="-1" aria-labelledby="billing-action-confirm-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="billing-action-confirm-title">{{ __('Confirm action') }}</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('Close') }}"></button>
        </div>
        <div class="modal-body">
          <p class="mb-0" id="billing-action-confirm-message">
            {{ __('Please confirm this action.') }}
          </p>
          {{-- An order: the summary has to stand right above the button (§ 312j BGB) --}}
          <div class="d-none" id="billing-checkout-consents">
            @if($lifts_cancellation)
              <p>{{ $lifts_cancellation }}</p>
            @endif
            <p id="billing-payment-methods">{{ __('contract.order.payment_methods', ['methods' => \App\Services\Contract\PlanOffer::paymentMethods()]) }}</p>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" id="billing-terms-check">
              <label class="form-check-label small" for="billing-terms-check">
                {!! __('I agree to the :terms.', ['terms' => '<a href="'.e(route('pagesAgb', ['legal_lang' => $legalLocale])).'" target="_blank" rel="noopener">'.e(__('Terms of Service (version :version)', ['version' => $terms_version])).'</a>']) !!}
              </label>
            </div>
            <div class="form-check mt-3">
              <input class="form-check-input" type="checkbox" id="billing-withdrawal-waiver-check">
              <label class="form-check-label small" for="billing-withdrawal-waiver-check">
                {!! __('contract.order.consent', ['notice' => '<a href="'.e(route('pagesWithdrawal', ['legal_lang' => $legalLocale])).'" target="_blank" rel="noopener">'.e(__('contract.order.notice')).'</a>']) !!}
              </label>
            </div>
            <section class="wv-order" aria-labelledby="billing-order-title">
              <h6 id="billing-order-title">{{ __('contract.order.summary') }}</h6>
              <dl>
                @foreach(['plan', 'service', 'price', 'term', 'cancellation'] as $orderField)
                  <dt>{{ __('contract.labels.'.$orderField) }}</dt>
                  <dd data-order="{{ $orderField }}">{{ $orderField === 'cancellation' ? __('contract.order.cancellation') : '' }}</dd>
                @endforeach
              </dl>
            </section>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" id="billing-action-confirm-cancel" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
          <button type="button" class="btn btn-primary" id="billing-action-confirm-accept">{{ __('Confirm now') }}</button>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
(() => {
  const successBox = document.getElementById('sub-success');
  const errorBox = document.getElementById('sub-errors');
  const checkoutStatusBox = document.getElementById('checkout-status-box');
  const checkoutStatusTitle = document.getElementById('checkout-status-title');
  const checkoutStatusMessage = document.getElementById('checkout-status-message');
  const checkoutStatusProgress = document.getElementById('checkout-status-progress');
  const checkoutStatusHelp = document.getElementById('checkout-status-help');
  const agencyHubMin = Number(@json($agencyMinHubCount));
  const agencyHubMax = Number(@json($agencyMaxHubCount));
  const checkoutConfirmEndpoint = @json(route('billing.checkout.confirm'));
  const checkoutDashboardEndpoint = @json(route('subscription.dashboard'));
  const previewChangeEndpoint = @json(route('billing.change-plan.preview'));
  const csrfToken = @json(csrf_token());
  const checkoutPollIntervalMs = 2000;
  const checkoutPollTimeoutMs = 90000;
  const urlParams = new URLSearchParams(window.location.search);
  const planActionButtons = Array.from(document.querySelectorAll('.plan-action-btn'));
  const actionConfirmModalEl = document.getElementById('billing-action-confirm-modal');
  const actionConfirmTitleEl = document.getElementById('billing-action-confirm-title');
  const actionConfirmMessageEl = document.getElementById('billing-action-confirm-message');
  const actionConfirmAcceptEl = document.getElementById('billing-action-confirm-accept');
  const checkoutConsentsEl = document.getElementById('billing-checkout-consents');
  const paymentMethodsEl = document.getElementById('billing-payment-methods');
  const termsCheckEl = document.getElementById('billing-terms-check');
  const withdrawalWaiverCheckEl = document.getElementById('billing-withdrawal-waiver-check');
  const checkoutConsentCheckEls = [termsCheckEl, withdrawalWaiverCheckEl].filter(Boolean);
  let checkoutVerificationRunning = false;
  let planActionInFlight = false;
  let actionConfirmModalInstance = null;
  let actionConfirmResolve = null;
  let checkoutConsentsGiven = false;
  const pageActionIdempotencyScope = (() => {
    if (window.crypto && typeof window.crypto.randomUUID === 'function') {
      return window.crypto.randomUUID();
    }

    return `${Date.now().toString(36)}_${Math.random().toString(36).slice(2, 12)}`;
  })();
  const actionIdempotencyStorageKey = 'wayvio.billing.action_idempotency.v1';
  const actionIdempotencyTtlMs = 15 * 60 * 1000;
  const i18n = {
    subscriptionUpdated: @json(__('Subscription updated.')),
    tryAgain: @json(__('That did not work. Please reload this page and try again.')),
    confirmAction: @json(__('Confirm action')),
    confirmNow: @json(__('Confirm now')),
    pleaseConfirmAction: @json(__('Please confirm this action.')),
    stayOnCurrentPlan: @json(__('Stay on current plan?')),
    removePlannedChange: @json(__('Remove planned change')),
    removePlannedChangeText: @json(__('The scheduled downgrade will be removed. Your current plan will then renew normally.')),
    takeBack: @json(__('contract.termination.take_back')),
    takeBackText: @json(implode(' ', $take_back_consequences)),
    confirmDowngrade: @json(__('Confirm downgrade?')),
    confirmDowngradeAction: @json(__('Confirm downgrade')),
    downgradeAtPeriodEnd: @json(__('The change takes effect at the end of the current billing period.')),
    chooseDifferentHubCount: @json(__('Choose a different agency hub count to update the current plan.')),
    agencySlotsRange: @json(__('Agency slot count (incl. owner) must be between :min and :max.')),
    confirmCheckoutConsents: @json(__('Please agree to the terms and confirm the note on withdrawal to start checkout.')),
    paymentChecking: @json(__('Your payment is being checked')),
    paymentCheckingText: @json(__('This usually takes only a few seconds. Please keep this page open.')),
    paymentCheckingHelp: @json(__('If it takes longer, please contact support.')),
    paymentCheckRetry: @json(__('The check is not working right now. We will try again in a moment.')),
    paymentConfirmed: @json(__('Payment confirmed')),
    subscriptionActive: @json(__('Your subscription is active.')),
    pageWillRefresh: @json(__('Your subscription page will refresh automatically.')),
    paymentNotConfirmed: @json(__('Payment not confirmed')),
    paymentNotConfirmedText: @json(__('We could not confirm your payment. Please contact support before you pay again.')),
    paymentCheckTimedOut: @json(__('The check is taking longer than usual. Please open this page again in a few minutes. If your plan is still missing then, contact support before you pay again.')),
    checkoutCanceled: @json(__('Checkout canceled')),
    checkoutCanceledText: @json(__('Checkout was canceled. No payment was recorded.')),
    processingLabel: @json(__('Processing...')),
    updateAgencyHubs: @json(__('Update agency hubs')),
    currentPlan: @json(__('Current plan')),
    thisPlanLabel: @json(__('this plan')),
    newMonthlyPriceNextRenewal: @json(__('New monthly price from next renewal: :amount')),
  };
  const orderTexts = @json(__('contract.order'));
  const renewalDate = @json($renewalDate);
  const t = (template, replacements = {}) => {
    return String(template || '').replace(/:([a-zA-Z_]+)/g, (match, token) => {
      if (Object.prototype.hasOwnProperty.call(replacements, token)) {
        return String(replacements[token]);
      }
      return match;
    });
  };

  /* Resolves to { data } or to { error }, a text for the customer. Only our own answers carry `error` or `errors`. Everything
     else, such as a lost connection or an error page, gets a text of this page, never the text that came with it. */
  const postJson = async (url, payload) => {
    const response = await fetch(url, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrfToken,
        'Accept': 'application/json',
      },
      body: JSON.stringify(payload),
    }).catch(() => null);
    const data = await response?.json().catch(() => null);
    if (response?.ok && data) {
      return { data };
    }

    const ownText = data?.errors ? Object.values(data.errors).flat()[0] : data?.error && (data.message || data.error);

    return { error: ownText || i18n.tryAgain };
  };

  const showSuccess = (msg) => {
    successBox.textContent = msg;
    successBox.classList.remove('d-none');
  };

  const clearSuccess = () => {
    successBox.textContent = '';
    successBox.classList.add('d-none');
  };

  const showError = (msg) => {
    clearSuccess();
    errorBox.textContent = msg || i18n.tryAgain;
    errorBox.classList.remove('d-none');
  };

  const clearError = () => {
    errorBox.textContent = '';
    errorBox.classList.add('d-none');
  };

  const resetCheckoutStatusClass = () => {
    checkoutStatusBox.classList.remove('alert-info', 'alert-success', 'alert-warning', 'alert-danger');
  };

  const showCheckoutStatus = ({
    tone = 'info',
    title,
    message,
    progress,
    help = '',
    animated = true,
  }) => {
    resetCheckoutStatusClass();
    const classByTone = {
      info: 'alert-info',
      success: 'alert-success',
      warning: 'alert-warning',
      danger: 'alert-danger',
    };
    checkoutStatusBox.classList.add(classByTone[tone] || 'alert-info');
    checkoutStatusBox.classList.remove('d-none');
    checkoutStatusTitle.textContent = title;
    checkoutStatusMessage.textContent = message;
    checkoutStatusHelp.textContent = help;
    const normalizedProgress = Math.max(2, Math.min(100, Number(progress) || 2));
    checkoutStatusProgress.style.width = `${normalizedProgress}%`;
    checkoutStatusProgress.classList.toggle('progress-bar-animated', Boolean(animated));
  };

  const hideCheckoutStatus = () => {
    checkoutStatusBox.classList.add('d-none');
    resetCheckoutStatusClass();
    checkoutStatusTitle.textContent = '';
    checkoutStatusMessage.textContent = '';
    checkoutStatusHelp.textContent = '';
    checkoutStatusProgress.style.width = '8%';
    checkoutStatusProgress.classList.add('progress-bar-animated');
  };

  const cleanupCheckoutQuery = () => {
    const cleanUrl = new URL(window.location.href);
    ['checkout', 'success', 'canceled', 'session_id'].forEach((key) => {
      cleanUrl.searchParams.delete(key);
    });
    const nextUrl = `${cleanUrl.pathname}${cleanUrl.search}${cleanUrl.hash}`;
    window.history.replaceState({}, '', nextUrl);
  };

  const normalizeCurrencyCode = (value) => {
    const code = String(value || '').trim().slice(0, 3);
    return code ? code.toUpperCase() : 'EUR';
  };
  const formatMoney = (cents, currency = 'eur') => {
    const amount = Number(cents || 0) / 100;
    const code = normalizeCurrencyCode(currency);
    try {
      return new Intl.NumberFormat(document.documentElement.lang || 'de', {
        style: 'currency',
        currency: code,
      }).format(amount);
    } catch (_err) {
      return `${amount.toFixed(2)} ${code}`;
    }
  };
  const parseCents = (value) => {
    const parsed = Number(value);
    if (!Number.isFinite(parsed)) {
      return null;
    }

    return Math.round(parsed);
  };
  const readActionIdempotencyMap = () => {
    if (!window.sessionStorage) {
      return {};
    }

    try {
      const raw = window.sessionStorage.getItem(actionIdempotencyStorageKey);
      if (!raw) {
        return {};
      }

      const decoded = JSON.parse(raw);
      return decoded && typeof decoded === 'object' ? decoded : {};
    } catch (_err) {
      return {};
    }
  };
  const writeActionIdempotencyMap = (map) => {
    if (!window.sessionStorage) {
      return;
    }

    try {
      window.sessionStorage.setItem(actionIdempotencyStorageKey, JSON.stringify(map));
    } catch (_err) {
      // ignore storage failures; request will still be processed without persisted key reuse
    }
  };
  const pruneActionIdempotencyMap = (map, nowMs) => {
    const result = {};
    Object.entries(map || {}).forEach(([fingerprint, payload]) => {
      if (!payload || typeof payload !== 'object') {
        return;
      }

      const key = String(payload.key || '').trim();
      const createdAt = Number(payload.created_at || 0);
      if (!key || !Number.isFinite(createdAt)) {
        return;
      }

      if ((nowMs - createdAt) > actionIdempotencyTtlMs) {
        return;
      }

      result[fingerprint] = {
        key,
        created_at: createdAt,
      };
    });

    return result;
  };
  const buildClientActionIdempotencyKey = () => {
    if (window.crypto && typeof window.crypto.randomUUID === 'function') {
      return window.crypto.randomUUID();
    }

    return `${Date.now().toString(36)}_${Math.random().toString(36).slice(2, 12)}`;
  };
  const actionIdempotencyFingerprint = ({
    action,
    tierId,
    tierSlug,
    hubCount,
  }) => {
    const normalizedAction = String(action || '').trim().toLowerCase() || 'unknown';
    const normalizedTierId = Number(tierId || 0);
    const normalizedSlug = String(tierSlug || '').trim().toLowerCase() || 'unknown';
    const normalizedHubCount = normalizedSlug === 'agency'
      ? Number(hubCount || 0)
      : 0;

    return `${pageActionIdempotencyScope}|${normalizedAction}|${normalizedTierId}|${normalizedSlug}|${normalizedHubCount}`;
  };
  const getActionIdempotencyKey = ({
    action,
    tierId,
    tierSlug,
    hubCount,
  }) => {
    const nowMs = Date.now();
    const fingerprint = actionIdempotencyFingerprint({
      action,
      tierId,
      tierSlug,
      hubCount,
    });
    const activeMap = pruneActionIdempotencyMap(readActionIdempotencyMap(), nowMs);
    const existingEntry = activeMap[fingerprint];
    const existingKey = String(existingEntry?.key || '').trim();
    if (existingKey) {
      writeActionIdempotencyMap(activeMap);
      return existingKey;
    }

    const key = buildClientActionIdempotencyKey();
    activeMap[fingerprint] = {
      key,
      created_at: nowMs,
    };
    writeActionIdempotencyMap(activeMap);

    return key;
  };
  const clearActionIdempotencyKey = ({
    action,
    tierId,
    tierSlug,
    hubCount,
  }) => {
    const activeMap = pruneActionIdempotencyMap(readActionIdempotencyMap(), Date.now());
    const fingerprint = actionIdempotencyFingerprint({
      action,
      tierId,
      tierSlug,
      hubCount,
    });

    if (!Object.prototype.hasOwnProperty.call(activeMap, fingerprint)) {
      return;
    }

    delete activeMap[fingerprint];
    writeActionIdempotencyMap(activeMap);
  };

  const estimatePlanMonthlyAmountCents = (btn, tierSlug, hubCount = null) => {
    if (!btn) return null;

    if (tierSlug === 'agency') {
      const card = btn.closest('.plan-card');
      const priceEl = card ? card.querySelector('.agency-total-price') : null;
      if (!priceEl) return null;

      const basePrice = Number(priceEl.dataset.basePrice || 0);
      const extraPrice = Number(priceEl.dataset.extraPrice || 0);
      const includedHubs = Number(priceEl.dataset.includedHubs || agencyHubMin);
      const selectedHubs = Number.isInteger(hubCount) ? hubCount : includedHubs;
      const extraHubs = Math.max(0, selectedHubs - includedHubs);

      return Math.max(0, Math.round(basePrice + (extraHubs * extraPrice)));
    }

    const cents = Number(btn.dataset.monthlyPriceCents || 0);
    return Number.isFinite(cents) ? Math.max(0, Math.round(cents)) : null;
  };

  const fetchChangePreview = async ({
    tierId,
    tierSlug,
    hubCount,
  }) => {
    if (!Number.isInteger(tierId) || tierId <= 0 || !previewChangeEndpoint) {
      return null;
    }

    const payload = {
      tier_id: tierId,
    };

    if (tierSlug === 'agency') {
      payload.hub_count = Number(hubCount || 0);
    }

    return (await postJson(previewChangeEndpoint, payload)).data || null;
  };

  const ensureActionConfirmModal = () => {
    if (!actionConfirmModalEl || !window.bootstrap || !window.bootstrap.Modal) {
      return null;
    }

    if (actionConfirmModalEl.parentElement !== document.body) {
      document.body.appendChild(actionConfirmModalEl);
    }

    if (actionConfirmModalInstance) {
      return actionConfirmModalInstance;
    }

    actionConfirmModalInstance = new window.bootstrap.Modal(actionConfirmModalEl, {
      backdrop: 'static',
      keyboard: true,
    });

    actionConfirmModalEl.addEventListener('shown.bs.modal', () => {
      const backdrops = document.querySelectorAll('.modal-backdrop');
      const backdrop = backdrops.length ? backdrops[backdrops.length - 1] : null;
      if (backdrop) {
        backdrop.classList.add('billing-action-confirm-backdrop');
      }
    });

    actionConfirmModalEl.addEventListener('hidden.bs.modal', () => {
      checkoutConsentsGiven = false;
      checkoutConsentCheckEls.forEach((check) => {
        check.checked = false;
        check.required = false;
      });
      if (checkoutConsentsEl) {
        checkoutConsentsEl.classList.add('d-none');
      }
      if (actionConfirmAcceptEl) {
        actionConfirmAcceptEl.disabled = false;
        actionConfirmAcceptEl.dataset.requiresCheckoutConsents = '0';
      }

      if (actionConfirmResolve) {
        const resolve = actionConfirmResolve;
        actionConfirmResolve = null;
        resolve(false);
      }
    });

    return actionConfirmModalInstance;
  };

  // A purchase and an upgrade need both: the terms and the note on withdrawal
  const hasCheckoutConsents = () => Boolean(termsCheckEl?.checked && withdrawalWaiverCheckEl?.checked);

  const toggleCheckoutConsents = (required) => {
    if (!checkoutConsentsEl || !actionConfirmAcceptEl) {
      return;
    }

    checkoutConsentsEl.classList.toggle('d-none', !required);
    actionConfirmMessageEl?.classList.toggle('d-none', required);
    checkoutConsentCheckEls.forEach((check) => {
      check.checked = false;
      check.required = required;
    });
    actionConfirmAcceptEl.disabled = required;
  };

  const showOrder = (order) => {
    Object.entries(order).forEach(([field, text]) => {
      checkoutConsentsEl.querySelector(`[data-order="${field}"]`).textContent = text;
    });
  };

  // The button of the current plan takes a cancellation back, unless another number of hubs is chosen next to it
  const takesBack = (btn, hubCount) => btn?.dataset.takeBack === '1'
    && (btn.dataset.slug !== 'agency' || Number(hubCount) === Number(btn.dataset.currentHubCount));

  const confirmPlanAction = async ({
    btn,
    action,
    tierSlug,
    hubCount,
  }) => {
    checkoutConsentsGiven = false;
    const planName = String(btn?.dataset.planName || tierSlug || i18n.thisPlanLabel);
    const tierId = Number(btn?.dataset.tier || 0);
    const isCurrentPlan = Number(btn?.dataset.currentPlan || 0) === 1;
    const hasPendingChange = Number(btn?.dataset.hasPendingChange || 0) === 1;
    const currentHubCount = Number(btn?.dataset.currentHubCount || 0);
    const isPaidUpgrade = Number(btn?.dataset.isPaidUpgrade || 0) === 1;
    const isDowngrade = Number(btn?.dataset.isDowngrade || 0) === 1;
    const isHubUpgrade = tierSlug === 'agency'
      && isCurrentPlan
      && Number.isInteger(hubCount)
      && Number.isInteger(currentHubCount)
      && hubCount > currentHubCount;
    const isHubDowngrade = tierSlug === 'agency'
      && isCurrentPlan
      && Number.isInteger(hubCount)
      && Number.isInteger(currentHubCount)
      && hubCount < currentHubCount;
    const shouldFetchPreview = action === 'change' && (isPaidUpgrade || isHubUpgrade);
    const preview = shouldFetchPreview
      ? await fetchChangePreview({
        tierId,
        tierSlug,
        hubCount,
      })
      : null;
    const estimatedCents = estimatePlanMonthlyAmountCents(btn, tierSlug, hubCount);
    const estimatedPriceLabel = estimatedCents !== null ? `${formatMoney(estimatedCents, 'eur')} ${@json(__('/month'))}` : null;
    const previewAmountDueNow = parseCents(preview?.amount_due_now ?? NaN);
    const previewSuggestsDowngrade = Boolean(preview?.is_downgrade || preview?.is_cancellation);

    let title = i18n.confirmAction;
    let confirmText = i18n.confirmNow;
    let message = i18n.pleaseConfirmAction;
    const isUpgradeOrder = action === 'change' && (isPaidUpgrade || isHubUpgrade);
    const requiresCheckoutConsents = action === 'checkout' || isUpgradeOrder;

    if (requiresCheckoutConsents) {
      if (isUpgradeOrder && (previewAmountDueNow === null || !renewalDate)) {
        showError(orderTexts.amount_unknown);
        return false;
      }

      title = t(isHubUpgrade ? orderTexts.title_hubs : (isUpgradeOrder ? orderTexts.title_upgrade : orderTexts.title_order), { plan: planName });
      confirmText = orderTexts.submit;
      showOrder({
        plan: planName,
        service: t(btn.dataset.service, { hubs: hubCount }),
        price: t(isUpgradeOrder ? orderTexts.price_upgrade : orderTexts.price_order, {
          today: formatMoney(previewAmountDueNow, preview?.currency),
          date: renewalDate,
          price: formatMoney(estimatedCents),
        }),
        term: t(isUpgradeOrder ? orderTexts.term_upgrade : orderTexts.term_order, { date: renewalDate }),
      });
      paymentMethodsEl.classList.toggle('d-none', isUpgradeOrder);
    } else if (takesBack(btn, hubCount)) {
      title = i18n.takeBack;
      confirmText = i18n.takeBack;
      message = i18n.takeBackText;
    } else if (action === 'change' && isCurrentPlan && hasPendingChange && !isHubDowngrade) {
      title = i18n.stayOnCurrentPlan;
      confirmText = i18n.removePlannedChange;
      message = i18n.removePlannedChangeText;
    } else if (isHubDowngrade || isDowngrade || previewSuggestsDowngrade) {
      title = i18n.confirmDowngrade;
      confirmText = i18n.confirmDowngradeAction;
      message = i18n.downgradeAtPeriodEnd;
      if (estimatedPriceLabel) {
        message += ' ' + t(i18n.newMonthlyPriceNextRenewal, { amount: estimatedPriceLabel });
      }
    }

    const modal = ensureActionConfirmModal();
    if (!modal || !actionConfirmTitleEl || !actionConfirmMessageEl || !actionConfirmAcceptEl) {
      if (requiresCheckoutConsents) {
        showError(i18n.confirmCheckoutConsents);
        return Promise.resolve(false);
      }

      return Promise.resolve(window.confirm(message));
    }

    actionConfirmTitleEl.textContent = title;
    actionConfirmMessageEl.textContent = message;
    actionConfirmAcceptEl.textContent = confirmText;
    actionConfirmAcceptEl.dataset.requiresCheckoutConsents = requiresCheckoutConsents ? '1' : '0';
    toggleCheckoutConsents(requiresCheckoutConsents);

    return new Promise((resolve) => {
      actionConfirmResolve = resolve;
      modal.show();
    });
  };

  const updateAgencyCurrentPlanButtonState = (card) => {
    if (!card) return;

    const btn = card.querySelector('.plan-action-btn[data-current-plan="1"][data-slug="agency"]');
    const hubInput = card.querySelector('.agency-hub-count');
    if (!btn || !hubInput) return;
    if ((btn.dataset.action || 'disabled') !== 'change') return;

    const currentHubCount = Number(btn.dataset.currentHubCount || 0);
    const selectedHubCount = Number(hubInput.value || 0);
    const hasExactCurrentSelection = Number.isInteger(currentHubCount)
      && Number.isInteger(selectedHubCount)
      && currentHubCount === selectedHubCount;
    const currentLabel = String(btn.dataset.currentLabel || i18n.currentPlan);
    const updateLabel = String(btn.dataset.updateLabel || i18n.updateAgencyHubs);

    btn.disabled = hasExactCurrentSelection && btn.dataset.hasPendingChange !== '1';
    btn.textContent = hasExactCurrentSelection ? currentLabel : updateLabel;
  };

  const refreshAgencyPrice = (card) => {
    if (!card) return;
    const priceEl = card.querySelector('.agency-total-price');
    const hubInput = card.querySelector('.agency-hub-count');
    if (!priceEl || !hubInput) return;

    const basePrice = Number(priceEl.dataset.basePrice || 0);
    const extraPrice = Number(priceEl.dataset.extraPrice || 0);
    const includedHubs = Number(priceEl.dataset.includedHubs || agencyHubMin);
    const hubCount = Number(hubInput.value || includedHubs);
    const extraHubs = Math.max(0, hubCount - includedHubs);

    priceEl.textContent = formatMoney(basePrice + (extraHubs * extraPrice));
    updateAgencyCurrentPlanButtonState(card);
  };

  const setPlanActionLoading = (loading, activeButton = null) => {
    planActionButtons.forEach((btn) => {
      if (!btn.dataset.initialDisabled) {
        btn.dataset.initialDisabled = btn.disabled ? '1' : '0';
      }

      if (loading) {
        if (btn.dataset.initialText === undefined) {
          btn.dataset.initialText = btn.textContent || '';
        }

        btn.disabled = true;
        if (btn === activeButton) {
          btn.textContent = i18n.processingLabel;
        }

        return;
      }

      if (btn.dataset.initialText !== undefined) {
        btn.textContent = btn.dataset.initialText;
      }
      btn.disabled = btn.dataset.initialDisabled === '1';
    });

    if (!loading) {
      document.querySelectorAll('.plan-card').forEach((card) => {
        updateAgencyCurrentPlanButtonState(card);
      });
    }
  };

  if (actionConfirmAcceptEl) {
    actionConfirmAcceptEl.addEventListener('click', () => {
      const requiresCheckoutConsents = actionConfirmAcceptEl.dataset.requiresCheckoutConsents === '1';
      if (requiresCheckoutConsents && !hasCheckoutConsents()) {
        checkoutConsentCheckEls.find((check) => !check.checked)?.reportValidity?.();
        return;
      }
      checkoutConsentsGiven = requiresCheckoutConsents;

      const modal = ensureActionConfirmModal();
      if (!modal) {
        if (actionConfirmResolve) {
          const resolve = actionConfirmResolve;
          actionConfirmResolve = null;
          resolve(true);
        }
        return;
      }

      const resolve = actionConfirmResolve;
      actionConfirmResolve = null;
      modal.hide();
      if (resolve) {
        resolve(true);
      }
    });
  }

  checkoutConsentCheckEls.forEach((check) => {
    check.addEventListener('change', () => {
      if (!actionConfirmAcceptEl) {
        return;
      }

      const requiresCheckoutConsents = actionConfirmAcceptEl.dataset.requiresCheckoutConsents === '1';
      actionConfirmAcceptEl.disabled = requiresCheckoutConsents && !hasCheckoutConsents();
    });
  });

  const orderConsent = (given) => ({
    terms_acknowledged: Boolean(given),
    terms_version: @json($terms_version),
    withdrawal_waiver_acknowledged: Boolean(given),
  });

  const startCheckout = async (tierId, tierSlug, hubCount = null, consentsGiven = false) => {
    clearSuccess();
    clearError();
    hideCheckoutStatus();

    const idempotencyKey = getActionIdempotencyKey({
      action: 'checkout',
      tierId,
      tierSlug,
      hubCount,
    });
    const payload = {
      tier_id: Number(tierId),
      idempotency_key: idempotencyKey,
      ...orderConsent(consentsGiven),
    };

    if (tierSlug === 'agency') {
      payload.hub_count = Number(hubCount || 0);
    }

    const { data, error } = await postJson(@json(route('checkout.session')), payload);
    if (!data?.url) {
      showError(error);
      return false;
    }
    window.location.href = data.url;
    return true;
  };

  const changePlan = async (tierId, tierSlug, hubCount = null, consentsGiven = false, takeBack = false) => {
    clearSuccess();
    clearError();
    hideCheckoutStatus();

    const idempotencyKey = getActionIdempotencyKey({
      action: 'change',
      tierId,
      tierSlug,
      hubCount,
    });
    const payload = {
      tier_id: Number(tierId),
      idempotency_key: idempotencyKey,
      ...(consentsGiven ? orderConsent(true) : {}),
      ...(takeBack ? { take_back: true } : {}),
    };

    if (tierSlug === 'agency') {
      payload.hub_count = Number(hubCount || 0);
    }

    const { data, error } = await postJson(@json(route('billing.change-plan')), payload);
    if (!data) {
      showError(error);
      return false;
    }

    // Successful subscription changes should not pin a stale client idempotency key
    // for later, semantically new user actions in the same tab.
    clearActionIdempotencyKey({
      action: 'change',
      tierId,
      tierSlug,
      hubCount,
    });
    showSuccess(i18n.subscriptionUpdated);
    window.setTimeout(() => window.location.reload(), 900);
    return true;
  };

  const startPortal = async () => {
    clearSuccess();
    clearError();
    hideCheckoutStatus();

    const { data, error } = await postJson(@json(route('billing.portal')), { return_url: window.location.href });
    if (!data?.url) {
      showError(error);
      return;
    }
    window.location.href = data.url;
  };

  const showPaymentNotConfirmed = (message) => showCheckoutStatus({
    tone: 'danger',
    title: i18n.paymentNotConfirmed,
    message,
    progress: 100,
    animated: false,
  });

  const verifyCheckoutAfterReturn = async (sessionId) => {
    if (checkoutVerificationRunning) {
      return;
    }

    checkoutVerificationRunning = true;
    clearSuccess();
    clearError();

    const showChecking = (progress, retry = false) => showCheckoutStatus({
      tone: retry ? 'warning' : 'info',
      title: i18n.paymentChecking,
      message: retry ? i18n.paymentCheckRetry : i18n.paymentCheckingText,
      progress,
      help: i18n.paymentCheckingHelp,
    });
    showChecking(12);

    let elapsedMs = 0;
    while (elapsedMs <= checkoutPollTimeoutMs) {
      const { data } = await postJson(checkoutConfirmEndpoint, { session_id: sessionId });

      if (data?.status === 'confirmed') {
        showCheckoutStatus({
          tone: 'success',
          title: i18n.paymentConfirmed,
          message: i18n.subscriptionActive,
          progress: 100,
          help: i18n.pageWillRefresh,
          animated: false,
        });
        window.setTimeout(() => {
          window.location.href = checkoutDashboardEndpoint;
        }, 1200);
        checkoutVerificationRunning = false;
        return;
      }

      if (data?.status === 'failed') {
        showPaymentNotConfirmed(i18n.paymentNotConfirmedText);
        checkoutVerificationRunning = false;
        return;
      }

      showChecking(15 + Math.floor((elapsedMs / checkoutPollTimeoutMs) * 70), !data);

      await new Promise((resolve) => {
        window.setTimeout(resolve, checkoutPollIntervalMs);
      });
      elapsedMs += checkoutPollIntervalMs;
    }

    showPaymentNotConfirmed(i18n.paymentCheckTimedOut);
    checkoutVerificationRunning = false;
  };

  const handleCheckoutReturn = () => {
    const wasCheckoutFlow = urlParams.get('checkout') === '1'
      || urlParams.get('success') === '1'
      || urlParams.get('canceled') === '1'
      || urlParams.has('session_id');
    if (!wasCheckoutFlow) {
      return;
    }

    // Also takes the number of the payment out of the address bar
    cleanupCheckoutQuery();

    if (urlParams.get('canceled') === '1') {
      showCheckoutStatus({
        tone: 'warning',
        title: i18n.checkoutCanceled,
        message: i18n.checkoutCanceledText,
        progress: 100,
        animated: false,
      });
      return;
    }

    const sessionId = String(urlParams.get('session_id') || '').trim();
    if (!sessionId) {
      showPaymentNotConfirmed(i18n.paymentNotConfirmedText);
      return;
    }

    void verifyCheckoutAfterReturn(sessionId);
  };

  document.querySelectorAll('.billing-portal-btn').forEach((btn) => {
    btn.addEventListener('click', startPortal);
  });

  document.querySelectorAll('.agency-hub-count').forEach((input) => {
    const card = input.closest('.plan-card');
    refreshAgencyPrice(card);
    input.addEventListener('input', () => refreshAgencyPrice(card));
    input.addEventListener('change', () => refreshAgencyPrice(card));
  });

  planActionButtons.forEach((btn) => {
    if (!btn.dataset.initialDisabled) {
      btn.dataset.initialDisabled = btn.disabled ? '1' : '0';
    }
    if (btn.dataset.initialText === undefined) {
      btn.dataset.initialText = btn.textContent || '';
    }

    btn.addEventListener('click', async () => {
      clearSuccess();
      clearError();
      hideCheckoutStatus();

      if (planActionInFlight) {
        return;
      }

      const action = btn.dataset.action || 'disabled';
      const tierSlug = btn.dataset.slug || '';
      const tierId = btn.dataset.tier;
      if (!tierId || action === 'disabled') return;

      let hubCount = null;

      if (tierSlug === 'agency') {
        const card = btn.closest('.plan-card');
        const hubInput = card ? card.querySelector('.agency-hub-count') : null;
        hubCount = Number((card ? hubInput?.value : btn.dataset.currentHubCount) || 0);
        if (!Number.isInteger(hubCount) || hubCount < agencyHubMin || hubCount > agencyHubMax) {
          showError(t(i18n.agencySlotsRange, { min: agencyHubMin, max: agencyHubMax }));
          return;
        }
      }

      const confirmed = await confirmPlanAction({
        btn,
        action,
        tierSlug,
        hubCount,
      });
      if (!confirmed) {
        return;
      }

      planActionInFlight = true;
      setPlanActionLoading(true, btn);

      if (action === 'change') {
        const isCurrentPlan = Number(btn.dataset.currentPlan || 0) === 1;
        const hasPendingChange = Number(btn.dataset.hasPendingChange || 0) === 1;
        if (isCurrentPlan && tierSlug === 'agency') {
          const currentHubCount = Number(btn.dataset.currentHubCount || 0);
          if (!hasPendingChange && Number.isInteger(currentHubCount) && currentHubCount === hubCount) {
            showError(i18n.chooseDifferentHubCount);
            planActionInFlight = false;
            setPlanActionLoading(false);
            return;
          }
        }

        const changed = await changePlan(tierId, tierSlug, hubCount, checkoutConsentsGiven, takesBack(btn, hubCount));
        if (!changed) {
          planActionInFlight = false;
          setPlanActionLoading(false);
        }
        return;
      }

      if (!checkoutConsentsGiven) {
        showError(i18n.confirmCheckoutConsents);
        planActionInFlight = false;
        setPlanActionLoading(false);
        return;
      }

      const checkoutStarted = await startCheckout(
        tierId,
        tierSlug,
        hubCount,
        checkoutConsentsGiven
      );
      checkoutConsentsGiven = false;
      if (!checkoutStarted) {
        planActionInFlight = false;
        setPlanActionLoading(false);
      }
    });
  });

  handleCheckoutReturn();
})();
</script>
@endsection
