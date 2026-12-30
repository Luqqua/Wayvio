<?php

namespace App\Services\Contract;

use App\Models\User;
use App\Services\Billing\BillingClient;
use App\Services\Compliance\ComplianceAuditService;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

/**
 * Takes back a cancellation with the link from a mail to the account, without a login. The link can do nothing else, and
 * it ends with the contract. It never goes to another address and never stands on a page.
 */
class CancellationTakeBack
{
    public function __construct(
        private readonly BillingClient $billing,
        private readonly ComplianceAuditService $complianceAudit,
    ) {}

    /**
     * @return string|null null if there is nothing to take back
     */
    public static function url(User $user): ?string
    {
        $contract = CustomerContract::of($user);
        if (! $contract->canBeTakenBack()) {
            return null;
        }

        return wayvioAppUrl(URL::temporarySignedRoute('contract.take-back', $contract->endsAt(), [
            'account' => $user->id,
            'key' => self::key($user, $contract),
        ], absolute: false));
    }

    /**
     * A new contract or a new address of the account ends the links from before.
     */
    public static function fits(string $key, User $user, CustomerContract $contract): bool
    {
        return hash_equals(self::key($user, $contract), $key);
    }

    /**
     * What happens if the cancellation is taken back, worded the same behind the link and on the subscription page.
     *
     * @return list<string>
     */
    public static function consequences(User $user, CustomerContract $contract): array
    {
        $replacedEnd = ContractDeclarations::replacedEnd($user, $contract);

        return array_values(array_filter([
            trim(__('contract.take_back.text', ['date' => displayDate($contract->endsAt())]) . ' ' . self::nextCharge($contract)),
            $replacedEnd === null ? null : __('contract.take_back.replaced_end', ['date' => displayDate($replacedEnd)]),
        ]));
    }

    public static function nextCharge(CustomerContract $contract): ?string
    {
        return $contract->paidUntil() === null || ! $contract->hasPaidPlan() ? null : __('contract.take_back.next_charge', [
            'date' => displayDate($contract->paidUntil()),
            'price' => displayPrice($contract->renewalCents()),
        ]);
    }

    /**
     * @return bool whether the contract runs on now, also if someone else has just taken the cancellation back
     */
    public function takeBack(User $user, CustomerContract $contract): bool
    {
        $result = ! $this->billing->enabled() ? null : $this->billing->changeSubscription([
            'user_id' => $user->id,
            'user_email' => $user->email,
            'tier_id' => $contract->tierId(),
            'take_back' => true,
            'idempotency_key' => (string) Str::uuid(),
        ], (int) $user->id);
        if (($result['status'] ?? null) !== 'subscription_change_reverted') {
            return ! CustomerContract::of($user)->isCancelled();
        }

        $this->complianceAudit->record(
            'contract_termination_taken_back',
            userId: (int) $user->id,
            source: 'mail_link',
            metadata: ['stripe_subscription_id' => $contract->stripeSubscriptionId()],
        );

        return true;
    }

    private static function key(User $user, CustomerContract $contract): string
    {
        return substr(hash('sha256', mb_strtolower($user->email) . '|' . $contract->stripeSubscriptionId()), 0, 20);
    }
}
