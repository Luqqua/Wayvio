<?php

namespace App\Services\Dashboard;

use App\Models\Link;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * Turns the numbers of the last seven days into what the start page of the dashboard shows: totals, the change to the week
 * before, the points of the chart and either the top links or the hubs side by side.
 *
 * Today is still running. Only the six complete days are compared, with the same six days of the week before.
 */
class DashboardWeek
{
    public const DAYS = 7;

    /** Below this many a percentage says nothing, the page then names the number itself. */
    private const ENOUGH_TO_COMPARE = 20;

    public static function number(int $number): string
    {
        return app()->getLocale() === 'de' ? number_format($number, 0, ',', '.') : number_format($number);
    }

    /**
     * @param  array<string, mixed>  $week  As answered by /api/aggregates/week
     * @param  Collection<int, User>  $pages
     * @return array<string, mixed>
     */
    public function present(array $week, User $owner, Collection $pages, bool $isAgency): array
    {
        $views = $this->numbers($week['views']);
        $clicks = $this->numbers($week['clicks']);
        $viewsBefore = isset($week['views_before']) ? $this->numbers($week['views_before']) : null;
        $clicksBefore = isset($week['clicks_before']) ? $this->numbers($week['clicks_before']) : null;

        return [
            'is_empty' => array_sum($views) === 0 && array_sum($viewsBefore ?? []) === 0,
            'figures' => [
                [__('messages.home.views'), self::number(array_sum($views)), $this->comparedToLastWeek($views, $viewsBefore)],
                [__('messages.home.clicks'), self::number(array_sum($clicks)), $this->comparedToLastWeek($clicks, $clicksBefore)],
                [__('messages.home.click_rate'), $this->rate(array_sum($clicks), array_sum($views)), __('messages.home.clicks_per_view')],
            ],
            'chart' => $this->chart($week['days'], $views, $viewsBefore, $clicks),
            'hubs' => $isAgency ? $this->hubs($week['sites'], $pages) : null,
            'links' => $isAgency ? null : $this->links($owner, $week['top_links'] ?? []),
            'sources' => $isAgency || !isset($week['referrers']) ? null : $this->ranking($week['referrers'], 'domain', 'count'),
        ];
    }

    /**
     * Published hubs and those that had visits before they went offline, most views first.
     *
     * @param  list<array<string, mixed>>  $sites
     * @param  Collection<int, User>  $pages
     * @return array{rows: list<array<string, mixed>>, total: int}
     */
    private function hubs(array $sites, Collection $pages): array
    {
        $rows = collect($sites)
            ->filter(fn (array $site): bool => $pages->has((int) $site['site_id'])
                && (DashboardOverview::isPublished($pages[(int) $site['site_id']]) || (int) $site['views'] > 0))
            ->sortByDesc(fn (array $site): int => (int) $site['views'])
            ->values();
        $most = max(1, (int) $rows->max('views'));

        return [
            'total' => $rows->count(),
            'rows' => $rows->take(DashboardOverview::MOST_HUBS)->map(fn (array $site): array => [
                'name' => DashboardOverview::pageName($pages[(int) $site['site_id']]),
                'url' => route('analytics.dashboard', ['page_id' => (int) $site['site_id']]),
                'views' => self::number((int) $site['views']),
                'clicks' => self::number((int) $site['clicks']),
                'rate' => $this->rate((int) $site['clicks'], (int) $site['views']),
                'change' => $this->change(
                    (int) $site['views_full_days'],
                    isset($site['views_full_days_before']) ? (int) $site['views_full_days_before'] : null,
                    (int) ($site['views_before'] ?? 0),
                ) ?: '–',
                'bar' => $this->percent((int) $site['views'], $most),
            ])->all(),
        ];
    }

    /**
     * The titles come from our own database, internal-apis only knows the numbers of the links.
     *
     * @param  list<array<string, mixed>>  $topLinks
     * @return list<array{name: string, value: string, bar: float}>
     */
    private function links(User $owner, array $topLinks): array
    {
        $links = $topLinks === [] ? collect() : Link::withDisabled()
            ->where('user_id', $owner->id)
            ->whereIn('id', array_column($topLinks, 'link_id'))
            ->get(['id', 'title', 'link'])
            ->keyBy('id');

        return $this->ranking(array_map(function (array $row) use ($links): array {
            $link = $links->get($row['link_id']);

            return ['name' => $link === null ? __('messages.home.deleted_block') : ($link->title ?: $link->link ?: __('Untitled'))] + $row;
        }, $topLinks), 'name', 'clicks');
    }

