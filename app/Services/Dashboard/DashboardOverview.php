<?php

namespace App\Services\Dashboard;

use App\Models\AgencyHub;
use App\Models\Link;
use App\Models\User;
use App\Services\Agency\AgencyHubContext;
use App\Services\Hubs\HubLegalDocuments;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Modules\CustomDomains\Models\UserCustomDomain;
use Modules\Tiers\Models\Tier;
use Modules\Tiers\Models\UserSubscription;
use Modules\Tiers\Services\SubscriptionManager;
use Modules\Tiers\Services\TierResolver;

/**
 * The overview on the start page of the dashboard: one row per topic, for the one page of an account or for all hubs of an
 * agency. Reads only our own database, the messages come from DashboardNumbers.
 *
 * @phpstan-type HubEntry array{name: string, note: string, url: string}
 * @phpstan-type Row array{key: string, label: string, value: string, is_open: bool, is_strong: bool, url: string|null, hubs: list<HubEntry>, hub_total: int}
 */
class DashboardOverview
{
    /** No list of hubs on the start page is longer, whatever the plan. The rest is in the hub management. */
    public const MOST_HUBS = 50;

    /** Each click on "Show more" adds this many */
    public const MORE_HUBS = 20;

    public function __construct(
        private readonly AgencyHubContext $agencyContext,
        private readonly SubscriptionManager $subscriptions,
        private readonly TierResolver $tiers,
        private readonly HubLegalDocuments $legalDocuments,
    ) {
    }

    /**
     * The pages this account may work on: its own and, on the Agency plan, its active hubs.
     *
     * @return Collection<int, User> Keyed by user id
     */
    public function pages(User $owner): Collection
    {
        if (!$this->agencyContext->isAgencyAccount($owner)) {
            return collect([(int) $owner->id => $owner]);
        }

        $pages = $this->agencyContext->hubs($owner)
            ->toBase()
            ->map(fn (AgencyHub $hub): ?User => $hub->managedUser)
            ->filter()
            ->keyBy(fn (User $page): int => (int) $page->id);

        return $pages->isEmpty() ? collect([(int) $owner->id => $owner]) : $pages;
    }

    /**
     * @param  Collection<int, User>  $pages
     * @param  list<string>  $openSteps  Topics that an open step above already names
     * @return array{rows: list<Row>, open_count: int, is_free: bool, payment_open: bool}
     */
    public function forPages(User $owner, Collection $pages, array $openSteps = []): array
    {
        $isAgency = $this->agencyContext->isAgencyAccount($owner);
        $tier = $this->subscriptions->getUserTier($owner);
        $subscription = $this->subscriptions->getUserSubscriptionRecord($owner);
        $paymentOpen = $subscription !== null && !empty($subscription->stripe_customer_id) && $subscription->hasOpenPayment();
        $hasDomains = $this->tiers->featureEnabled($tier, 'domains.custom_domain');

        $rows = array_filter([
            'publish' => $isAgency ? $this->publishedHubs($pages) : $this->publishedPage($owner),
            'legal' => $isAgency ? $this->legalOfHubs($pages) : $this->legalOfPage($owner),
            'domain' => $hasDomains ? ($isAgency ? $this->domainsOfHubs($owner, $pages) : $this->domainOfPage($owner)) : null,
            'plan' => $this->plan($tier, $subscription, $paymentOpen, $isAgency),
        ]);
        $openCount = array_sum(array_map(fn (array $row): int => $row['is_open'] ? max(1, $row['hub_total']) : 0, $rows));

        return [
            'rows' => array_values(array_diff_key($rows, array_flip($openSteps))),
            'open_count' => $openCount,
            'is_free' => $this->slug($tier) === $this->slug(null),
            'payment_open' => $paymentOpen,
        ];
    }

    /**
     * Unread messages, most first. Only the number is known here.
     *
     * @param  Collection<int, User>  $pages
     * @param  array<int, int>|false  $counts
     * @return Row
     */
    public function messages(User $owner, Collection $pages, array|false $counts): array
    {
        $isAgency = $this->agencyContext->isAgencyAccount($owner);
        if ($counts === false) {
            return $this->row('messages', $this->text('not_available'), url: $isAgency ? null : route('forms.dashboard'));
        }

        $counts = array_filter(array_intersect_key($counts, $pages->all()));
        arsort($counts);
        $total = array_sum($counts);

        return $this->row(
            'messages',
            $total > 0 ? $this->number($total) : $this->text('none'),
            url: $isAgency ? null : route('forms.dashboard'),
            hubs: $isAgency ? $pages->only(array_keys($counts))->sortBy(fn (User $page): int => -$counts[$page->id]) : null,
            note: fn (User $page): string => count($counts) > 1 ? trans_choice('messages.home.new_count', $counts[$page->id], ['count' => $this->number($counts[$page->id])]) : '',
            hubUrl: fn (User $page): string => route('forms.dashboard', ['page_id' => $page->id]),
            isStrong: $total > 0,
        );
    }

