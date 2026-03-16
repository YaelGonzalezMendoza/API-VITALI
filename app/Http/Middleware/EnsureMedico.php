<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureMedico
{
    public function handle(Request $request, Closure $next): Response
    {
        $usuario = $request->user();
        $medico = $usuario?->medico;

        if (! $medico) {
            return response()->json([
                'message' => 'Acceso denegado. Se requiere perfil de médico.',
            ], 403);
        }

        $request->merge(['_medico' => $medico]);

        return $next($request);
    }
}
