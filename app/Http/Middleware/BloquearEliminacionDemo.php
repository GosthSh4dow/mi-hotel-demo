<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BloquearEliminacionDemo
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! config('demo.bloquear_eliminar', true)) {
            return $next($request);
        }

        if ($request->isMethod('delete')) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Función desactivada en modo demo. Contáctanos por WhatsApp para la versión completa.'], 403);
            }

            return back()->with('error', 'Función desactivada en modo demo. Ningún usuario puede eliminar. Contáctanos por WhatsApp para la versión completa.');
        }

        return $next($request);
    }
}
