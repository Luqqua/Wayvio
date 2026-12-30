<?php

namespace App\Services\Contract;

use App\Models\User;
use App\Services\Billing\BillingClient;
use App\Services\Billing\BillingOutboxSender;
use App\Services\Compliance\ComplianceAuditService;
use App\Support\EmailLocaleResolver;
use Closure;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Modules\Billing\Models\BillingNotificationOutbox;
use Modules\Tiers\Models\Tier;
use Throwable;

/**
 * Takes in a declaration about a contract. It is stored before anything else happens, so it counts as received
 * even if the mail server or Stripe is down.
 */
class ContractDeclarations
{
    /** What a guest has sent, until its account is found. If there is none, it goes to support as it is. */
    public const UNASSIGNED = 'contract_unassigned_support';

    /** A declaration without a login about a plan that support has set by hand. The website cannot end it. */
    public const INDIVIDUAL = 'contract_individual_support';

    /** Reminds the account of a cancellation that was sent without a login, in case the first mail was missed. */
    public const REMINDER = 'cancellation_reminder';

    private const REMINDER_DAYS = 3;

    /** The command for the outbox takes over after this time, if the request ended before the mails were out. */
    private const TAKEOVER_MINUTES = 5;

    /** Anyone who knows an address can send declarations for it, so its mailbox gets only one that changes nothing. */
    private const UNCHANGED_MAILS_PER_DAY = 1;

    public function __construct(
        private readonly BillingOutboxSender $sender,
        private readonly BillingClient $billing,
        private readonly ComplianceAuditService $complianceAudit,
    ) {}

    /**
     * @param string $token names the opened form, so that a double click sends one declaration
     * @param array{name: string, email: string} $declaration
     */
    public function withdraw(User $user, string $token, array $declaration): void
    {
        if ($this->find((int) $user->id, ContractDeclaration::WITHDRAWAL, $token) !== null) {
            return;
        }

        $mails = $this->store($user, ContractDeclaration::WITHDRAWAL, $token, $this->received($declaration, isGuest: false));
        $this->afterResponse(fn () => $this->deliver($user, $mails, hasChanged: false));
    }

    /**
     * Schedules the end at Stripe right away: the end of the paid month, or of the one that is paid for on the wanted
     * day. For an extraordinary cancellation this is the latest end: support checks if the contract ends earlier, and no
     * further month is charged while that takes time.
     *
     * @param array{name: string, email: string, type: string, reason?: ?string, end_on?: string} $declaration
     */
    public function cancel(User $user, string $token, array $declaration): void
    {
        if ($this->find((int) $user->id, ContractDeclaration::TERMINATION, $token) !== null) {
            return;
        }

        $mails = $this->store($user, ContractDeclaration::TERMINATION, $token, $this->received($declaration, isGuest: false));
        [$mails, $hasChanged] = $this->scheduleEnd($user, $token, $mails);
        $this->afterResponse(fn () => $this->deliver($user, $mails, $hasChanged));
    }

    /**
     * Nobody looks for the account before the response, so nothing in it can tell whether there is one.
     *
     * @param array{name: string, email: string, type?: string, reason?: ?string, end_on?: string} $declaration
     * @return array<string, mixed> what the page shows to the guest
     */
    public function receiveFromGuest(string $kind, array $declaration): array
    {
        $payload = ['kind' => $kind, 'contract' => __('contract.unnamed'), ...$this->received($declaration, isGuest: true)];
        $row = $this->queue(0, ContractMail::supportEmail(), self::UNASSIGNED, (string) Str::uuid(), $payload);
        $this->afterResponse(fn () => $this->assign($row));

        return $payload;
    }

    /**
     * Gives the declaration of a guest to the account with this address, which then gets the same mails as with a login.
     *
     * @return BillingOutboxSender::*|null null if someone else is already at it
     */
    public function assign(BillingNotificationOutbox $row): ?string
    {
        try {
            $user = CustomerIdentity::byEmail($row->payload['email']);

            return $user === null ? $this->sender->send($row) : $this->assignTo($user, $row);
        } catch (Throwable $exception) {
            report($exception);
            $row->increment('attempt_count');

            return $this->sender->noteFailure($row, $exception);
        }
    }

    /**
     * The receipt for the account, which carries everything about the declaration.
     */
    public function find(int $userId, string $kind, string $token): ?BillingNotificationOutbox
    {
        return BillingNotificationOutbox::query()
            ->where('user_id', $userId)
            ->where('dedupe_key', $this->dedupeKey($userId, "{$kind}_received", $token))
            ->first();
    }

