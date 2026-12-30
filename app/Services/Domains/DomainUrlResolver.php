<?php

namespace App\Services\Domains;

use App\Models\AgencyHub;
use App\Models\User;
use Illuminate\Support\Facades\Schema;
use Modules\CustomDomains\Models\UserCustomDomain;

class DomainUrlResolver
{
    /**
     * The canonical public URL of a page: the custom domain whenever one is verified.
     * Used for meta tags, moderation links and anything that has to name the address
     * visitors actually see.
     */
    public function profileUrlForEditor(User $owner, User $pageUser): string
    {
        return $this->customDomainUrlForEditor($owner, $pageUser)
            ?? $this->appUrlForPageUser($pageUser);
    }

    /**
     * The URL an editor should be sent to when they want to look at their own page.
     *
     * An unpublished page answers with an error page on its custom domain, for the
     * owner too: the session cookie is bound to the Wayvio host, so on a custom domain
     * there is no logged-in viewer for canRenderPublic() to fall back on. Point at the
     * Wayvio address instead, where the owner preview still works.
     */
    public function previewUrlForEditor(User $owner, User $pageUser): string
    {
        if (!$this->pageIsPublished($pageUser)) {
            return $this->appUrlForPageUser($pageUser);
        }

        return $this->profileUrlForEditor($owner, $pageUser);
    }

    /**
     * The verified custom domain URL for this page, or null when there is none.
     */
    public function customDomainUrlForEditor(User $owner, User $pageUser): ?string
    {
        $slug = $pageUser->littlelink_name ?: (string) $pageUser->id;

        if (Schema::hasTable('user_custom_domains')) {
            $hubDomain = UserCustomDomain::query()
                ->where('user_id', $owner->id)
                ->where('page_id', $pageUser->id)
                ->where('status', 'verified')
                ->when(Schema::hasColumn('user_custom_domains', 'lifecycle_status'), function ($query): void {
                    $query->where('lifecycle_status', 'active');
                })
                ->value('domain');

            if (is_string($hubDomain) && $hubDomain !== '') {
                return $this->absoluteDomainUrl($hubDomain);
            }

            $agencyDomain = UserCustomDomain::query()
                ->where('user_id', $owner->id)
                ->whereNull('page_id')
                ->where('status', 'verified')
                ->when(Schema::hasColumn('user_custom_domains', 'lifecycle_status'), function ($query): void {
                    $query->where('lifecycle_status', 'active');
                })
                ->value('domain');

            if (is_string($agencyDomain) && $agencyDomain !== '') {
                if ((int) $owner->id === (int) $pageUser->id) {
                    return $this->absoluteDomainUrl($agencyDomain);
                }

                return rtrim($this->absoluteDomainUrl($agencyDomain), '/') . '/' . ltrim($slug, '/');
            }
        }

        return null;
    }

    private function appUrlForPageUser(User $pageUser): string
    {
        $slug = $pageUser->littlelink_name ?: (string) $pageUser->id;

        return $this->absoluteAppUrl('/' . $slug);
    }

    /**
     * Read without an extra query: a missing attribute means the publication columns
     * are missing, and canRenderPublic() fails open in that case - the page really is
     * reachable then, so the preview link must not diverge from it.
     */
    private function pageIsPublished(User $pageUser): bool
    {
        if (!array_key_exists('is_published', $pageUser->getAttributes())) {
            return true;
        }

        return (bool) $pageUser->is_published;
    }

    public function ownerForPageUser(User $pageUser): User
    {
        if (!Schema::hasTable('agency_hubs')) {
            return $pageUser;
        }

        $ownerId = AgencyHub::query()
            ->where('managed_user_id', $pageUser->id)
            ->where('status', 'active')
            ->value('agency_user_id');

        if (!$ownerId) {
            return $pageUser;
        }

        return User::query()->find($ownerId) ?? $pageUser;
    }

    private function absoluteDomainUrl(string $domain): string
    {
        $scheme = parse_url((string) config('app.url'), PHP_URL_SCHEME);
        if (!is_string($scheme) || $scheme === '') {
            $scheme = 'https';
        }

        return $scheme . '://' . trim($domain, '/');
    }

    private function absoluteAppUrl(string $path): string
    {
        $base = trim((string) config('app.url'));
        if ($base === '') {
            $base = (string) url('/');
        }

        if (!preg_match('#^https?://#i', $base)) {
            $base = 'https://' . ltrim($base, '/');
        }

        return rtrim($base, '/') . '/' . ltrim($path, '/');
    }
}
