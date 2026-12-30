<?php

namespace App\Services\Contract;

use App\Http\Middleware\EnsureTwoFactorVerified;
use App\Models\User;
use Illuminate\Http\Request;

/**
 * Who sends a declaration: the signed-in account, or the account that an e-mail address belongs to.
 */
final class CustomerIdentity
{
    /**
     * A login that still waits for its second factor counts as not signed in, so nobody is stuck in front of it.
     */
    public static function signedIn(Request $request): ?User
    {
        return EnsureTwoFactorVerified::isOpen($request) ? null : $request->user();
    }

    /**
     * The same for a form that was opened earlier. Someone may have signed in to another account since then, in another
     * tab: a form that does not name this account counts as one of a guest, so that it never hits the wrong one.
     *
     * @param array<array-key, mixed> $fields empty for a form that is opened now
     */
    public static function signedInFor(Request $request, array $fields): ?User
    {
        $user = self::signedIn($request);
        if ($user === null || $fields === []) {
            return $user;
        }

        $namesThisAccount = array_key_exists('account', $fields)
            ? $fields['account'] === (string) $user->id
            : is_string($fields['email'] ?? null) && strcasecmp($fields['email'], $user->email) === 0;

        return $namesThisAccount ? $user : null;
    }

    /**
     * The database also finds "müller@" for "muller@". Nobody may cancel for someone else that way.
     */
    public static function byEmail(string $email): ?User
    {
        $user = User::query()->withoutAgencyHubAccounts()->where('email', $email)->first();

        return $user !== null && mb_strtolower($user->email) === mb_strtolower($email) ? $user : null;
    }
}
