<?php

// This file is part of Wayvio and is licensed under the AGPL-3.0-or-later.

namespace App\Services\Analytics;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class AnalyticsClient
{
    public function __construct(
        private readonly string $apiBase = '',
        private readonly ?string $apiKey = null,
        private readonly ?float $timeout = null,
    ) {
    }

    /**
     * Send an analytics event to the internal microservice.
     *
     * The microservice contract is intentionally minimal and replaceable.
     */
    public function sendEvent(array $payload): bool
    {
        $base = $this->apiBase ?: config('analytics.api_base');
        if (!$base) {
            return false;
        }

        try {
            $response = Http::withHeaders($this->buildHeaders())
                ->timeout($this->timeout())
                ->acceptJson()
                ->post(rtrim($base, '/') . '/api/event', $payload);

            if ($response->failed()) {
                Log::warning('Analytics microservice rejected event', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
            }

            // Ingest endpoint acknowledges async processing with 202 Accepted.
            return $response->successful();
        } catch (Throwable $e) {
            // Every visit sends an event, one entry in five minutes is enough to notice an outage
            if (Cache::add('analytics.unreachable-logged', true, now()->addMinutes(5))) {
                Log::warning('Analytics microservice unreachable', ['message' => $e->getMessage()]);
            }
            return false;
        }
    }

    /**
     * Fetch aggregated analytics data for display.
     *
     * @return array<string,mixed>
     */
    public function fetchAggregates(int|string $siteId, string $range, array $params = []): array
    {
        $base = $this->apiBase ?: config('analytics.api_base');
        if (!$base) {
            return [];
        }

        try {
            $query = array_merge([
                'site_id' => $siteId,
                'range' => $range,
            ], $params);

            $response = Http::withHeaders($this->buildHeaders())
                ->timeout($this->timeout())
                ->acceptJson()
                ->get(rtrim($base, '/') . '/api/aggregates', $query);

            if ($response->failed()) {
                Log::warning('Analytics microservice returned non-success aggregate response', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
                return [];
            }

            return $response->json() ?? [];
        } catch (Throwable $e) {
            Log::warning('Analytics aggregate request failed', ['message' => $e->getMessage()]);
            return [];
        }
    }

    /**
     * Views and clicks of the last seven days for the start page of the dashboard. The service finds the hubs of the
     * account itself, so no hub can be named here.
     */
    public function requestWeek(PendingRequest $request, int $accountId, string $tierLevel): mixed
    {
        return $request
            ->withHeaders($this->buildHeaders())
            ->acceptJson()
            ->get(rtrim($this->apiBase ?: (string) config('analytics.api_base'), '/') . '/api/aggregates/week', [
                'actor_user_id' => $accountId,
                'tier_level' => $tierLevel,
            ]);
    }

    /**
     * Headers shared across analytics microservice calls.
     */
    private function buildHeaders(): array
    {
        $headers = [
            'User-Agent' => 'Wayvio-Analytics-Bridge',
        ];

        $key = $this->apiKey ?: config('analytics.api_key');
        if ($key) {
            $headers['X-API-KEY'] = $key;
        }

        return $headers;
    }

    private function timeout(): float
    {
        if ($this->timeout !== null) {
            return $this->timeout;
        }

        return (float) config('analytics.http_timeout', 2.5);
    }
}
