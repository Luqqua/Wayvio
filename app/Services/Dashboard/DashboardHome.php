<?php

namespace App\Services\Dashboard;

use App\Models\User;
use App\Services\Agency\AgencyHubContext;
use App\Services\Domains\DomainUrlResolver;
use App\Services\Onboarding\OnboardingChecklist;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

/**
 * Puts the start page of the dashboard together. It opens at once: what internal-apis knows is only part of the first answer
 * when it is still in the cache, otherwise the page fetches it afterwards.
 */
class DashboardHome
{
    public function __construct(
        private readonly DashboardOverview $overview,
        private readonly DashboardNumbers $numbers,
        private readonly DashboardWeek $week,
        private readonly OnboardingChecklist $onboarding,
        private readonly AgencyHubContext $agencyContext,
        private readonly DomainUrlResolver $domainUrls,
    ) {
    }

    /**
     * @return array<string, mixed>
     */
    public function page(User $owner, Request $request): array
    {
        $pages = $this->overview->pages($owner);
        $checklist = $this->onboarding->forUser($owner);
        $openSteps = array_column(array_filter($checklist['steps'] ?? [], fn (array $step): bool => !$step['done']), 'key');
        $openPage = $pages->get($this->agencyContext->editingUserId($owner, $request)) ?? $owner;

        return [
            'checklist' => $checklist,
            'pageIsDraft' => !DashboardOverview::isPublished($openPage),
        ] + $this->parts($owner, $pages, $openSteps, $this->numbers->cached($owner));
    }

    /**
     * The parts that depend on internal-apis.
     *
     * @return array<string, mixed>
     */
    public function numbers(User $owner): array
    {
        return $this->parts($owner, $this->overview->pages($owner), [], $this->numbers->load($owner));
    }

    /**
     * @param  Collection<int, User>  $pages
     * @param  list<string>  $openSteps
     * @param  array{week: array<string, mixed>|false, messages: array<int, int>|false|null}|null  $numbers  Null while they are fetched
     * @return array<string, mixed>
     */
    private function parts(User $owner, Collection $pages, array $openSteps, ?array $numbers): array
    {
        $isAgency = $this->agencyContext->isAgencyAccount($owner);
        $overview = $this->overview->forPages($owner, $pages, $openSteps);
        $messages = $this->overview->messages($owner, $pages, $numbers['messages'] ?? false);
        $week = $numbers['week'] ?? false;

        return [
            'isAgency' => $isAgency,
            'page' => $owner,
            'pageUrl' => $isAgency ? null : $this->domainUrls->previewUrlForEditor($owner, $owner),
            'overview' => $overview,
            'isWaiting' => $numbers === null,
            'hasMessages' => $this->numbers->includesMessages($owner),
            'messages' => $messages,
            'messagesMissing' => $this->numbers->includesMessages($owner) && ($numbers['messages'] ?? false) === false,
            'week' => $week === false ? null : $this->week->present($week, $owner, $pages, $isAgency),
            'isLong' => $this->isLong([...$overview['rows'], $messages]),
            'hasPublishedPage' => $pages->contains(fn (User $page): bool => DashboardOverview::isPublished($page)),
        ];
    }

    /**
     * With many hubs to name the overview gets much taller than the week beside it. The comparison then moves under the week.
     *
     * @param  list<array{hub_total: int}>  $rows
     */
    private function isLong(array $rows): bool
    {
        $totals = array_column($rows, 'hub_total');
        $shown = array_map(DashboardOverview::shownAtFirst(...), $totals);

        return $shown !== $totals || array_sum($shown) > 8;
    }
}
