<?php

namespace Modules\Payments\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\Agency\AgencyHubQuotaManager;
use App\Services\Billing\BillingClient;
use App\Services\Compliance\ComplianceAuditService;
use App\Services\Lifecycle\AccountLifecycleService;
use App\Services\Partners\PartnersClient;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;
use Modules\Tiers\Models\Tier;
use Modules\Tiers\Services\SubscriptionManager;
use Modules\Tiers\Services\TierResolver;

class CheckoutController extends Controller
{
    public function __construct(
        private readonly BillingClient $billingClient,
        private readonly PartnersClient $partnersClient,
        private readonly SubscriptionManager $subscriptionManager,
        private readonly TierResolver $tierResolver,
        private readonly ComplianceAuditService $complianceAudit,
    )
    {
    }

    public function createCheckoutSession(Request $request): JsonResponse
    {
        $agencyMin = max(2, AgencyHubQuotaManager::minAgencyHubs());
        $agencyMax = AgencyHubQuotaManager::maxBillingAgencyHubs();
        $enabledPeriods = array_values(array_filter(
            array_map('intval', (array) config('tiers.billing.enabled_periods', [1])),
            static fn (int $months): bool => in_array($months, [1, 3, 6], true)
        ));
        if ($enabledPeriods === []) {
            $enabledPeriods = [1];
        }

        $tosSnapshot = $this->complianceAudit->currentTosSnapshot();
        $validated = $request->validate([
            'tier_id' => 'required|exists:tiers,id',
            'period' => 'nullable|in:' . implode(',', $enabledPeriods),
            'hub_count' => "nullable|integer|min:{$agencyMin}|max:{$agencyMax}",
            'idempotency_key' => ['nullable', 'string', 'max:191'],
            ...$this->orderConsentRules($tosSnapshot),
        ], $this->orderConsentMessages());

        $tierId = (int) $validated['tier_id'];
        $period = 1;
        $hubCount = isset($validated['hub_count']) ? (int) $validated['hub_count'] : null;
        $idempotencyKey = trim((string) ($validated['idempotency_key'] ?? ''));
        $tier = Tier::query()->findOrFail($tierId);
        $tierSlug = $this->tierResolver->normalizeSlug($tier->slug);
        $currentTier = $this->subscriptionManager->getUserTier($request->user());
        $currentSlug = $this->tierResolver->normalizeSlug($currentTier?->slug);
        $freeSlug = $this->tierResolver->normalizeSlug(config('tiers.default_free_slug', 'free'));

        if ($tierSlug === $freeSlug) {
            return response()->json([
                'error' => __('Free plan does not require checkout.'),
            ], 422);
        }

        if ($currentSlug !== $freeSlug && !$this->subscriptionManager->isExpired($request->user())) {
            return response()->json([
                'error' => __('Use the monthly plan change action for existing subscriptions.'),
            ], 422);
        }

        if ($tierSlug === 'agency') {
            $hubCount = $hubCount ?? $agencyMin;
            if ($hubCount < $agencyMin || $hubCount > $agencyMax) {
                return response()->json([
                    'error' => __('Agency slot count (incl. owner) must be between :min and :max.', ['min' => $agencyMin, 'max' => $agencyMax]),
                ], 422);
            }
        }

        if ($tierSlug !== 'agency') {
            $hubCount = null;
        }

        $estimatedAmountCents = (int) ($tier->price_1m ?? 0);
        if ($tierSlug === 'agency') {
            $agencyPlanConfig = $this->tierResolver->configForSlug($tierSlug);
            $includedHubs = max($agencyMin, (int) ($agencyPlanConfig['included_hubs'] ?? $agencyMin));
            $extraHubPrice = max(0, (int) ($agencyPlanConfig['extra_hub_price_1m'] ?? 0));
            $extraHubs = max(0, (int) $hubCount - $includedHubs);
            $estimatedAmountCents += ($extraHubs * $extraHubPrice);
        }

        $this->recordOrderConsent($request, 'billing.checkout', $tosSnapshot, [
            'tier_id' => $tierId,
            'tier_slug' => $tierSlug,
            'period_months' => $period,
            'hub_count' => $hubCount,
            'estimated_amount_cents' => $estimatedAmountCents,
            'currency' => 'eur',
        ]);

        $msPayload = [
            'user_id' => $request->user()->id,
            'user_email' => $request->user()->email,
            'tier_id' => $tierId,
            'period' => $period,
            'hub_count' => $hubCount,
            'idempotency_key' => $idempotencyKey !== '' ? $idempotencyKey : null,
            'success_url' => url('/dashboard/subscription?checkout=1&success=1&session_id={CHECKOUT_SESSION_ID}'),
            'cancel_url' => url('/dashboard/subscription?checkout=1&canceled=1'),
            'locale' => app()->getLocale(),
            'order_summary' => __('contract.order.stripe_summary', [
                'plan' => $hubCount === null ? $tier->name : __('contract.order.plan_with_hubs', ['plan' => $tier->name, 'hubs' => $hubCount]),
                'price' => displayPrice($estimatedAmountCents),
            ]),
        ];

        if (!$this->billingClient->enabled()) {
            return $this->billingUnavailable('billing_api_disabled');
        }

        $result = $this->billingClient->createCheckoutSession($msPayload, (int) $request->user()->id);
        if (is_array($result) && !empty($result['url'])) {
            $checkoutSessionId = isset($result['id']) ? (string) $result['id'] : null;

            $this->complianceAudit->record(
                'checkout_session_created',
                request: $request,
                userId: (int) $request->user()->id,
                actorUserId: (int) $request->user()->id,
                source: 'billing.checkout',
                metadata: [
                    'tier_id' => $tierId,
                    'tier_slug' => $tierSlug,
                    'period_months' => $period,
                    'hub_count' => $hubCount,
                    'estimated_amount_cents' => $estimatedAmountCents,
                    'currency' => 'eur',
                    'checkout_session_id' => $checkoutSessionId,
                ]
            );

            return response()->json(['url' => $result['url']]);
        }

        if (is_array($result) && (int) ($result['_status'] ?? 500) < 500) {
            return response()->json([
                'error' => $this->billingErrorMessage($result),
            ], (int) $result['_status']);
        }

        return $this->billingUnavailable();
    }

