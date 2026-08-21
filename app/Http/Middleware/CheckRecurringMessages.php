<?php

namespace App\Http\Middleware;

use App\Services\MessageAutomationService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class CheckRecurringMessages
{
    /**
     * Sin un cron real en Railway (bloqueado por el límite del plan gratuito),
     * cada carga de página del equipo revisa si algún mensaje recurrente ya
     * venció, con un throttle de una hora para no repetir el escaneo en cada request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $team = $request->user()?->currentTeam;

        if ($team) {
            $cacheKey = "recurring-messages-checked:{$team->id}";

            if (! Cache::has($cacheKey)) {
                Cache::put($cacheKey, true, now()->addHour());
                app(MessageAutomationService::class)->dispatchDueRecurringMessages($team->id);
            }
        }

        return $next($request);
    }
}
