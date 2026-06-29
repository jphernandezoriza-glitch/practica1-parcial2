<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerificarRol
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string $rol): Response
    {
        // 1. Verificar si el usuario está autenticado
        if (!auth()->check()) {
            return redirect('/login');
        }

        // 2. Verificar si el usuario tiene el rol requerido
        // Nota: Asegúrate de que tu modelo User tenga la columna 'rol'
        if (auth()->user()->rol !== $rol) {
            abort(403, 'Acceso denegado: no tienes el rol requerido.');
        }

        return $next($request);
    }
}