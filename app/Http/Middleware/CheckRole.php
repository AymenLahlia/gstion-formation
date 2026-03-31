<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     * Usage: ->middleware('role:super_admin,admin')
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('show.login');
        }

        $requestedRoles = collect($roles)
            ->flatMap(fn (string $role) => preg_split('/[|,]/', $role, -1, PREG_SPLIT_NO_EMPTY))
            ->values()
            ->all();

        if (! $user->hasAnyRole($requestedRoles)) {
            abort(403, 'Accès refusé. Vous n\'avez pas les permissions nécessaires.');
        }

        return $next($request);
    }
}
