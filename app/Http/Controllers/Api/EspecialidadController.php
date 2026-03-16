<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Especialidad;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EspecialidadController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Especialidad::orderBy('nombre')->get());
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate(['nombre' => 'required|string|max:100']);
        $especialidad = Especialidad::create($validated);
        return response()->json($especialidad, 201);
    }

    public function show(Especialidad $especialidad): JsonResponse
    {
        return response()->json($especialidad);
    }

    public function update(Request $request, Especialidad $especialidad): JsonResponse
    {
        $validated = $request->validate(['nombre' => 'sometimes|string|max:100']);
        $especialidad->update($validated);
        return response()->json($especialidad);
    }

    public function destroy(Especialidad $especialidad): JsonResponse
    {
        $especialidad->delete();
        return response()->json(null, 204);
    }
}
