<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureMasterAdministrator
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless($request->user()?->is_active && $request->user()?->isMasterAdmin(), 403, 'Esta acción es exclusiva para el administrador maestro.');

        return $next($request);
    }
}
