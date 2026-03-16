<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(
        private AuthService $authService
    ) {}

    public function login(LoginRequest $request): JsonResponse
    {
        $result = $this->authService->login($request->correo_electronico, $request->password);

        return response()->json([
            'message' => 'Inicio de sesión exitoso.',
            'token' => $result['token'],
            'user' => $result['usuario'],
            'token_type' => 'Bearer',
        ]);
    }

    public function register(RegisterRequest $request): JsonResponse
    {
        $result = $this->authService->register($request->validated());

        return response()->json([
            'message' => 'Registro exitoso.',
            'token' => $result['token'],
            'user' => $result['usuario'],
            'token_type' => 'Bearer',
        ], 201);
    }

    public function logout(Request $request): JsonResponse
    {
        $usuario = $request->user();

        if ($usuario) {
            $this->authService->logout($usuario);
        }

        return response()->json([
            'message' => 'Sesión cerrada correctamente.',
        ]);
    }

    public function me(Request $request): JsonResponse
    {
        $usuario = $request->user();

        if (! $usuario) {
            return response()->json([
                'message' => 'No autenticado.',
            ], 401);
        }

        return response()->json([
            'user' => $this->authService->getAuthenticatedUser($usuario),
        ]);
    }

    public function updateProfile(Request $request): JsonResponse
    {
        $usuario = $request->user();

        if (! $usuario) {
            return response()->json(['message' => 'No autenticado.'], 401);
        }

        $validated = $request->validate([
            'nombre' => ['sometimes', 'string', 'max:100'],
            'apellido_paterno' => ['sometimes', 'string', 'max:100'],
            'apellido_materno' => ['nullable', 'string', 'max:100'],
            'fecha_de_nacimiento' => ['sometimes', 'date_format:Y-m-d'],
            'curp' => ['sometimes', 'nullable', 'string', 'max:18'],
            'correo_electronico' => ['sometimes', 'email', 'max:150', 'unique:usuarios,correo_electronico,' . $usuario->id],
        ]);

        if (empty($validated)) {
            return response()->json([
                'message' => 'Perfil actualizado.',
                'user' => $this->authService->getAuthenticatedUser($usuario),
            ]);
        }

        $updated = $this->authService->updateProfile($usuario, $validated);

        return response()->json([
            'message' => 'Perfil actualizado.',
            'user' => $updated->makeHidden(['api_token', 'password']),
        ]);
    }
}
