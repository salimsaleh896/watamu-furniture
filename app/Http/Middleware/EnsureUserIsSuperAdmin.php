<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureUserIsSuperAdmin
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (!$user || (int) $user->id !== 1) {
            abort(403, 'Unauthorized Super Admin access.');
        }

        return $next($request);
    }
}