    /**
     * Someone may have brought the end forward that the customer had chosen. Taking the cancellation back lifts both, so
     * the page and the mails name the first one.
     *
     * @return Carbon|null null if the last cancellation of this contract has not replaced another one
     */
    public static function replacedEnd(User $user, CustomerContract $contract): ?Carbon
    {
        $receipt = self::lastEffective($user, $contract)?->payload;
        if (! isset($receipt['first_ends_at']) || ($contract->isCancelled() && $contract->endsAt()?->equalTo($receipt['ends_at']) !== true)) {
            return null;
        }
        $replacedEnd = Carbon::parse($receipt['first_ends_at']);

        return $replacedEnd->isFuture() ? $replacedEnd : null;
    }

    /**
     * The receipt of the last cancellation that has set the end of this contract.
     */
    private static function lastEffective(User $user, CustomerContract $contract): ?BillingNotificationOutbox
    {
        return BillingNotificationOutbox::query()
            ->where('user_id', $user->id)
            ->where('template_key', ContractDeclaration::TERMINATION . '_received')
            ->latest('id')
            ->get()
            ->first(static fn (BillingNotificationOutbox $row): bool => $row->payload['stripe_subscription_id'] === $contract->stripeSubscriptionId()
                && ($row->payload['is_scheduled'] ?? false) && ! $row->payload['is_repeated']);
    }

    /**
     * @return BillingOutboxSender::SENT|null
     */
    private function assignTo(User $user, BillingNotificationOutbox $row): ?string
    {
        $kind = $row->payload['kind'];
        $token = Str::afterLast($row->dedupe_key, '|');
        $contract = CustomerContract::of($user);
        $hasContract = $contract->allows($kind);
        $declaration = [
            ...Arr::except($row->payload, ['kind', 'contract']),
            'locale' => EmailLocaleResolver::resolve($user->locale, $user->last_login_locale, $row->payload['locale']),
        ];

        $mails = DB::transaction(fn (): array => match (true) {
            BillingNotificationOutbox::query()->whereKey($row->id)->delete() === 0 => [],
            $hasContract => $this->store($user, $kind, $token, $declaration),
            default => $this->storeWithoutContract($user, $kind, $token, $declaration, $contract),
        });
        if ($mails === []) {
            return null;
        }

        [$mails, $hasChanged] = $hasContract && $kind === ContractDeclaration::TERMINATION
            ? $this->scheduleEnd($user, $token, $mails)
            : [$mails, false];
        $this->deliver($user, $mails, $hasChanged);

        return BillingOutboxSender::SENT;
    }

    /**
     * @param array<string, BillingNotificationOutbox> $mails
     * @return array{0: array<string, BillingNotificationOutbox>, 1: bool} the mails that are still needed, and whether this declaration set the end
     */
    private function scheduleEnd(User $user, string $token, array $mails): array
    {
        $contract = CustomerContract::of($user);
        $wantedDay = $mails['receipt']->payload['end_on'] ?? null;
        $result = ! $contract->canEndEarlier() || ! $this->billing->enabled() ? null : $this->billing->changeSubscription([
            'user_id' => $user->id,
            'user_email' => $user->email,
            'tier_id' => Tier::query()->where('slug', config('tiers.default_free_slug', 'free'))->value('id'),
            'cancel_on' => $wantedDay,
            'idempotency_key' => $token,
        ], (int) $user->id);
        $status = $result['status'] ?? null;
        $hasChanged = $status === 'subscription_cancel_scheduled';
        $isScheduled = $hasChanged || $status === 'subscription_cancel_unchanged' || ! $contract->canEndEarlier($wantedDay);
        $endsAt = $result['effective_at'] ?? ($isScheduled ? $contract->endsAt() : $this->endWithoutStripe($contract, $wantedDay))?->toIso8601String();
        $previousEndsAt = $hasChanged ? $result['previous_end_at'] ?? null : null;
        $renewals = $contract->canEndEarlier() ? $result['renewals'] ?? null : [];

        $outcome = [
            'ends_at' => $endsAt,
            'is_scheduled' => $isScheduled,
            'is_repeated' => $isScheduled && ! $hasChanged,
            'previous_ends_at' => $previousEndsAt,
            'first_ends_at' => $previousEndsAt === null ? null : self::replacedEnd($user, $contract)?->toIso8601String() ?? $previousEndsAt,
            // While a payment is open, Stripe may still charge it.
            'renewals' => $contract->hasOpenPayment() || ! $contract->hasPaidPlan() ? null : $renewals,
            'renewal_cents' => $contract->renewalCents(),
        ];
        foreach ($mails as $mail) {
            $mail->update(['payload' => [...$mail->payload, ...$outcome]]);
        }

        if ($isScheduled) {
            if ($mails['receipt']->payload['type'] === 'ordinary') {
                $mails['support']->delete();
                unset($mails['support']);
            }
            // The receipt says the same as the usual mail about a cancellation. A booked smaller plan needs a renewal to start.
            $this->dropPending($user, ['cancellation_scheduled', ...($renewals === [] ? ['plan_downgrade_scheduled'] : [])]);
        }
        if ($hasChanged) {
            $this->planReminder($user, $mails['receipt']->payload);
            // Whoever wants another end takes the cancellation back first. That it goes on without an end is no longer true.
            $this->skip($this->pending($user, ['cancellation_reverted']));
        }

        return [$mails, $hasChanged];
    }

