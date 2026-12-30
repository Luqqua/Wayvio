<?php

namespace App\Services\Dashboard;

use App\Models\User;
use App\Services\Analytics\AnalyticsClient;
use App\Services\Analytics\AnalyticsTierResolver;
use App\Services\Forms\FormsAccess;
use App\Services\Forms\FormsClient;
use Illuminate\Http\Client\Pool;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * What the start page of the dashboard shows from internal-apis: the last seven days and the number of unread messages,
 * for all hubs of an account at once. Both are asked for in parallel and kept for a short time, failures are not kept.
 *
 * Each part is an array, or false when it could not be fetched. Messages are null on plans without them.
 */
class DashboardNumbers
{
    private const TIMEOUT_SECONDS = 2.5;

    private const KEEP_SECONDS = ['week' => 300, 'messages' => 60];

    public function __construct(
        private readonly AnalyticsClient $analytics,
        private readonly FormsClient $forms,
        private readonly AnalyticsTierResolver $tiers,
        private readonly FormsAccess $formsAccess,
    ) {
    }

    public function includesMessages(User $owner): bool
    {
        return $this->formsAccess->formsAllowedForHub($owner);
    }

    /**
     * @return array{week: array<string, mixed>, messages: array<int, int>|null}|null Null while a part still has to be fetched
     */
    public function cached(User $owner): ?array
    {
        $parts = $this->fromCache($owner);

        return in_array(false, $parts, true) ? null : $parts;
    }

    /**
     * @return array{week: array<string, mixed>|false, messages: array<int, int>|false|null}
     */
    public function load(User $owner): array
    {
        $parts = $this->fromCache($owner);
        $missing = array_keys($parts, false, true);
        if ($missing === []) {
            return $parts;
        }

        foreach ($this->fetch($owner, $missing) as $part => $response) {
            $value = $response instanceof Response && $response->successful() ? $this->read($part, $response->json()) : false;
            if ($value === false) {
                $this->logFailure($part, $response);
                continue;
            }

            Cache::put($this->cacheKey($part, $owner), $value, self::KEEP_SECONDS[$part]);
            $parts[$part] = $value;
        }

        return $parts;
    }

    /**
     * To be called when messages were read or deleted, otherwise the old number stays for up to a minute.
     */
    public function forgetMessages(User $owner): void
    {
        Cache::forget($this->cacheKey('messages', $owner));
    }

    /**
     * @return array{week: array<string, mixed>|false, messages: array<int, int>|false|null}
     */
    private function fromCache(User $owner): array
    {
        return [
            'week' => Cache::get($this->cacheKey('week', $owner), false),
            'messages' => $this->includesMessages($owner) ? Cache::get($this->cacheKey('messages', $owner), false) : null,
        ];
    }

    /**
     * @param  list<string>  $parts
     * @return array<string, mixed> A response or what went wrong, per part
     */
    private function fetch(User $owner, array $parts): array
    {
        $id = (int) $owner->id;
        $tier = $this->tiers->tierLevel($owner);

        try {
            return Http::pool(function (Pool $pool) use ($parts, $id, $tier): void {
                foreach ($parts as $part) {
                    $request = $pool->as($part)->timeout(self::TIMEOUT_SECONDS);
                    $part === 'week'
                        ? $this->analytics->requestWeek($request, $id, $tier)
                        : $this->forms->requestNewCounts($request, $id, $tier);
                }
            });
        } catch (Throwable $exception) {
            return array_fill_keys($parts, $exception);
        }
    }

    /**
     * Only the expected numbers leave this class.
     *
     * @return array<int|string, mixed>|false
     */
    private function read(string $part, mixed $json): array|false
    {
        if (!is_array($json)) {
            return false;
        }

        if ($part === 'messages') {
            return is_array($json['hubs'] ?? null)
                ? array_map(intval(...), array_column($json['hubs'], 'count', 'hub_user_id'))
                : false;
        }

        foreach (['days', 'views', 'clicks'] as $list) {
            if (!is_array($json[$list] ?? null) || count($json[$list]) !== DashboardWeek::DAYS) {
                return false;
            }
        }

        return is_array($json['sites'] ?? null) ? $json : false;
    }

    private function cacheKey(string $part, User $owner): string
    {
        return "dashboard-{$part}:{$owner->id}:{$this->tiers->tierLevel($owner)}";
    }

    private function logFailure(string $part, mixed $response): void
    {
        if (Cache::add("dashboard-{$part}.unavailable-logged", true, now()->addMinutes(5))) {
            Log::warning('Numbers for the start page of the dashboard are not available', [
                'part' => $part,
                'reason' => $response instanceof Response ? $response->status() : get_debug_type($response),
            ]);
        }
    }
}
