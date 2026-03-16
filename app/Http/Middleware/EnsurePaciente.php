<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePaciente
{
    public function handle(Request $request, Closure $next): Response
    {
        $usuario = $request->user();
        $paciente = $usuario?->paciente;

        if (! $paciente) {
            return response()->json([
                'message' => 'Acceso denegado. Se requiere perfil de paciente.',
            ], 403);
        }

        $request->merge(['_paciente' => $paciente]);

        return $next($request);
    }
}
