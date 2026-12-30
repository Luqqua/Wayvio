<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * For public forms that only have plain fields. A field sent as an array counts as missing, so that it gets the usual
 * message instead of an error 500 when the form shows it again.
 */
class DropArrayInput
{
    public function handle(Request $request, Closure $next): Response
    {
        foreach ([$request->query, $request->request] as $fields) {
            $fields->replace(array_filter($fields->all(), static fn (mixed $value): bool => ! is_array($value)));
        }

        return $next($request);
    }
}
