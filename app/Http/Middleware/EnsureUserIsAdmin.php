<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        abort_unless($user?->is_admin, 403);

        if (! $user->two_factor_confirmed_at) {
            return redirect()->route('profile.show')->banner(
                __('Por seguridad, activa la verificación en dos pasos antes de usar herramientas de administrador.')
            );
        }

        return $next($request);
    }
}
