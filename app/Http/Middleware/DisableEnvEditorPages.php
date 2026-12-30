<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * The env editor package always registers its pages, which show, change and download the .env file.
 * Only its facade is used here, so the pages answer 404 for everyone.
 */
class DisableEnvEditorPages
{
    public function handle(Request $request, Closure $next): Response
    {
        abort(404);
    }
}
