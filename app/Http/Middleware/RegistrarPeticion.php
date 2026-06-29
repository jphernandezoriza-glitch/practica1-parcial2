<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RegistrarPeticion
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Captura el tiempo exacto en que llega la petición
        $inicio = microtime(true);
        
        // 2. Deja que la petición continúe su curso hacia la aplicación
        $response = $next($request);
        
        // 3. Calcula cuánto tiempo tardó en procesarse
        $tiempo = round((microtime(true) - $inicio) * 1000, 2);
 
        // 4. Guarda todos los datos en el archivo de registro (log)
        \Log::info('Petición registrada', [
            'metodo' => $request->method(),
            'url'    => $request->fullUrl(),
            'ip'     => $request->ip(),
            'tiempo' => $tiempo . 'ms',
            'status' => $response->getStatusCode(),
        ]);
 
        return $response;
    }
}