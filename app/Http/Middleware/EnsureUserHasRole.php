<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // Si no está logueado, directo al login
        if (! $request->user()) {
            return redirect()->route('login')->with('error', 'Debes iniciar sesión.');
        }

        //Use https://laravel.com/docs/13.x/middleware#middleware-parameters
        if (! $request->user()->hasRole($role)) {
            // Si es un cliente queriendo entrar al panel de admin, lo mandamos a la Home con error
            return redirect()->route('frontend.home')->with('error', 'No tienes permisos para estar en esta página.');
        }

        return $next($request);
    }
}
