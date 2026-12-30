<?php

namespace App\Http\Requests\Contract;

use Carbon\CarbonImmutable;
use Illuminate\Support\Arr;

class CancellationRequest extends DeclarationRequest
{
    /** The contract then ends within a year. The declaration and the waiting reminder are deleted after 365 days. */
    private const LATEST_DAY_IN_MONTHS = 11;

    /**
     * The first and the last day that can be chosen as the end, counted in German days.
     *
     * @return array{0: CarbonImmutable, 1: CarbonImmutable}
     */
    public static function possibleDays(): array
    {
        $today = inDisplayTimezone(now())->startOfDay();

        return [$today, $today->addMonthsNoOverflow(self::LATEST_DAY_IN_MONTHS)];
    }

    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        [$first, $last] = self::possibleDays();

        return [
            ...parent::rules(),
            'type' => ['required', 'in:ordinary,extraordinary'],
            'reason' => ['exclude_unless:type,extraordinary', 'nullable', 'string', 'max:2000'],
            'when' => ['required', 'in:earliest,date'],
            'end_on' => [
                'exclude_unless:when,date', 'bail', 'required', 'date_format:Y-m-d',
                "after_or_equal:{$first->toDateString()}", "before_or_equal:{$last->toDateString()}",
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        [$first, $last] = self::possibleDays();

        return ['end_on.*' => __('contract.termination.wrong_date', ['first' => displayDate($first), 'last' => displayDate($last)])];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            ...parent::attributes(),
            'type' => __('contract.labels.type'),
            'reason' => __('contract.labels.reason'),
            'when' => __('contract.labels.end'),
        ];
    }

    /**
     * @return array<string, string|null>
     */
    public function declaration(): array
    {
        return Arr::except(parent::declaration(), ['when']);
    }
}
