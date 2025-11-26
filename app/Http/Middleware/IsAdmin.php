<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check() && auth()->user()->rol === 'administrador') {
            return $next($request);
        }

        // return redirect('/')->with('error', 'No tienes permisos para acceder a esta página.');
        abort(403, 'No tienes permisos para acceder a esta página.');
    }
}