    /**
     * @param  list<array<string, mixed>>  $rows
     * @return list<array{name: string, value: string, bar: float}>
     */
    private function ranking(array $rows, string $name, string $value): array
    {
        $most = max([1, ...array_map(intval(...), array_column($rows, $value))]);

        return array_map(fn (array $row): array => [
            'name' => (string) $row[$name],
            'value' => self::number((int) $row[$value]),
            'bar' => $this->percent((int) $row[$value], $most),
        ], $rows);
    }

    /**
     * Positions in percent of the drawing area. A day is as wide as a seventh and its point sits in the middle.
     *
     * @param  list<string>  $days
     * @param  list<int>  $views
     * @param  list<int>|null  $before
     * @param  list<int>  $clicks
     * @return array<string, mixed>
     */
    private function chart(array $days, array $views, ?array $before, array $clicks): array
    {
        $top = $this->scale(max([...$views, ...($before ?? [])]));
        $points = fn (array $values): array => array_map(
            fn (int $value, int $day): string => sprintf('%.2F %.2F', ($day + .5) / self::DAYS * 100, 100 - $value / $top * 100),
            $values,
            array_keys($values),
        );
        $current = $points($views);
        $complete = 'M' . implode('L', array_slice($current, 0, -1));
        $weekday = app()->getLocale() === 'de' ? 'dd' : 'ddd';

        return [
            'ticks' => [[0, self::number($top)], [50, self::number(intdiv($top, 2))], [100, '0']],
            'is_large' => $top >= 1000,
            'has_before' => $before !== null,
            'path_before' => $before === null ? null : 'M' . implode('L', $points($before)),
            'path_complete' => $complete,
            'path_area' => $complete . sprintf('L%.2F 100L%.2F 100Z', (self::DAYS - 1.5) / self::DAYS * 100, .5 / self::DAYS * 100),
            'path_today' => 'M' . implode('L', array_slice($current, -2)),
            'days' => array_map(fn (int $day): array => [
                'name' => $day === self::DAYS - 1
                    ? __('messages.home.today')
                    : Carbon::parse($days[$day])->locale(app()->getLocale())->isoFormat($weekday),
                'is_today' => $day === self::DAYS - 1,
                'left' => sprintf('%.2F', $day / self::DAYS * 100),
                'height' => sprintf('%.4F', $views[$day] / $top),
                'views' => $views[$day],
                'clicks' => $clicks[$day],
                'before' => $before[$day] ?? null,
            ], array_keys($days)),
        ];
    }

    /**
     * An even number above the highest value, so that half of it is a whole number too.
     */
    private function scale(int $highest): int
    {
        $ten = 10 ** max(0, (int) floor(log10(max(1, $highest / 4))));
        foreach ([1, 2, $ten > 1 ? 2.5 : 5, 5, 10] as $size) {
            $step = (int) ($size * $ten);
            if ($step * 4 >= $highest) {
                break;
            }
        }
        $steps = max(2, (int) ceil($highest / $step));

        return ($steps * $step) % 2 === 0 ? $steps * $step : ($steps + 1) * $step;
    }

    /**
     * @param  list<int>  $current
     * @param  list<int>|null  $before
     */
    private function comparedToLastWeek(array $current, ?array $before): string
    {
        if ($before === null) {
            return '';
        }

        return $this->change(array_sum(array_slice($current, 0, -1)), array_sum(array_slice($before, 0, -1)), array_sum($before), '_since_last_week');
    }

    private function change(int $now, ?int $before, int $wholeWeekBefore, string $wording = ''): string
    {
        if ($before === null || ($now === 0 && $before === 0)) {
            return '';
        }
        if ($before < self::ENOUGH_TO_COMPARE) {
            return __('messages.home.before', ['count' => self::number($wholeWeekBefore)]);
        }

        $percent = (int) round(($now / $before - 1) * 100);

        return __('messages.home.' . match (true) {
            $percent > 0 => 'more',
            $percent < 0 => 'less',
            default => 'same',
        } . $wording, ['percent' => $this->percentText(abs($percent))]);
    }

    private function rate(int $clicks, int $views): string
    {
        return $views > 0 ? $this->percentText((int) round($clicks / $views * 100)) : '–';
    }

    private function percentText(int $percent): string
    {
        return self::number($percent) . (app()->getLocale() === 'de' ? "\u{00A0}%" : '%');
    }

    private function percent(int $value, int $most): float
    {
        return round($value / $most * 100, 1);
    }

    /**
     * @param  array<int, mixed>  $values
     * @return list<int>
     */
    private function numbers(array $values): array
    {
        return array_map(fn (mixed $value): int => max(0, (int) $value), array_values($values));
    }
}
