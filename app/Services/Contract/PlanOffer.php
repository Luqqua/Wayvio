<?php

namespace App\Services\Contract;

use InvalidArgumentException;

/**
 * What a paid plan includes and what it costs, worded the same in the order dialog and in the contract confirmation.
 */
final class PlanOffer
{
    /**
     * Without a number of hubs the text for Agency keeps ":hubs" for the dialog to fill in.
     */
    public static function service(string $slug, ?int $hubCount = null, ?string $locale = null): string
    {
        $limits = self::plan($slug)['limits'];
        $days = (int) $limits['analytics_history_days'];

        return __("contract.services.{$slug}", [
            'blocks' => $limits['max_links_per_page'],
            'days' => $days,
            'history' => __($days === 365 ? 'contract.history_year' : 'contract.history_days', ['days' => $days], $locale),
            ...($hubCount === null ? [] : ['hubs' => $hubCount]),
        ], $locale);
    }

    public static function monthlyCents(string $slug, ?int $hubCount = null): int
    {
        $plan = self::plan($slug);
        $extraHubs = max(0, (int) $hubCount - (int) ($plan['included_hubs'] ?? 1));

        return (int) $plan['price_1m'] + $extraHubs * (int) ($plan['extra_hub_price_1m'] ?? 0);
    }

    /**
     * The methods from the configuration by name, for example "Kredit- oder Debitkarte, PayPal".
     */
    public static function paymentMethods(): string
    {
        $names = (array) __('contract.payment_methods');

        return implode(', ', array_filter(array_map(
            static fn (string $method): ?string => $names[$method] ?? null,
            (array) config('billing.payment_methods')
        )));
    }

    /**
     * @return array<string, mixed>
     */
    private static function plan(string $slug): array
    {
        return collect((array) config('tiers.plans'))->firstWhere('slug', $slug)
            ?? throw new InvalidArgumentException("Unknown plan: {$slug}");
    }
}
