<?php

namespace App\Http\Middleware;

use App\Models\Usuario;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateWithToken
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken();

        if (! $token) {
            return response()->json(['message' => 'Token no proporcionado.'], 401);
        }

        $hashedToken = hash('sha256', $token);
        $usuario = Usuario::where('api_token', $hashedToken)->first();

        if (! $usuario) {
            return response()->json(['message' => 'Token inválido o expirado.'], 401);
        }

        $request->setUserResolver(fn () => $usuario);

        return $next($request);
    }
}
