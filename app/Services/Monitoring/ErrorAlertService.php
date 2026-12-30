<?php

namespace App\Services\Monitoring;

use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Throwable;

class ErrorAlertService
{
    private const REPEAT_WINDOW_SECONDS = 3600;

    private const SUPPRESSED_COUNT_TTL_SECONDS = 604800;

    private const MAX_ALERTS_PER_WINDOW = 20;

    /**
     * Mails the configured address about a reported exception, at most once per
     * window for the same error. Never throws, because it runs inside the
     * exception handler.
     */
    public function notify(Throwable $exception): void
    {
        $recipient = trim((string) config('mail.error_alert_address'));
        if ($recipient === '' || $this->runningAsRoot()) {
            return;
        }

        try {
            $fingerprint = $this->fingerprint($exception);
            $countKey = "error_alert:count:{$fingerprint}";

            if (! Cache::add("error_alert:lock:{$fingerprint}", true, self::REPEAT_WINDOW_SECONDS)) {
                Cache::add($countKey, 0, self::SUPPRESSED_COUNT_TTL_SECONDS);
                Cache::increment($countKey);

                return;
            }

            Cache::add('error_alert:sent', 0, self::REPEAT_WINDOW_SECONDS);
            if (Cache::increment('error_alert:sent') > self::MAX_ALERTS_PER_WINDOW) {
                return;
            }

            $message = $this->safeMessage($exception);
            $subject = '[' . config('app.name') . '] Serverfehler: ' . Str::limit(preg_replace('/\s+/', ' ', $message), 80);
            $body = $this->body($exception, $message, (int) Cache::pull($countKey, 0));

            Mail::raw($body, function ($mail) use ($recipient, $subject): void {
                $mail->to($recipient)->subject($subject);
            });
        } catch (Throwable $alertFailure) {
            Log::warning('Error alert could not be sent: ' . $alertFailure->getMessage());
        }
    }

    /**
     * The throttle uses the file cache, and root-owned cache directories break
     * throttled web routes for www-data (2026-06-04 /verify-email incident).
     */
    protected function runningAsRoot(): bool
    {
        return function_exists('posix_geteuid') && posix_geteuid() === 0;
    }

    private function fingerprint(Throwable $exception): string
    {
        $message = $exception instanceof QueryException ? $exception->getSql() : $exception->getMessage();

        return sha1(implode('|', [
            get_class($exception),
            $exception->getFile(),
            $exception->getLine(),
            preg_replace('/\d+/', 'N', $message),
        ]));
    }

    /**
     * Mail leaves the server, so SQL is sent without its bindings and email
     * addresses are removed from the message.
     */
    private function safeMessage(Throwable $exception): string
    {
        $message = $exception instanceof QueryException
            ? 'SQLSTATE ' . $exception->getCode() . ': ' . $exception->getSql()
            : $exception->getMessage();

        return Str::limit((string) preg_replace('/[^\s@\'"()<>]+@[^\s@\'"()<>]+/', '[E-Mail entfernt]', $message), 500);
    }

    private function body(Throwable $exception, string $message, int $suppressedCount): string
    {
        $lines = [
            'Zeit: ' . now()->toDateTimeString() . ' ' . config('app.timezone'),
            'Aufruf: ' . $this->requestSummary(),
            'Fehler: ' . get_class($exception),
            'Datei: ' . Str::after($exception->getFile(), base_path() . '/') . ':' . $exception->getLine(),
            'Meldung: ' . $message,
        ];

        if ($suppressedCount > 0) {
            $lines[] = "Seit der letzten E-Mail {$suppressedCount} weitere Male aufgetreten.";
        }

        $lines[] = '';
        $lines[] = 'Details: storage/logs/laravel.log';

        return implode("\n", $lines);
    }

    private function requestSummary(): string
    {
        if (app()->runningInConsole()) {
            return 'Konsole/Scheduler';
        }

        $request = request();

        return $request->method() . ' ' . $request->getHost() . '/' . ltrim($request->path(), '/');
    }
}
