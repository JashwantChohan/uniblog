<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    /**
     * Only let administrators through.
     * Everyone else gets a "403 Forbidden" error page.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user() || ! $request->user()->isAdmin()) {
            abort(403, 'Only administrators can open this page.');
        }

        // The user is an admin: continue to the page
        return $next($request);
    }
}
