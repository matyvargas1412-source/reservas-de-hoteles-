<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureHotelStaff
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        abort_unless($user?->is_active && $user->canAccessPanel(), 403, 'Solo una cuenta activa asignada a un hotel puede entrar al panel.');

        return $next($request);
    }
} 
