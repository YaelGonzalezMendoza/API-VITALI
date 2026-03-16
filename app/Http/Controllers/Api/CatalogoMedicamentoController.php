<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CatalogoMedicamento;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CatalogoMedicamentoController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(CatalogoMedicamento::orderBy('nombre')->get());
    }

    public function show(CatalogoMedicamento $catalogo_medicamento): JsonResponse
    {
        return response()->json($catalogo_medicamento);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'presentacion' => 'nullable|string|max:100',
            'descripcion' => 'nullable|string',
        ]);
        $item = CatalogoMedicamento::create($validated);
        return response()->json($item, 201);
    }

    public function update(Request $request, CatalogoMedicamento $catalogo_medicamento): JsonResponse
    {
        $validated = $request->validate([
            'nombre' => 'sometimes|string|max:255',
            'presentacion' => 'nullable|string|max:100',
            'descripcion' => 'nullable|string',
        ]);
        $catalogo_medicamento->update($validated);
        return response()->json($catalogo_medicamento);
    }

    public function destroy(CatalogoMedicamento $catalogo_medicamento): JsonResponse
    {
        $catalogo_medicamento->delete();
        return response()->json(null, 204);
    }
}
