<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SoloCelular
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Detectar si el User-Agent contiene palabras clave de dispositivos móviles
        if ($request->userAgent() && preg_match('/Mobile|Android|iPhone/i', $request->userAgent())) {
            return redirect('/movil');
        }

        return $next($request);
    }
}