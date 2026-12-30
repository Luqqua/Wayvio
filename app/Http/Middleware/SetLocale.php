<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;

class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        $supported = array_values(array_filter((array) config('app.supported_locales', []), 'strlen'));
        $locale = null;

        if (Auth::check()) {
            $userLocale = Auth::user()->locale;
            if ($userLocale && $this->isSupportedLocale($userLocale, $supported)) {
                $locale = $this->normalizeLocale($userLocale, $supported);
            }
        }

        if (!$locale) {
            // Manual language switch via ?lang=xx — persist in session for guests
            $langParam = $request->query('lang');
            if (is_string($langParam) && $this->isSupportedLocale($langParam, $supported)) {
                $normalized = $this->normalizeLocale($langParam, $supported);
                session(['preferred_locale' => $normalized]);
                $locale = $normalized;
            } elseif (session()->has('preferred_locale')) {
                $sessionLocale = session('preferred_locale');
                if ($this->isSupportedLocale($sessionLocale, $supported)) {
                    $locale = $this->normalizeLocale($sessionLocale, $supported);
                }
            }
        }

        if (!$locale) {
            $locale = self::browserLocale($request);
        }

        $request->attributes->set('locale', $locale);
        App::setLocale($locale);

        return $next($request);
    }

    /**
     * The language of the browser, as far as the app speaks it.
     */
    public static function browserLocale(Request $request): string
    {
        $supported = array_values(array_filter((array) config('app.supported_locales', []), 'strlen'));
        $supportedMap = self::supportedLocaleMap($supported);

        foreach ($request->getLanguages() as $language) {
            $normalized = strtolower($language);
            if (isset($supportedMap[$normalized])) {
                return $supportedMap[$normalized];
            }

            $base = strtolower(strtok($normalized, '-'));
            if ($base && isset($supportedMap[$base])) {
                return $supportedMap[$base];
            }
        }

        return (string) config('app.fallback_locale', 'en');
    }

    private function isSupportedLocale(string $locale, array $supported): bool
    {
        $supportedMap = self::supportedLocaleMap($supported);
        $normalized = strtolower($locale);

        return isset($supportedMap[$normalized]);
    }

    private function normalizeLocale(string $locale, array $supported): string
    {
        $supportedMap = self::supportedLocaleMap($supported);
        $normalized = strtolower($locale);

        return $supportedMap[$normalized] ?? $locale;
    }

    private static function supportedLocaleMap(array $supported): array
    {
        $map = [];
        foreach ($supported as $locale) {
            $map[strtolower($locale)] = $locale;
        }

        return $map;
    }
}
