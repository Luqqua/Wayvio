<?php

namespace Modules\Tiers\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Modules\Tiers\Services\SubscriptionManager;
use App\Models\Link;
use App\Services\Agency\AgencyHubContext;

class EnforceTierLimits
{
    public function __construct(
        private SubscriptionManager $manager,
        private AgencyHubContext $agencyContext,
    ) {
    }

    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        if (!$user) {
            return redirect()->route('login');
        }

        $limits = $this->manager->userLimitStatus($user);
        $activeUserId = $this->agencyContext->editingUserId($user, $request);

        if ($request->is('studio/edit-link') && $request->isMethod('post') && $request->integer('linkid') <= 0) {
            $linksCount = Link::withDisabled()->where('user_id', $activeUserId)->count();
            if ($linksCount >= $limits['max_links_per_page']) {
                return redirect()->route('showLinks')->with('error', __('You have used all blocks of your plan.'));
            }
        }

        return $next($request);
    }
}
