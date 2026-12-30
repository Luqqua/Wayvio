<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * For the pages of the account. A list in a plain field turns the whole request down, because a field that is only left
 * out would be saved as empty. Fields that really are lists are named as parameters of the middleware.
 */
class RejectArrayInput
{
    public function handle(Request $request, Closure $next, string ...$lists): Response
    {
        foreach ([$request->query->all(), $request->request->all(), $request->allFiles()] as $fields) {
            abort_if(array_diff(array_keys(array_filter($fields, 'is_array')), $lists) !== [], 400);
        }

        return $next($request);
    }
}
