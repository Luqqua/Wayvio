<?php

namespace App\Services\Contract;

use App\Models\User;
use Carbon\Carbon;
use DateTimeInterface;
use Illuminate\Support\Facades\DB;
use Modules\Tiers\Models\UserSubscription;
use Modules\Tiers\Services\SubscriptionManager;
use Modules\Tiers\Services\TierResolver;

/**
 * The paid contract of an account, read from the stored subscription. An admin without one has no contract.
 */
final class CustomerContract
{
    private const ENDED = ['canceled', 'incomplete_expired'];

    private function __construct(
        private readonly User $user,
        private readonly ?UserSubscription $subscription,
        private readonly bool $hasPaidPlan,
    ) {}

    public static function of(User $user): self
    {
        $subscription = app(SubscriptionManager::class)->getUserSubscriptionRecord($user);
        $resolver = app(TierResolver::class);
        $freeSlug = $resolver->normalizeSlug(config('tiers.default_free_slug', 'free'));

        return new self(
            $user,
            $subscription,
            $subscription?->tier !== null && $resolver->normalizeSlug($subscription->tier->slug) !== $freeSlug,
        );
    }

    /**
     * Something was bought on the website, even if it has ended by now: a withdrawal stays possible.
     */
    public function exists(): bool
    {
        return $this->stripeSubscriptionId() !== '';
    }

    /**
     * A plan agreed with a business by e-mail. It is not in Stripe and is cancelled by e-mail too.
     */
    public function isIndividual(): bool
    {
        return $this->hasPaidPlan && ! $this->exists();
    }

    /**
     * There is something left to cancel: a paid plan or a subscription that Stripe has not ended, for example after a failed payment.
     */
    public function isRunning(): bool
    {
        if (! $this->exists()) {
            return false;
        }

        if (! in_array($this->subscription->stripe_status, self::ENDED, true)) {
            return true;
        }

        return $this->hasPaidPlan && ($this->subscription->expires_at === null || $this->paidUntil() !== null);
    }

    /**
     * Whether there is something to withdraw from or to cancel.
     */
    public function allows(string $kind): bool
    {
        return $kind === ContractDeclaration::WITHDRAWAL ? $this->exists() : $this->isRunning();
    }

    public function isCancelled(): bool
    {
        return (bool) $this->subscription?->cancel_at_period_end;
    }

    /**
     * After a downgrade for an open payment there is no plan left to go back to.
     */
    public function canBeTakenBack(): bool
    {
        return $this->exists() && $this->hasPaidPlan && $this->isCancelled() && $this->endsAt() !== null;
    }

    /**
     * An open payment has put the account on Free. Once it is in, the plan is back and can be kept.
     */
    public function waitsForPayment(): bool
    {
        return ! $this->hasPaidPlan && $this->hasOpenPayment() && $this->endsAt() !== null;
    }

    /**
     * The end of the month that is paid for, or null if it lies in the past. The next charge is on this day, unless the
     * contract ends then.
     */
    public function paidUntil(): ?Carbon
    {
        return $this->inFuture($this->subscription?->expires_at);
    }

    /**
     * When a cancelled contract ends, which can be months after the end of the month that is paid for. Without a
     * cancellation the next possible end.
     */
    public function endsAt(): ?Carbon
    {
        return ($this->isCancelled() ? $this->inFuture($this->subscription->cancel_at) : null) ?? $this->paidUntil();
    }

    /**
     * Whether an ordinary cancellation from this day on, or as soon as possible, can still change the end. It never makes
     * the contract longer.
     *
     * @param string|null $day as Y-m-d
     */
    public function canEndEarlier(?string $day = null): bool
    {
        $endsAt = $this->endsAt();
        if (! $this->isCancelled() || $endsAt === null) {
            return true;
        }

        return $this->paidUntil()?->equalTo($endsAt) !== true && ($day === null || $day < inDisplayTimezone($endsAt)->toDateString());
    }

    public function planName(): string
    {
        return (string) ($this->subscription?->tier?->name ?? 'Free');
    }