    /**
     * Without an answer from Stripe only the end of the month that is paid for is certain.
     */
    private function endWithoutStripe(CustomerContract $contract, ?string $wantedDay): ?DateTimeInterface
    {
        $paidUntil = $contract->paidUntil();

        return $paidUntil !== null && ($wantedDay === null || $wantedDay <= inDisplayTimezone($paidUntil)->toDateString()) ? $paidUntil : null;
    }

    /**
     * Whether it is still needed is checked when it is due, see BillingOutboxSender.
     *
     * @param array<string, mixed> $receipt
     */
    private function planReminder(User $user, array $receipt): void
    {
        $this->dropPending($user, [self::REMINDER]);

        $remindAt = Carbon::parse($receipt['ends_at'])->subDays(self::REMINDER_DAYS);
        if ($receipt['is_guest'] && $receipt['has_paid_plan'] && $remindAt->isFuture()) {
            BillingNotificationOutbox::query()->firstOrCreate(
                ['dedupe_key' => $this->dedupeKey((int) $user->id, self::REMINDER, $receipt['ends_at'])],
                [
                    'user_id' => $user->id,
                    'email' => $user->email,
                    'template_key' => self::REMINDER,
                    'source_event_type' => 'contract_page',
                    'payload' => Arr::only($receipt, ['ends_at', 'locale']),
                    'status' => 'pending',
                    'scheduled_for' => $remindAt,
                ],
            );
        }
    }

    /**
     * @param list<string> $templateKeys
     */
    private function dropPending(User $user, array $templateKeys): void
    {
        $this->pending($user, $templateKeys)->delete();
    }

    /**
     * @param list<string> $templateKeys
     */
    private function pending(User $user, array $templateKeys): Builder
    {
        return BillingNotificationOutbox::query()
            ->where('user_id', $user->id)
            ->whereIn('template_key', $templateKeys)
            ->where('status', 'pending');
    }

    /**
     * The mail does not go out, the row stays for support.
     */
    private function skip(Builder $mails): void
    {
        $mails->update(['status' => 'skipped', 'scheduled_for' => null]);
    }

    /**
     * @param array<string, mixed> $declaration
     * @return array<string, mixed>
     */
    private function received(array $declaration, bool $isGuest): array
    {
        return [
            ...$declaration,
            'locale' => app()->getLocale(),
            'received_at' => now()->toIso8601String(),
            'is_guest' => $isGuest,
        ];
    }

