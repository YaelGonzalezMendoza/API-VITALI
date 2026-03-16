<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Rol;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RolController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Rol::orderBy('nombre')->get());
    }

    public function show(Rol $role): JsonResponse
    {
        return response()->json($role);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate(['nombre' => 'required|string|max:50']);
        $rol = Rol::create($validated);
        return response()->json($rol, 201);
    }

    public function update(Request $request, Rol $role): JsonResponse
    {
        $validated = $request->validate(['nombre' => 'sometimes|string|max:50']);
        $role->update($validated);
        return response()->json($role);
    }

    public function destroy(Rol $role): JsonResponse
    {
        $role->delete();
        return response()->json(null, 204);
    }
}
