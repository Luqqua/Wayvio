<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureTwoFactorVerified
{
    public function handle(Request $request, Closure $next)
    {
        if (self::isOpen($request)) {
            return redirect()->route('two-factor.challenge');
        }

        if ($request->user() && ! $request->user()->two_factor_enabled) {
            $request->session()->forget(['two_factor_user_id', 'two_factor_passed']);
        }

        return $next($request);
    }

    /**
     * The password was right, but the second factor is still missing.
     */
    public static function isOpen(Request $request): bool
    {
        $user = $request->user();

        return $user?->two_factor_enabled
            && ($request->session()->get('two_factor_user_id') !== $user->id || $request->session()->get('two_factor_passed') !== true);
    }
}
