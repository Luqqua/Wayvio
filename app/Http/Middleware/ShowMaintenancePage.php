<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Covers the public pages with the maintenance page while MAINTENANCE_MODE is on.
 * Asked on every request, because in production the routes and the config are cached.
 */
class ShowMaintenancePage
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! config('app.maintenance_mode')) {
            return $next($request);
        }

        return response()->view('maintenance', [], Response::HTTP_SERVICE_UNAVAILABLE);
    }
}