    public function customerPortal(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'return_url' => 'required|url',
        ]);

        $msPayload = [
            'user_id' => $request->user()->id,
            'user_email' => $request->user()->email,
            'user_name' => $request->user()->name,
            'return_url' => $validated['return_url'],
        ];

        if (!$this->billingClient->enabled()) {
            return $this->billingUnavailable('billing_api_disabled');
        }

        $result = $this->billingClient->createPortalSession($msPayload, (int) $request->user()->id);
        if (is_array($result) && !empty($result['url'])) {
            return response()->json(['url' => $result['url']]);
        }

        return $this->billingUnavailable();
    }

    public function changeSubscriptionPlan(Request $request): JsonResponse
    {
        $agencyMin = max(2, AgencyHubQuotaManager::minAgencyHubs());
        $agencyMax = AgencyHubQuotaManager::maxBillingAgencyHubs();

        $tosSnapshot = $this->complianceAudit->currentTosSnapshot();
        $validated = $request->validate([
            'tier_id' => 'required|exists:tiers,id',
            'hub_count' => "nullable|integer|min:{$agencyMin}|max:{$agencyMax}",
            'idempotency_key' => ['nullable', 'string', 'max:191'],
            'take_back' => ['sometimes', 'boolean'],
            ...$this->orderConsentRules($tosSnapshot, ['exclude_without:terms_acknowledged']),
        ], $this->orderConsentMessages());
        $hasOrderConsent = isset($validated['terms_acknowledged']);

        $user = $request->user();
        $currentTier = $this->subscriptionManager->getUserTier($user);
        $currentSlug = $this->tierResolver->normalizeSlug($currentTier?->slug);
        $freeSlug = $this->tierResolver->normalizeSlug(config('tiers.default_free_slug', 'free'));

        if ($currentSlug === $freeSlug || $this->subscriptionManager->isExpired($user)) {
            return response()->json([
                'error' => __('Start a new monthly subscription via checkout first.'),
            ], 422);
        }

        $tier = Tier::query()->findOrFail((int) $validated['tier_id']);
        $tierSlug = $this->tierResolver->normalizeSlug($tier->slug);
        $idempotencyKey = trim((string) ($validated['idempotency_key'] ?? ''));

        if (
            $tierSlug === $currentSlug
            && $tierSlug !== 'agency'
            && !$this->subscriptionManager->hasPendingChange($user)
        ) {
            return response()->json([
                'error' => __('You are already on this plan.'),
            ], 422);
        }

        $hubCount = isset($validated['hub_count']) ? (int) $validated['hub_count'] : null;
        if ($tierSlug === 'agency') {
            $hubCount = $hubCount ?? max($agencyMin, 2);
        } else {
            $hubCount = null;
        }

        $subscription = $this->subscriptionManager->getUserSubscriptionRecord($user);
        $pendingTierId = (int) ($subscription?->pending_tier_id ?? 0);
        $pendingHubCount = $subscription?->pending_hub_slots_included;
        $isAlreadyCancelled = $tierSlug === $freeSlug && (bool) ($subscription?->cancel_at_period_end ?? false);

        if ($pendingTierId > 0 && $pendingTierId === (int) $validated['tier_id']) {
            $samePendingAgencyHubCount = true;
            if ($tierSlug === 'agency') {
                $currentHubCount = (int) ($subscription?->hub_slots_included ?? $agencyMin);
                $effectivePendingHubCount = $pendingHubCount !== null
                    ? (int) $pendingHubCount
                    : max($agencyMin, $currentHubCount);
                $samePendingAgencyHubCount = $hubCount === $effectivePendingHubCount;
            }

            if ($samePendingAgencyHubCount) {
                return response()->json([
                    'error' => __('This plan change is already scheduled for the next renewal.'),
                ], 422);
            }
        }

        if ($isAlreadyCancelled) {
            return response()->json([
                'error' => __('This plan change is already scheduled for the next renewal.'),
            ], 422);
        }

        if (!$this->billingClient->enabled()) {
            return $this->billingUnavailable('billing_api_disabled');
        }

        if ($hasOrderConsent) {
            $this->recordOrderConsent($request, 'billing.change', $tosSnapshot, [
                'tier_id' => (int) $validated['tier_id'],
                'tier_slug' => $tierSlug,
                'hub_count' => $hubCount,
            ]);
        }

        // internal-apis knows whether this is an upgrade and refuses one without the consent.
        $result = $this->billingClient->changeSubscription([
            'user_id' => $user->id,
            'user_email' => $user->email,
            'tier_id' => (int) $validated['tier_id'],
            'hub_count' => $hubCount,
            'order_consent' => $hasOrderConsent,
            'take_back' => (bool) ($validated['take_back'] ?? false),
            'idempotency_key' => $idempotencyKey !== '' ? $idempotencyKey : null,
        ], (int) $user->id);

        if (is_array($result) && isset($result['_status'])) {
            return response()->json([
                'error' => $this->billingErrorMessage($result),
            ], (int) $result['_status']);
        }

        if (is_array($result) && !empty($result['status'])) {
            $this->complianceAudit->record(
                'subscription_change_requested',
                request: $request,
                userId: (int) $request->user()->id,
                actorUserId: (int) $request->user()->id,
                source: 'billing.change',
                metadata: [
                    'target_tier_id' => (int) $validated['tier_id'],
                    'target_tier_slug' => $tierSlug,
                    'hub_count' => $hubCount,
                    'result_status' => (string) ($result['status'] ?? ''),
                    'result_message' => (string) ($result['message'] ?? ''),
                ]
            );

            return response()->json([
                'status' => $result['status'],
                'message' => __('Subscription updated.'),
            ]);
        }

        return $this->billingUnavailable();
    }

    public function previewSubscriptionPlanChange(Request $request): JsonResponse
    {
        $agencyMin = max(2, AgencyHubQuotaManager::minAgencyHubs());
        $agencyMax = AgencyHubQuotaManager::maxBillingAgencyHubs();

        $validated = $request->validate([
            'tier_id' => 'required|exists:tiers,id',
            'hub_count' => "nullable|integer|min:{$agencyMin}|max:{$agencyMax}",
        ]);

        $user = $request->user();
        $currentTier = $this->subscriptionManager->getUserTier($user);
        $currentSlug = $this->tierResolver->normalizeSlug($currentTier?->slug);
        $freeSlug = $this->tierResolver->normalizeSlug(config('tiers.default_free_slug', 'free'));

        if ($currentSlug === $freeSlug || $this->subscriptionManager->isExpired($user)) {
            return response()->json([
                'error' => __('Start a new monthly subscription via checkout first.'),
            ], 422);
        }

        $tier = Tier::query()->findOrFail((int) $validated['tier_id']);
        $tierSlug = $this->tierResolver->normalizeSlug($tier->slug);
        $hubCount = isset($validated['hub_count']) ? (int) $validated['hub_count'] : null;
        if ($tierSlug === 'agency') {
            $hubCount = $hubCount ?? max($agencyMin, 2);
        } else {
            $hubCount = null;
        }

        if (!$this->billingClient->enabled()) {
            return $this->billingUnavailable('billing_api_disabled');
        }

        $result = $this->billingClient->previewSubscriptionChange([
            'user_id' => $user->id,
            'user_email' => $user->email,
            'tier_id' => (int) $validated['tier_id'],
            'hub_count' => $hubCount,
        ], (int) $user->id);

        if (is_array($result) && isset($result['_status'])) {
            return response()->json([
                'error' => $this->billingErrorMessage($result),
            ], (int) $result['_status']);
        }

        if (is_array($result)) {
            return response()->json(Arr::only($result, ['status', 'is_upgrade', 'is_downgrade', 'is_cancellation', 'amount_due_now', 'currency']));
        }

        return $this->billingUnavailable();
    }

    public function handleWebhook(Request $request): JsonResponse
    {
        $signature = $request->header('Stripe-Signature');
        $payload = $request->getContent();
        $eventType = $this->parseStripeEventType($payload);

        $billingEnabled = $this->billingClient->enabled();
        $partnersEnabled = $this->partnersClient->enabled();
        $billingRelevant = $this->isBillingWebhookEvent($eventType);
        $partnersRelevant = $this->isPartnerWebhookEvent($eventType);

        if (!$billingEnabled && !$partnersEnabled) {
            return $this->billingUnavailable('billing_api_disabled');
        }

        $billingAttempted = $billingEnabled && ($eventType === null || $billingRelevant);
        $partnersAttempted = $partnersEnabled && ($eventType === null || $partnersRelevant);

        $billingResult = $billingAttempted
            ? $this->billingClient->processWebhook($payload, $signature)
            : null;
        $partnersResult = $partnersAttempted
            ? $this->partnersClient->processWebhook($payload, $signature)
            : null;

        $billingFailure = $this->internalWebhookFailure(
            $billingResult,
            $billingAttempted,
            'billing_api_unavailable',
            __('Billing API temporarily unavailable. Please retry in a few seconds.'),
        );
        $partnersFailure = $this->internalWebhookFailure(
            $partnersResult,
            $partnersAttempted,
            'partners_api_unavailable',
            __('Partner API temporarily unavailable. Please retry in a few seconds.'),
        );

        $billingSuccess = $billingAttempted && $billingFailure === null;
        $partnersSuccess = $partnersAttempted && $partnersFailure === null;
        $allSkippedAsIrrelevant = !$billingAttempted && !$partnersAttempted;

        if ($billingSuccess) {
            $this->restoreAfterPayment($payload);
        }

        if (!$billingSuccess && !$partnersSuccess && !$allSkippedAsIrrelevant) {
            $failureCodes = array_column(array_filter([$billingFailure, $partnersFailure]), 'code');
            $signatureRejected = array_diff($failureCodes, ['invalid_signature', 'missing_signature']) === [];

            return response()->json([
                'status' => 'error',
                'event_type' => $eventType,
                'billing_error' => $billingFailure,
                'partners_error' => $partnersFailure,
            ], $signatureRejected ? 400 : 503);
        }

        if ($billingFailure !== null || $partnersFailure !== null) {
            logger()->warning('Stripe webhook partially processed', [
                'event_type' => $eventType,
                'billing_failure' => $billingFailure,
                'partners_failure' => $partnersFailure,
            ]);

            return response()->json([
                'status' => 'partial',
                'event_type' => $eventType,
                'billing_status' => $billingSuccess ? (is_array($billingResult) ? ($billingResult['status'] ?? 'ok') : 'ok') : 'failed',
                'partners_status' => $partnersSuccess ? (is_array($partnersResult) ? ($partnersResult['status'] ?? 'ok') : 'ok') : 'failed',
                'billing_error' => $billingFailure,
                'partners_error' => $partnersFailure,
            ], 202);
        }

        return response()->json([
            'status' => 'ok',
            'event_type' => $eventType,
            'billing_status' => $billingAttempted
                ? (is_array($billingResult) ? ($billingResult['status'] ?? 'ok') : 'ok')
                : 'skipped_irrelevant',
            'partners_status' => $partnersAttempted
                ? (is_array($partnersResult) ? ($partnersResult['status'] ?? 'ok') : 'ok')
                : 'skipped_irrelevant',
        ]);
    }

    public function confirmCheckout(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'session_id' => 'required|string|max:191',
        ]);

        if (!$this->billingClient->enabled()) {
            return $this->billingUnavailable('billing_api_disabled');
        }

        $result = $this->billingClient->confirmCheckout([
            'user_id' => $request->user()->id,
            'session_id' => $validated['session_id'],
        ], (int) $request->user()->id);

        if (is_array($result) && isset($result['_status'])) {
            return response()->json([
                'error' => $this->billingErrorMessage($result),
            ], (int) $result['_status']);
        }

        if (is_array($result) && !empty($result['status'])) {
            return response()->json(['status' => $result['status']]);
        }

        return $this->billingUnavailable();
    }

    private function billingUnavailable(string $error = 'billing_api_unavailable'): JsonResponse
    {
        $message = $error === 'billing_api_disabled'
            ? __('Billing API is disabled.')
            : __('Billing API temporarily unavailable. Please retry in a few seconds.');

        return response()->json([
            'error' => $error,
            'message' => $message,
        ], 503);
    }

    /**
     * @param array<string, mixed> $tosSnapshot
     * @param list<string> $condition
     * @return array<string, array<int, mixed>>
     */
    private function orderConsentRules(array $tosSnapshot, array $condition = []): array
    {
        return [
            'terms_acknowledged' => [...$condition, 'required', 'accepted'],
            'terms_version' => [...$condition, 'required', Rule::in([$tosSnapshot['version']])],
            'withdrawal_waiver_acknowledged' => [...$condition, 'required', 'accepted'],
        ];
    }

    /**
     * @return array<string, string>
     */
    private function orderConsentMessages(): array
    {
        return ['terms_version.*' => __('The terms have changed. Please reload the page and agree to the current version.')];
    }

    /**
     * @param array<string, mixed> $tosSnapshot
     * @param array<string, mixed> $order
     */
    private function recordOrderConsent(Request $request, string $source, array $tosSnapshot, array $order): void
    {
        $userId = (int) $request->user()->id;

        $this->complianceAudit->record(
            'checkout_terms_acknowledged',
            request: $request,
            userId: $userId,
            actorUserId: $userId,
            source: $source,
            metadata: [
                ...$order,
                'tos_version' => $tosSnapshot['version'] ?? null,
                'tos_url' => $tosSnapshot['url'] ?? null,
                'tos_content_hash' => $tosSnapshot['content_hash'] ?? null,
                'withdrawal_waiver_acknowledged' => true,
            ]
        );
        $this->complianceAudit->recordAgreementAcceptance(
            user: $request->user(),
            agreementType: 'agb',
            request: $request,
            actorUserId: $userId,
            source: $source,
        );
    }

    /**
     * Only texts of our own. The service answers in English and names Stripe, so its text never reaches the customer.
     *
     * @param array<string,mixed> $result
     */
    private function billingErrorMessage(array $result): string
    {
        return match (data_get($result, 'error.code')) {
            'open_payment_exists' => __('There is still an open payment for your previous subscription. Please settle it first under “Payment & invoices”.'),
            'subscription_already_running' => __('A subscription is already running for your account. You can see it under “Payment & invoices”. If your plan is missing here, please contact support.'),
            'payment_declined' => __('The payment was declined, your plan stays as it is. Please check your payment method under “Payment & invoices”.'),
            'order_consent_required' => __('Please agree to the terms and confirm the note on withdrawal to start checkout.'),
            'subscription_already_ends' => __('Your contract ends before a smaller plan could start. Take back the cancellation first.'),
            'subscription_change_already_scheduled' => __('This plan change is already scheduled for the next renewal.'),
            'no_subscription_change' => __('Choose a different agency hub count to update the current plan.'),
            default => (int) ($result['_status'] ?? 0) >= 500
                ? __('Billing API temporarily unavailable. Please retry in a few seconds.')
                : __('That did not work. Please reload this page and try again.'),
        };
    }

    /**
     * Runs after the answer to Stripe, because opening domains waits for Cloudflare.
     */
    private function restoreAfterPayment(string $payload): void
    {
        $customerId = data_get(json_decode($payload, true), 'data.object.customer');
        if (!is_string($customerId) || $customerId === '') {
            return;
        }

        app()->terminating(static function () use ($customerId): void {
            try {
                app(AccountLifecycleService::class)->restoreAfterPayment($customerId);
            } catch (\Throwable $exception) {
                report($exception);
            }
        });
    }

    private function parseStripeEventType(string $payload): ?string
    {
        if ($payload === '') {
            return null;
        }

        try {
            $decoded = json_decode($payload, true, 512, JSON_THROW_ON_ERROR);
        } catch (\Throwable) {
            return null;
        }

        $eventType = is_array($decoded) ? data_get($decoded, 'type') : null;
        return is_string($eventType) && $eventType !== '' ? $eventType : null;
    }

    private function isBillingWebhookEvent(?string $eventType): bool
    {
        if (!$eventType) {
            return true;
        }

        if (
            str_starts_with($eventType, 'checkout.session.')
            || str_starts_with($eventType, 'invoice.')
            || str_starts_with($eventType, 'customer.subscription.')
            || str_starts_with($eventType, 'charge.')
        ) {
            return true;
        }

        return false;
    }

    private function isPartnerWebhookEvent(?string $eventType): bool
    {
        if (!$eventType) {
            return true;
        }

        return in_array($eventType, [
            'account.updated',
            'transfer.created',
            'transfer.reversed',
        ], true);
    }

    /**
     * @param array<string,mixed>|null $result
     * @return array<string,mixed>|null
     */
    private function internalWebhookFailure(?array $result, bool $attempted, string $defaultCode, string $defaultMessage): ?array
    {
        if (!$attempted) {
            return null;
        }

        if ($result === null) {
            return [
                'code' => $defaultCode,
                'message' => $defaultMessage,
                'status' => 503,
            ];
        }

        if (!isset($result['_status'])) {
            return null;
        }

        $status = (int) $result['_status'];
        $errorMessage = data_get($result, 'error.message')
            ?? data_get($result, 'error')
            ?? data_get($result, 'message')
            ?? $defaultMessage;

        return [
            'code' => is_string(data_get($result, 'error.code')) ? data_get($result, 'error.code') : $defaultCode,
            'message' => is_string($errorMessage) ? $errorMessage : $defaultMessage,
            'status' => $status > 0 ? $status : 500,
        ];
    }
}