    /**
     * How many hubs a topic names before "Show more". Up to four fit without it.
     */
    public static function shownAtFirst(int $total): int
    {
        return $total > 4 ? 3 : $total;
    }

    public static function pageName(User $page): string
    {
        return trim((string) ($page->name ?: $page->littlelink_name));
    }

    public static function isPublished(User $page): bool
    {
        return (bool) ($page->is_published ?? true);
    }

    /**
     * @return Row
     */
    private function publishedPage(User $page): array
    {
        $isPublished = self::isPublished($page);

        return $this->row('publish', $this->text($isPublished ? 'yes' : 'no'), !$isPublished, route('showPageSettings'));
    }

    /**
     * @param  Collection<int, User>  $pages
     * @return Row
     */
    private function publishedHubs(Collection $pages): array
    {
        $drafts = $pages->reject(fn (User $page): bool => self::isPublished($page));
        $withBlocks = $drafts->isEmpty() ? [] : Link::withDisabled()
            ->whereIn('user_id', $drafts->keys()->all())
            ->where(fn ($query) => $query->whereNull('type')->orWhere('type', '!=', 'imprint'))
            ->distinct()
            ->pluck('user_id')
            ->map(fn ($id): int => (int) $id)
            ->all();
        $isReady = fn (User $page): bool => in_array((int) $page->id, $withBlocks, true);

        return $this->row(
            'publish',
            $drafts->isEmpty()
                ? $this->text('all_hubs')
                : __('messages.home.some_of', ['some' => $pages->count() - $drafts->count(), 'all' => $pages->count()]),
            $drafts->isNotEmpty(),
            hubs: $drafts,
            note: fn (User $page): string => $this->text($isReady($page) ? 'ready_to_publish' : 'no_blocks'),
            hubUrl: fn (User $page): string => route($isReady($page) ? 'showPageSettings' : 'showLinks', ['page_id' => $page->id]),
        );
    }

    /**
     * Before a page is published nobody can miss its legal texts, so they are named but not counted as open.
     *
     * @return Row
     */
    private function legalOfPage(User $page): array
    {
        $missing = $this->legalDocuments->missing([(int) $page->id])[(int) $page->id] ?? [];

        return $this->row('legal', $this->missingText($missing), $missing !== [] && self::isPublished($page), route('showLegal'));
    }

    /**
     * @param  Collection<int, User>  $pages
     * @return Row
     */
    private function legalOfHubs(Collection $pages): array
    {
        $missing = $this->legalDocuments->missing($pages->keys()->all());
        $open = $pages->only(array_keys($missing))->filter(fn (User $page): bool => self::isPublished($page));

        return $this->row(
            'legal',
            match (true) {
                $open->isNotEmpty() => trans_choice('messages.home.legal_hubs', $open->count()),
                $missing !== [] => $this->text('legal_drafts'),
                default => $this->text('legal_complete'),
            },
            $open->isNotEmpty(),
            hubs: $open,
            note: fn (User $page): string => $this->missingText($missing[$page->id]),
            hubUrl: fn (User $page): string => route('showLegal', ['page_id' => $page->id]),
        );
    }

    /**
     * @param  list<string>  $missing
     */
    private function missingText(array $missing): string
    {
        return $this->text(match ($missing) {
            [] => 'legal_complete',
            ['imprint'] => 'legal_imprint',
            ['privacy'] => 'legal_privacy',
            default => 'legal_both',
        });
    }

    /**
     * @return Row
     */
    private function domainOfPage(User $owner): array
    {
        $domain = $this->domains($owner, [(int) $owner->id])->first();
        $isActive = $domain !== null && $this->isActive($domain);

        return $this->row(
            'domain',
            $this->text(match (true) {
                $domain === null => 'domain_none',
                $isActive => 'domain_active',
                default => 'domain_waiting',
            }),
            $domain !== null && !$isActive,
            route('domains.page'),
        );
    }

