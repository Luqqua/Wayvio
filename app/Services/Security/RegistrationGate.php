<?php

namespace App\Services\Security;

use App\Models\Page;
use Illuminate\Support\Facades\Schema;

/**
 * Whether new accounts can be created. The switch in the admin panel (pages.register) wins over the configuration.
 */
class RegistrationGate
{
    public function isOpen(): bool
    {
        $pagesOverride = $this->resolvePagesRegisterOverride();
        if ($pagesOverride !== null) {
            return $pagesOverride;
        }

        return (bool) config('auth.allow_registration', false);
    }

    private function resolvePagesRegisterOverride(): ?bool
    {
        if (!Schema::hasTable('pages') || !Schema::hasColumn('pages', 'register')) {
            return null;
        }

        $raw = Page::query()->value('register');
        if ($raw === null) {
            return null;
        }

        if (is_bool($raw)) {
            return $raw;
        }

        if (is_int($raw) || is_float($raw)) {
            if ((int) $raw === 1) {
                return true;
            }
            if ((int) $raw === 0) {
                return false;
            }
        }

        $normalized = strtolower(trim((string) $raw));
        if (in_array($normalized, ['1', 'true', 'yes', 'on', 'enable', 'enabled'], true)) {
            return true;
        }

        if (in_array($normalized, ['0', 'false', 'no', 'off', 'disable', 'disabled'], true)) {
            return false;
        }

        return null;
    }
}
