<?php

namespace Morcen\Omni\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\Response;

class AuthorizeOmni
{
    public function handle(Request $request, Closure $next): Response
    {
        Gate::authorize('viewOmni');

        return $next($request);
    }
}
