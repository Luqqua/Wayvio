<?php

namespace App\Services\Billing;

use App\Models\User;
use App\Notifications\BillingSubscriptionEventNotification;
use App\Services\Contract\CancellationTakeBack;
use App\Services\Contract\ContractDeclarations;
use App\Services\Contract\CustomerContract;
use App\Services\Contract\CustomerNumber;
use App\Services\Lifecycle\LifecycleAuditService;
use App\Support\EmailLocaleResolver;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Modules\Billing\Models\BillingNotificationOutbox;
use RuntimeException;
use Throwable;

/**
 * Sends one e-mail from the outbox and notes the result there, so that the next run of the command can try again.
 */
class BillingOutboxSender
{
    public const SENT = 'sent';
    public const FAILED = 'failed';
    public const DISCARDED = 'discarded';

    /** Minutes until the next attempt. Together about ten hours, so a mail server outage does not lose an e-mail. */
    private const RETRY_DELAYS = [5, 30, 120, 480];

    /** Mails about a cancellation, with a button to take it back. */
    private const WITH_TAKE_BACK = ['termination_received', 'cancellation_scheduled', ContractDeclarations::REMINDER];

    public function __construct(private readonly LifecycleAuditService $lifecycleAudit) {}

    /**
     * @return self::*|null the new status, or null if the e-mail is already taken or not needed any more
     */
    public function send(BillingNotificationOutbox $row): ?string
    {
        $claimed = BillingNotificationOutbox::query()
            ->where('id', $row->id)
            ->readyToSend()
            ->update([
                'status' => 'processing',
                'attempt_count' => DB::raw('attempt_count + 1'),
            ]);

        if ($claimed === 0) {
            return null;
        }

        $row->refresh();

        try {
            $payload = $row->payload ?? [];
            $user = User::query()->find($row->user_id);
            $payload['locale'] = trim((string) ($payload['locale'] ?? '')) ?: EmailLocaleResolver::resolve($user?->locale, $user?->last_login_locale);
            $takeBackUrl = $user !== null && in_array($row->template_key, self::WITH_TAKE_BACK, true) ? CancellationTakeBack::url($user) : null;
            if ($row->template_key === ContractDeclarations::REMINDER) {
                $contract = $takeBackUrl === null ? null : CustomerContract::of($user);
                if ($contract?->endsAt()?->equalTo($payload['ends_at']) !== true) {
                    $row->delete();

                    return null;
                }
                $row->email = $user->email;
                // A smaller plan may have started since the cancellation.
                $payload += ['contract' => $contract->label($payload['locale']), 'plan_slug' => $contract->planSlug()];
            }
            if ($user !== null && $row->template_key === 'cancellation_reverted') {
                $payload['replaced_ends_at'] = ContractDeclarations::replacedEnd($user, CustomerContract::of($user))?->toIso8601String();
            }

            // Only the address of the account gets these, no other address that someone typed in a form.
            if ($user !== null && strcasecmp((string) $row->email, $user->email) === 0) {
                $payload['customer_number'] = CustomerNumber::of((int) $user->id);
                $payload['take_back_url'] = $takeBackUrl;
            }

            // Mails to support are always in German, with the footer too.
            $locale = str_ends_with($row->template_key, '_support') ? 'de' : $payload['locale'];
            Notification::route('mail', $row->email)->notify(
                (new BillingSubscriptionEventNotification($row->template_key, $payload))->locale($locale)
            );
        } catch (Throwable $e) {
            return $this->noteFailure($row, $e);
        }

        $row->update(['status' => self::SENT, 'sent_at' => Carbon::now(), 'failed_at' => null, 'last_error' => null]);
        $this->lifecycleAudit->event((int) $row->user_id, 'email_sent', 'system', [
            'email_type' => $row->template_key,
            'outbox_id' => (int) $row->id,
            'sent_at' => $row->sent_at->toIso8601String(),
        ]);

        return self::SENT;
    }

    /**
     * Plans the next attempt after one that is already counted.
     *
     * @return self::FAILED|self::DISCARDED
     */
    public function noteFailure(BillingNotificationOutbox $row, Throwable $e): string
    {
        $attempts = (int) $row->attempt_count;
        $isLastAttempt = $attempts >= max(1, (int) config('billing.notifications.max_attempts', 5));

        $row->update([
            'status' => $isLastAttempt ? self::DISCARDED : self::FAILED,
            'scheduled_for' => Carbon::now()->addMinutes(self::RETRY_DELAYS[$attempts - 1] ?? max(self::RETRY_DELAYS)),
            'failed_at' => Carbon::now(),
            'last_error' => mb_substr($e->getMessage(), 0, 255),
        ]);

        if ($isLastAttempt) {
            report(new RuntimeException(sprintf(
                'Billing e-mail %s to user %d was given up after %d attempts: %s',
                $row->template_key,
                $row->user_id,
                $attempts,
                $e->getMessage()
            ), 0, $e));
        }

        return $row->status;
    }
}
