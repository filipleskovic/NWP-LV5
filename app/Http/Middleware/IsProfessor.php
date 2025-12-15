<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class IsProfessor
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        if (auth()->check() && auth()->user()->role === 'Professor') {
            return $next($request);
        }

        abort(403); // Forbidden ako nije profesor
    }
}