    /**
     * Something is left to use until the end. After a downgrade for an open payment there is not, the contract runs on.
     */
    public function hasPaidPlan(): bool
    {
        return $this->hasPaidPlan;
    }

    public function hasOpenPayment(): bool
    {
        return (bool) $this->subscription?->hasOpenPayment();
    }

    /**
     * The name for the customer. After a downgrade for an open payment the bought plan is not known any more.
     */
    public function label(?string $locale = null): string
    {
        return $this->hasPaidPlan ? "Wayvio {$this->planName()}" : __('contract.unnamed', [], $locale);
    }

    /**
     * The contract as a declaration names it: a cancellation with the account, a withdrawal with the order.
     */
    public function describedFor(string $kind, ?string $locale = null): string
    {
        $contract = $this->label($locale);
        if ($kind === ContractDeclaration::TERMINATION) {
            return __('contract.termination.contract', ['contract' => $contract, 'account' => $this->user->email], $locale);
        }

        $boughtAt = $this->boughtAt();
        $upgradedAt = $this->upgradedAt();

        return match (true) {
            $boughtAt === null => $contract,
            $upgradedAt === null => __('contract.withdrawal.ordered', ['contract' => $contract, 'date' => displayDate($boughtAt, $locale)], $locale),
            default => __('contract.withdrawal.upgraded', ['contract' => $contract, 'date' => displayDate($boughtAt, $locale), 'upgrade' => displayDate($upgradedAt, $locale)], $locale),
        };
    }

    public function tierId(): int
    {
        return (int) $this->subscription?->tier_id;
    }

    public function planSlug(): string
    {
        return app(TierResolver::class)->normalizeSlug($this->subscription?->tier?->slug);
    }

    /**
     * The plan that starts with the next renewal, or null if nothing changes then.
     */
    public function nextPlanName(): ?string
    {
        if ($this->subscription?->pending_tier_id === null && $this->subscription?->pending_hub_slots_included === null) {
            return null;
        }

        $plan = (string) ($this->subscription->pendingTier?->name ?? $this->planName());

        return $this->nextPlanSlug() === 'agency' ? __('contract.order.plan_with_hubs', ['plan' => $plan, 'hubs' => $this->nextHubCount()]) : $plan;
    }

    /**
     * What the next renewal costs. A smaller plan that is booked for then counts already.
     */
    public function renewalCents(): int
    {
        return PlanOffer::monthlyCents($this->nextPlanSlug(), $this->nextHubCount());
    }

    public function hubCount(): int
    {
        return max(1, (int) $this->subscription?->hub_slots_included + (int) $this->subscription?->hub_slots_addon);
    }

    public function boughtAt(): ?Carbon
    {
        return $this->loggedAt('subscription_started');
    }

    public function upgradedAt(): ?Carbon
    {
        return $this->loggedAt('subscription_upgraded');
    }

    public function stripeCustomerId(): string
    {
        return trim((string) $this->subscription?->stripe_customer_id);
    }

    public function stripeSubscriptionId(): string
    {
        return trim((string) $this->subscription?->stripe_subscription_id);
    }

    private function nextPlanSlug(): string
    {
        return app(TierResolver::class)->normalizeSlug($this->subscription?->pendingTier?->slug ?? $this->subscription?->tier?->slug);
    }

    private function nextHubCount(): int
    {
        return max(1, (int) ($this->subscription?->pending_hub_slots_included ?? $this->hubCount()));
    }

    private function inFuture(DateTimeInterface|string|null $date): ?Carbon
    {
        $date = $date === null ? null : Carbon::parse($date);

        return $date?->isFuture() ? $date : null;
    }

    private function loggedAt(string $event): ?Carbon
    {
        if ($this->stripeSubscriptionId() === '') {
            return null;
        }

        $loggedAt = DB::table('compliance_audit_log')
            ->where('user_id', $this->user->id)
            ->where('event_type', $event)
            ->where('metadata->stripe_subscription_id', $this->stripeSubscriptionId())
            ->max('created_at');

        return $loggedAt === null ? null : Carbon::parse($loggedAt);
    }
}
