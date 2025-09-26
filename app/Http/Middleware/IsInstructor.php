<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class IsInstructor
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check() || !auth()->user()->instructor) {
            abort(403, 'Access denied. Instructor privileges required.');
        }

        return $next($request);
    }
}