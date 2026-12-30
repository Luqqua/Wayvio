<?php

namespace App\Services\Contract;

use Carbon\Carbon;

/**
 * A declaration of a customer about the contract, worded the same on the page after sending it and in the mails.
 */
final class ContractDeclaration
{
    public const WITHDRAWAL = 'withdrawal';
    public const TERMINATION = 'termination';

    /**
     * @param array<string, mixed> $payload
     */
    public function __construct(
        private readonly string $kind,
        private readonly array $payload,
        private readonly ?string $locale = null,
    ) {}

    public function title(): string
    {
        return $this->text('received');
    }

    /**
     * When it was received, and the declaration itself.
     *
     * @return list<string>
     */
    public function paragraphs(): array
    {
        $receivedAt = Carbon::parse($this->value('received_at'));

        return [
            $this->text('received_text', [
                'date' => displayDate($receivedAt, $this->locale),
                'time' => inDisplayTimezone($receivedAt)->format(($this->locale ?? app()->getLocale()) === 'de' ? 'H:i' : 'H:i T'),
            ]),
            ...($this->kind === self::WITHDRAWAL ? [$this->text('statement')] : []),
        ];
    }

    /**
     * @return array<string, string>
     */
    public function rows(): array
    {
        $rows = array_filter([
            'contract' => $this->value('contract'),
            'customer_number' => $this->value('customer_number'),
            'name' => $this->value('name'),
            'email' => $this->value('email'),
        ]);
        if ($this->kind === self::TERMINATION) {
            $rows += array_filter([
                'type' => $this->text("types.{$this->value('type')}"),
                'reason' => $this->value('reason'),
                'end' => $this->date('end_on') ?: $this->text('when.earliest'),
                'contract_end' => $this->value('ends_at') === '' ? '' : $this->text("contract_end.{$this->value('type')}", ['date' => $this->date('ends_at')]),
                'last_charge' => self::lastCharge($this->payload['renewals'] ?? null, (int) $this->value('renewal_cents'), $this->locale) ?? '',
            ]);
        }

        return array_combine(
            array_map(fn (string $key): string => __("contract.labels.{$key}", [], $this->locale), array_keys($rows)),
            $rows,
        );
    }

    /**
     * What happens next. The page of a guest does not know the account, so everything about the contract comes by mail.
     */
    public function outcome(): string
    {
        if ($this->value('account') === '') {
            return implode(' ', array_filter([
                __("contract.guest.by_mail.{$this->kind}", ['email' => ContractMail::supportEmail()], $this->locale),
                $this->value('end_on') === '' ? '' : __('contract.guest.by_mail.chosen_date', [], $this->locale),
            ]));
        }

        if ($this->kind === self::WITHDRAWAL || $this->value('ends_at') === '') {
            return $this->text('reviewed');
        }

        $end = $this->value('type') === 'ordinary' && ! $this->hasPaidPlan() ? 'without_plan' : $this->value('type');

        return implode(' ', array_filter([
            $this->text("ends.{$end}", [
                'date' => $this->date('ends_at'),
                'days' => (string) config('billing.lifecycle.downgrade_retention_days'),
            ]),
            $this->value('previous_ends_at') === '' ? '' : $this->text('brought_forward', ['date' => $this->date('previous_ends_at')]),
            $end === 'extraordinary' ? '' : $this->comparedWithWish(),
        ]));
    }

    /**
     * A cancellation names the end right there, because it matters most to someone who has not sent it.
     */
    public function subject(): string
    {
        return $this->kind === self::WITHDRAWAL || $this->value('ends_at') === ''
            ? $this->title()
            : $this->text("subject.{$this->value('type')}", ['date' => $this->date('ends_at')]);
    }

    /**
     * The last charge before a planned end, and all the others before it.
     *
     * @param list<string>|null $renewals null if they are not known, for example because a payment is still open
     */
    public static function lastCharge(?array $renewals, int $cents, ?string $locale = null): ?string
    {
        if ($renewals === null) {
            return null;
        }

        $dates = array_map(static fn (string $day): string => displayDate(Carbon::parse($day), $locale), $renewals);
        $last = array_pop($dates);

        return __('contract.termination.charges.' . match (true) {
            $last === null => 'none',
            $dates === [] => 'one',
            default => 'several',
        }, ['date' => $last, 'price' => displayPrice($cents, locale: $locale), 'earlier' => implode(', ', $dates)], $locale);
    }

    public function fileName(): string
    {
        return $this->text('file', ['date' => inDisplayTimezone(Carbon::parse($this->value('received_at')))->format('Y-m-d')]);
    }

    /**
     * Without one there is nothing left to use until the end.
     */
    private function hasPaidPlan(): bool
    {
        return $this->payload['has_paid_plan'] ?? false;
    }

    /**
     * Why the contract does not end on the chosen day, or that this cancellation has changed nothing.
     */
    private function comparedWithWish(): string
    {
        $wantedDay = $this->value('end_on');
        $endDay = inDisplayTimezone(Carbon::parse($this->value('ends_at')))->toDateString();
        $isRepeated = $this->payload['is_repeated'] ?? false;

        return match (true) {
            $isRepeated && $wantedDay > $endDay => $this->text('kept', ['date' => $this->date('ends_at')]),
            $isRepeated => $this->text('repeated'),
            $wantedDay !== '' && $wantedDay !== $endDay => $this->text('after_wish'),
            default => '',
        };
    }

    /**
     * A stored day or point in time as a German day, or an empty text.
     */
    private function date(string $key): string
    {
        return $this->value($key) === '' ? '' : displayDate(Carbon::parse($this->value($key)), $this->locale);
    }

    private function value(string $key): string
    {
        return (string) ($this->payload[$key] ?? '');
    }

    /**
     * @param array<string, string> $replace
     */
    private function text(string $key, array $replace = []): string
    {
        return __("contract.{$this->kind}.{$key}", $replace, $this->locale);
    }
}
