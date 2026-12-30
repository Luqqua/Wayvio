<?php

namespace App\Console\Commands;

use App\Services\Billing\BillingOutboxSender;
use App\Services\Contract\ContractDeclarations;
use App\Services\Observability\JobRunLogger;
use Illuminate\Console\Command;
use Illuminate\Database\QueryException;
use Illuminate\Support\Carbon;
use Modules\Billing\Models\BillingNotificationOutbox;

class BillingSendNotificationsCommand extends Command
{
    protected $signature = 'billing:send-notifications {--limit=}';
    protected $description = 'Send queued billing notification emails from the outbox table.';

    public function handle(BillingOutboxSender $sender, ContractDeclarations $declarations, JobRunLogger $runLogger): int
    {
        $startedAt = now();
        if (!config('billing.notifications.enabled', true)) {
            $this->info('Billing notification emails are disabled by config.');
            return self::SUCCESS;
        }

        $maxAttempts = max(1, (int) config('billing.notifications.max_attempts', 5));
        $defaultLimit = max(1, (int) config('billing.notifications.batch_size', 100));
        $sendDelayMs = max(0, (int) config('billing.notifications.send_delay_ms', 0));
        $requestedLimit = $this->option('limit');
        $limit = $requestedLimit !== null && $requestedLimit !== ''
            ? max(1, (int) $requestedLimit)
            : $defaultLimit;

        $processed = 0;
        $sent = 0;
        $failed = 0;
        $discarded = 0;

        try {
            $rows = BillingNotificationOutbox::query()
                ->readyToSend()
                ->whereNull('sent_at')
                ->where('attempt_count', '<', $maxAttempts)
                ->where(function ($query): void {
                    $query->whereNull('scheduled_for')
                        ->orWhere('scheduled_for', '<=', Carbon::now());
                })
                ->orderByRaw("CASE WHEN status = 'pending' THEN 0 ELSE 1 END")
                ->orderBy('scheduled_for')
                ->orderBy('id')
                ->limit($limit)
                ->get();
        } catch (QueryException $e) {
            if ($this->looksLikeMissingOutboxTable($e)) {
                $this->warn('billing_notification_outbox table not found. Run migrations to enable billing emails.');
                return self::SUCCESS;
            }

            throw $e;
        }

        foreach ($rows as $row) {
            $result = $row->template_key === ContractDeclarations::UNASSIGNED ? $declarations->assign($row) : $sender->send($row);
            if ($result === null) {
                continue;
            }

            $processed++;
            $sent += (int) ($result === BillingOutboxSender::SENT);
            $failed += (int) ($result === BillingOutboxSender::FAILED);
            $discarded += (int) ($result === BillingOutboxSender::DISCARDED);

            if ($sendDelayMs > 0) {
                usleep($sendDelayMs * 1000);
            }
        }

        $this->info(sprintf(
            'Billing notifications processed=%d sent=%d failed=%d discarded=%d limit=%d delay_ms=%d',
            $processed,
            $sent,
            $failed,
            $discarded,
            $limit,
            $sendDelayMs,
        ));

        // Only record when something happened to avoid 1440 rows/day for idle runs.
        if ($processed > 0 || $failed > 0) {
            $runLogger->record(
                'billing:send-notifications',
                $startedAt,
                now(),
                $failed > 0 && $sent === 0 ? 'failed' : 'success',
                ['sent' => $sent, 'failed' => $failed, 'discarded' => $discarded],
                $processed,
            );
        }

        return self::SUCCESS;
    }

    private function looksLikeMissingOutboxTable(QueryException $e): bool
    {
        $message = strtolower((string) $e->getMessage());
        return str_contains($message, 'billing_notification_outbox')
            && (
                str_contains($message, 'no such table')
                || str_contains($message, 'doesn\'t exist')
                || str_contains($message, 'no existe')
            );
    }
}
