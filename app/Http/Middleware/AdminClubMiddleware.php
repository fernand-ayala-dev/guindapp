<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminClubMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle($request, Closure $next)
{
    $user = auth()->user();

    if (!$user || !$user->hasRole('Administrador')) {
        abort(403);
    }

    if (!$user->club_id) {
        abort(403, 'Usuario sin club asignado');
    }

    return $next($request);
}
}