    /**
     * The domain of the whole agency has no page of its own, it belongs to the page of the owner.
     *
     * @param  Collection<int, User>  $pages
     * @return Row
     */
    private function domainsOfHubs(User $owner, Collection $pages): array
    {
        $ownerId = (int) $owner->id;
        $domains = $this->domains($owner, $pages->keys()->all());
        $waiting = $domains
            ->reject(fn (UserCustomDomain $domain): bool => $this->isActive($domain))
            ->mapWithKeys(fn (UserCustomDomain $domain): array => [(int) ($domain->page_id ?? $ownerId) => (string) $domain->domain]);

        return $this->row(
            'domain',
            match (true) {
                $waiting->isNotEmpty() => __('messages.home.domains_waiting', ['count' => $waiting->count()]),
                $domains->isNotEmpty() => __('messages.home.domains_active', ['count' => $domains->count()]),
                default => $this->text('none'),
            },
            $waiting->isNotEmpty(),
            hubs: $pages->only($waiting->keys()->all()),
            note: fn (User $page): string => $waiting[$page->id],
            hubUrl: fn (User $page): string => (int) $page->id === $ownerId
                ? route('domains.page')
                : route('domains.hub.page', ['page_id' => $page->id]),
            label: 'domains',
        );
    }

    /**
     * @param  list<int>  $pageIds
     * @return Collection<int, UserCustomDomain>
     */
    private function domains(User $owner, array $pageIds): Collection
    {
        return UserCustomDomain::query()
            ->where('user_id', $owner->id)
            ->where(fn ($query) => $query->whereNull('page_id')->orWhereIn('page_id', $pageIds))
            ->orderBy('id')
            ->get();
    }

    /**
     * As on the domain page: the name is checked and the certificate is there.
     */
    private function isActive(UserCustomDomain $domain): bool
    {
        return strtolower((string) $domain->status) === 'verified'
            && strtolower((string) $domain->ssl_status) === 'active'
            && in_array((string) $domain->lifecycle_status, ['', 'active'], true);
    }

    /**
     * @return Row
     */
    private function plan(?Tier $tier, ?UserSubscription $subscription, bool $paymentOpen, bool $isAgency): array
    {
        if ($paymentOpen) {
            return $this->row('plan', $this->text('payment_open'), true, route('subscription.dashboard'));
        }

        $tooMany = $isAgency ? (int) $subscription?->agency_over_quota_count : 0;
        if ($tooMany > 0) {
            return $this->row('plan', trans_choice('messages.home.hubs_too_many', $tooMany), true, route('agency.hubs.index'));
        }

        return $this->row('plan', $this->planText($tier, $subscription), url: route('subscription.dashboard'));
    }

    /**
     * The date only appears for subscriptions Stripe renews. The others end when support ends them.
     */
    private function planText(?Tier $tier, ?UserSubscription $subscription): string
    {
        $name = (string) ($tier?->name ?: $this->tiers->displayName($this->slug($tier)));
        $isWithStripe = (bool) $subscription?->stripe_subscription_id;
        if ($this->slug($tier) === $this->slug(null) || !$isWithStripe || !$subscription->expires_at) {
            return $name;
        }

        $next = $subscription->pending_tier_id === null ? null : $subscription->pendingTier;
        $endsAt = $subscription->cancel_at_period_end ? $subscription->cancel_at : null;

        return __('messages.home.plan_' . match (true) {
            $subscription->cancel_at_period_end => 'ends',
            $next !== null => 'changes',
            default => 'renews',
        }, ['plan' => $name, 'date' => displayDate($endsAt ?? Carbon::parse($subscription->expires_at)), 'next' => (string) $next?->name]);
    }

    private function slug(?Tier $tier): string
    {
        return $this->tiers->normalizeSlug($tier?->slug ?? config('tiers.default_free_slug', 'free'));
    }

    /**
     * @param  Collection<int, User>|null  $hubs
     * @return Row
     */
    private function row(
        string $key,
        string $value,
        bool $isOpen = false,
        ?string $url = null,
        ?Collection $hubs = null,
        ?callable $note = null,
        ?callable $hubUrl = null,
        ?string $label = null,
        bool $isStrong = false,
    ): array {
        return [
            'key' => $key,
            'label' => $this->text('row_' . ($label ?? $key)),
            'value' => $value,
            'is_open' => $isOpen,
            'is_strong' => $isStrong,
            'url' => $url,
            'hubs' => ($hubs ?? collect())
                ->take(self::MOST_HUBS)
                ->map(fn (User $page): array => ['name' => self::pageName($page), 'note' => $note($page), 'url' => $hubUrl($page)])
                ->values()
                ->all(),
            'hub_total' => $hubs?->count() ?? 0,
        ];
    }

    private function number(int $number): string
    {
        return DashboardWeek::number($number);
    }

    private function text(string $key): string
    {
        return __("messages.home.{$key}");
    }
}
