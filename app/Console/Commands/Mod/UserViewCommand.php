<?php

namespace App\Console\Commands\Mod;

use App\Models\User;
use App\Models\AgencyHub;
use App\Models\Link;
use App\Services\Agency\AgencyHubContext;
use App\Services\Domains\DomainUrlResolver;
use Modules\Tiers\Services\SubscriptionManager;
use Modules\Tiers\Models\UserSubscription;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Modules\Partners\Models\PartnerAccount;

class UserViewCommand extends BaseModCommand
{
    protected $signature = 'user:view {id}';
    protected $description = 'Show the details of a user.';


    public function handle(SubscriptionManager $subscriptionManager, AgencyHubContext $agencyContext, DomainUrlResolver $urlResolver): int
    {
        if (!$this->guardAllowed()) {
            return Command::FAILURE;
        }

        $user = User::find($this->argument('id'));
        if (!$user) {
            $this->error('User not found.');
            return Command::FAILURE;
        }

        $linksCount = Link::where('user_id', $user->id)->count();
        $tier = $subscriptionManager->getUserTier($user);
        $subscription = UserSubscription::where('user_id', $user->id)->first();
        $partnerStatus = null;

        if (Schema::hasTable('partner_accounts')) {
            $partnerStatus = strtolower((string) (PartnerAccount::query()
                ->where('user_id', $user->id)
                ->value('status') ?? ''));
        }

        $isPartner = in_array($partnerStatus, ['active', 'restricted', 'pending'], true);

        $this->line('ID: ' . $user->id);
        $this->line('Username: ' . $user->name);
        $this->line('Verification: ' . ($user->email_verified_at ? 'verified' : 'unverified'));
        $this->line('Last login: ' . $this->lastLoginLabel($user));
        $this->line('Partner: ' . $this->boolLabel($isPartner));
        $this->line('Partner status: ' . ($partnerStatus !== null && $partnerStatus !== '' ? $partnerStatus : 'none'));
        $this->line('Role: ' . $user->role);
        $this->line('Tier: ' . ($tier->slug ?? 'free'));
        $this->line('Links: ' . $linksCount);
        $this->line('Subscription: ' . ($subscription?->expires_at ? ('active until ' . $subscription->expires_at) : 'no expiry'));
        $this->line('Link: ' . $urlResolver->profileUrlForEditor($urlResolver->ownerForPageUser($user), $user));

        if ($user->role === User::ROLE_AGENCY_HUB) {
            $ownerHub = AgencyHub::query()->with('agencyUser')->where('managed_user_id', $user->id)->first();
            if ($ownerHub) {
                $owner = $ownerHub->agencyUser;
                $this->line('Managed hub of: #' . $ownerHub->agency_user_id . ' (' . ($owner->name ?? '-') . '), Status: ' . $ownerHub->status);
            } else {
                $this->line('Managed hub of: unknown (no agency_hubs entry found)');
            }
        }

        if ($agencyContext->isAgencyAccount($user)) {
            $slots = $agencyContext->slotSummary($user);
            $this->line('Agency slots (incl. owner): ' . (int) ($slots['used'] ?? 0) . '/' . (int) ($slots['total'] ?? 0));
            $this->line('Agency included/add-on: ' . (int) ($slots['included'] ?? 0) . '/' . (int) ($slots['addon'] ?? 0));

            $managedHubs = AgencyHub::query()->with('managedUser')->where('agency_user_id', $user->id)->orderBy('created_at')->get();
            if ($managedHubs->isEmpty()) {
                $this->line('Managed hubs: none');
            } else {
                $this->line('Managed hubs:');
                foreach ($managedHubs as $hub) {
                    $slug = $hub->managedUser->littlelink_name ?? $hub->display_name;
                    $hubUrl = $hub->managedUser ? $urlResolver->profileUrlForEditor($user, $hub->managedUser) : 'n/a';
                    $this->line('  - #' . $hub->managed_user_id . ' ' . $slug . ' [' . $hub->status . '] -> ' . $hubUrl);
                }
            }
        }
        if (config('mod.user_view_show_email', false)) {
            $this->line('Email: ' . ($user->email ?? '-'));
        }

        return Command::SUCCESS;
    }

    /**
     * Logins are kept in compliance_audit_log until its retention ends, so an older one cannot be known.
     */
    private function lastLoginLabel(User $user): string
    {
        $lastLoginAt = Schema::hasTable('compliance_audit_log')
            ? DB::table('compliance_audit_log')
                ->where('user_id', $user->id)
                ->where('event_type', 'login_success')
                ->max('created_at')
            : null;

        if ($lastLoginAt) {
            return Carbon::parse($lastLoginAt)->toIso8601String();
        }

        $days = (int) config('compliance.audit_log_retention_days');

        return 'none recorded' . ($days > 0 ? ' (logins are kept for ' . $days . ' days)' : '');
    }
}
