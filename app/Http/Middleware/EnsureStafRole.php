<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureStafRole
{
    /**
     * Usage: ->middleware('staf:kasir,dapur')
     * Admins always pass. Staff pass only when their staf_role is listed.
     */
    public function handle(Request $request, Closure $next, string ...$stafRoles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if ($user->isAdmin()) {
            return $next($request);
        }

        if ($user->isStaf() && in_array($user->stafRole(), $stafRoles, true)) {
            return $next($request);
        }

        abort(403, 'Anda tidak memiliki akses ke halaman ini.');
    }
}
