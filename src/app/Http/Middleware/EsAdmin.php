<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EsAdmin
{
    /**
     * Deja pasar la petición solo si el usuario conectado es administrador.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // $request->user() es el usuario con la sesión iniciada (o null)
        if (! $request->user() || ! $request->user()->isAdmin()) {
            abort(403, 'Solo el administrador puede hacer esto.');
        }

        // Si es admin, la petición sigue hacia el controlador
        return $next($request);
    }
}
