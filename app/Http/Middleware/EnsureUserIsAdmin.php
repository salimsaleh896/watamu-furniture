<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (!$user || ((int) $user->id !== 1 && empty($user->is_admin))) {
            abort(403, 'Unauthorized admin access.');
        }

        return $next($request);
    }
}
