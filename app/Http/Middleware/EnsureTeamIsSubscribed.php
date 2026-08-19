<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTeamIsSubscribed
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->is_admin) {
            return $next($request);
        }

        $team = $request->user()?->currentTeam;

        if (! $team || ! $team->subscribed('default') && ! $team->onTrial('default')) {
            return redirect()->route('subscription.checkout');
        }

        return $next($request);
    }
}