    /**
     * The account always gets the receipt. An address that a signed-in customer typed instead gets a copy, without the
     * customer number.
     *
     * @param array<string, mixed> $declaration
     * @return array<string, BillingNotificationOutbox> "receipt", "support" and maybe "copy"
     */
    private function store(User $user, string $kind, string $token, array $declaration): array
    {
        $contract = CustomerContract::of($user);
        $payload = [
            ...$declaration,
            'contract' => $contract->describedFor($kind, $declaration['locale']),
            'account' => (int) $user->id,
            'plan' => $contract->planName(),
            'plan_slug' => $contract->planSlug(),
            'has_paid_plan' => $contract->hasPaidPlan(),
            'hubs' => $contract->hubCount(),
            'bought_at' => $contract->boughtAt()?->toIso8601String(),
            'upgraded_at' => $contract->upgradedAt()?->toIso8601String(),
            'stripe_customer_id' => $contract->stripeCustomerId(),
            'stripe_subscription_id' => $contract->stripeSubscriptionId(),
        ];
        $withNumber = [...$payload, 'customer_number' => CustomerNumber::of((int) $user->id)];
        $needsCopy = ! $payload['is_guest'] && strcasecmp($payload['email'], $user->email) !== 0;

        $mails = DB::transaction(fn (): array => array_filter([
            'receipt' => $this->queue((int) $user->id, $user->email, "{$kind}_received", $token, $withNumber),
            'support' => $this->queue((int) $user->id, ContractMail::supportEmail(), "{$kind}_received_support", $token, $withNumber),
            'copy' => $needsCopy ? $this->queue((int) $user->id, $payload['email'], "{$kind}_received", "{$token}|copy", $payload) : null,
        ]));

        $this->complianceAudit->record(
            "contract_{$kind}_received",
            userId: (int) $user->id,
            actorUserId: $payload['is_guest'] ? null : (int) $user->id,
            source: 'contract_page',
            metadata: ['outbox_id' => $mails['receipt']->id, 'plan' => $payload['plan'], 'stripe_subscription_id' => $payload['stripe_subscription_id']],
        );

        return $mails;
    }

    /**
     * There is nothing to end here, the account reads that in a mail. A plan that was agreed by e-mail runs on until
     * support ends it, so support has to know too. The admin lists it under
     * "Contract Cases" until support sets it to done there.
     *
     * @param array<string, mixed> $declaration
     * @return array<string, BillingNotificationOutbox> "notice" and maybe "support"
     */
    private function storeWithoutContract(User $user, string $kind, string $token, array $declaration, CustomerContract $contract): array
    {
        $payload = [...$declaration, 'kind' => $kind, 'is_individual' => $contract->isIndividual()];

        return array_filter([
            'notice' => $this->queue((int) $user->id, $user->email, 'contract_missing', $token, $payload),
            'support' => $contract->isIndividual() ? $this->queue((int) $user->id, ContractMail::supportEmail(), self::INDIVIDUAL, $token, [
                ...$payload,
                'account' => (int) $user->id,
                'plan' => $contract->planName(),
                'customer_number' => CustomerNumber::of((int) $user->id),
            ]) : null,
        ]);
    }

    /**
     * What has changed nothing is stored all the same, and support finds it under "Contract Cases". What support has to do
     * by hand counts on its own, so that a repeated cancellation of the same day does not hide it.
     *
     * @param non-empty-array<string, BillingNotificationOutbox> $mails
     */
    private function deliver(User $user, array $mails, bool $hasChanged): void
    {
        $first = reset($mails);
        $limit = implode('|', [
            'contract-mails', $user->id, $first->payload['stripe_subscription_id'] ?? '', $first->template_key, $first->payload['type'] ?? '',
            $first->payload['is_guest'] ? 'guest' : 'login', ($first->payload['is_scheduled'] ?? true) ? '' : 'by-hand',
        ]);
        if (! $hasChanged && ! RateLimiter::attempt($limit, self::UNCHANGED_MAILS_PER_DAY, static fn (): bool => true, 86400)) {
            $this->skip(BillingNotificationOutbox::query()->whereKey(array_column($mails, 'id'))->where('status', 'pending'));

            return;
        }

        foreach ($mails as $mail) {
            try {
                $this->sender->send($mail);
            } catch (Throwable $exception) {
                report($exception);
            }
        }
    }

    /**
     * The form may stand on a custom domain, the links of the mails lead to the Wayvio address.
     */
    private function afterResponse(Closure $work): void
    {
        app()->terminating(static function () use ($work): void {
            try {
                URL::forceRootUrl(rtrim(wayvioAppUrl(), '/'));
                $work();
            } catch (Throwable $exception) {
                report($exception);
            }
        });
    }

    /**
     * @param array<string, mixed> $payload
     */
    private function queue(int $userId, string $email, string $templateKey, string $token, array $payload): BillingNotificationOutbox
    {
        return BillingNotificationOutbox::query()->create([
            'user_id' => $userId,
            'email' => $email,
            'template_key' => $templateKey,
            'dedupe_key' => $this->dedupeKey($userId, $templateKey, $token),
            'source_event_type' => 'contract_page',
            'payload' => $payload,
            'status' => 'pending',
            'scheduled_for' => now()->addMinutes(self::TAKEOVER_MINUTES),
        ]);
    }

    private function dedupeKey(int $userId, string $templateKey, string $token): string
    {
        return "{$templateKey}|{$userId}|{$token}";
    }
}
