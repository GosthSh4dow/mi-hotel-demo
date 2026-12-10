<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EsAdministrador
{
    public function handle(Request $peticion, Closure $siguiente): Response
    {
        if (! $peticion->user() || ! $peticion->user()->esAdmin()) {
            abort(403, 'Sin permiso');
        }

        return $siguiente($peticion);
    }
}
