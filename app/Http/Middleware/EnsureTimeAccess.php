<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTimeAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! auth()->check()) {
            return redirect()->route('staff.login');
        }

        if (! auth()->user()->isTimeManager()) {
            abort(403);
        }

        return $next($request);
    }
}
