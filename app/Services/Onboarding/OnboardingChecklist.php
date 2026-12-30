<?php

namespace App\Services\Onboarding;

use App\Models\Link;
use App\Models\User;
use App\Services\Agency\AgencyHubContext;
use App\Services\Domains\DomainUrlResolver;
use App\Services\Hubs\HubLegalDocuments;
use App\Services\Uploads\MediaStorageService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;

/**
 * Dashboard checklist for new users. Step state is always derived from existing
 * data; the only stored value is the timestamp that hides the checklist for good
 * once every step is done.
 */
class OnboardingChecklist
{
    public const DISMISSED_COLUMN = 'onboarding_checklist_dismissed_at';

    private ?bool $columnReady = null;

    public function __construct(
        private readonly AgencyHubContext $agencyContext,
        private readonly MediaStorageService $mediaStorage,
        private readonly DomainUrlResolver $domainUrlResolver,
        private readonly HubLegalDocuments $legalDocuments,
    ) {
    }

    /**
     * Completing every step hides the checklist permanently, so the completed
     * state is returned exactly once.
     *
     * @return array{steps: list<array{key: string, done: bool, url: string}>, done_count: int, total: int, completed: bool, page_url: string|null}|null
     */
    public function forUser(User $user): ?array
    {
        if (!$this->isVisibleFor($user)) {
            return null;
        }

        $steps = $this->steps($user);
        $doneCount = count(array_filter($steps, fn (array $step): bool => $step['done']));
        $completed = $doneCount === count($steps);

        if ($completed) {
            $this->hidePermanently($user);
        }

        return [
            'steps' => $steps,
            'done_count' => $doneCount,
            'total' => count($steps),
            'completed' => $completed,
            'page_url' => $completed ? $this->domainUrlResolver->previewUrlForEditor($user, $user) : null,
        ];
    }

    private function hidePermanently(User $user): void
    {
        if (!$this->columnReady() || $user->{self::DISMISSED_COLUMN} !== null) {
            return;
        }

        $dismissedAt = now();

        User::query()
            ->whereKey($user->id)
            ->whereNull(self::DISMISSED_COLUMN)
            ->update([self::DISMISSED_COLUMN => $dismissedAt]);

        $user->{self::DISMISSED_COLUMN} = $dismissedAt;
    }

    private function isVisibleFor(User $user): bool
    {
        if (!(bool) config('onboarding.checklist.enabled', true) || !$this->columnReady()) {
            return false;
        }

        if ($user->{self::DISMISSED_COLUMN} !== null || $user->isAgencyHubAccount()) {
            return false;
        }

        if ($this->createdBeforeLaunch($user) && (bool) ($user->is_published ?? false)) {
            return false;
        }

        return !$this->agencyContext->isAgencyAccount($user);
    }

    /**
     * @return list<array{key: string, done: bool, url: string}>
     */
    private function steps(User $user): array
    {
        $userId = (int) $user->id;

        return [
            [
                'key' => 'avatar',
                'done' => $this->mediaStorage->avatarPathForUser($userId) !== null,
                'url' => route('showHeader'),
            ],
            [
                'key' => 'block',
                'done' => $this->hasContentBlock($userId),
                'url' => route('showButtons'),
            ],
            [
                'key' => 'legal',
                'done' => $this->legalDocuments->missing([$userId]) === [],
                'url' => route('showLegal'),
            ],
            [
                'key' => 'publish',
                'done' => (bool) ($user->is_published ?? false),
                'url' => route('showPageSettings'),
            ],
        ];
    }

    private function hasContentBlock(int $userId): bool
    {
        return Link::withDisabled()
            ->where('user_id', $userId)
            ->where(function ($query): void {
                $query->whereNull('type')->orWhere('type', '!=', 'imprint');
            })
            ->exists();
    }

    private function createdBeforeLaunch(User $user): bool
    {
        $launchedAt = (string) config('onboarding.checklist.launched_at', '');
        if ($launchedAt === '' || $user->created_at === null) {
            return false;
        }

        return $user->created_at->lt(Carbon::parse($launchedAt)->startOfDay());
    }

    private function columnReady(): bool
    {
        return $this->columnReady ??= Schema::hasColumn('users', self::DISMISSED_COLUMN);
    }
}
