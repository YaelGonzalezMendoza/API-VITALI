<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Usuario\StoreUsuarioRequest;
use App\Http\Requests\Usuario\UpdateUsuarioRequest;
use App\Models\Usuario;
use App\Services\UsuarioService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UsuarioController extends Controller
{
    public function __construct(
        private UsuarioService $usuarioService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $idRol = $request->has('id_rol') ? $request->integer('id_rol') : null;
        $usuarios = $request->has('paginate') && $request->paginate
            ? $this->usuarioService->getPaginated($request->integer('per_page', 15), $idRol)
            : $this->usuarioService->getAll($idRol);

        return response()->json($usuarios);
    }

    public function store(StoreUsuarioRequest $request): JsonResponse
    {
        $usuario = $this->usuarioService->create($request->validated());
        return response()->json($usuario->load('rol'), 201);
    }

    public function show(Usuario $usuario): JsonResponse
    {
        $usuario = $this->usuarioService->find($usuario->id) ?? $usuario->load(['rol', 'paciente', 'medico']);
        return response()->json($usuario);
    }

    public function update(UpdateUsuarioRequest $request, Usuario $usuario): JsonResponse
    {
        $usuario = $this->usuarioService->update($usuario, $request->validated());
        return response()->json($usuario);
    }

    public function destroy(Usuario $usuario): JsonResponse
    {
        $this->usuarioService->delete($usuario);
        return response()->json(null, 204);
    }
}
