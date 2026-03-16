<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Medico;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MedicoController extends Controller
{
    public function index(): JsonResponse
    {
        $medicos = Medico::query()
            ->with(['usuario', 'especialidad'])
            ->orderBy('id')
            ->get();
        return response()->json([
            'data' => $medicos,
            'medicos' => $medicos,
        ]);
    }

    public function show(Medico $medico): JsonResponse
    {
        return response()->json($medico->load(['usuario', 'especialidad']));
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id_usuario' => 'required|exists:usuarios,id',
            'id_especialidad' => 'nullable|exists:especialidades,id',
            'especialidad_texto' => 'nullable|string|max:255',
            'cedula_profesional' => 'nullable|string|max:50',
            'nombre_clinica' => 'nullable|string|max:255',
            'verificado' => 'nullable|boolean',
        ]);
        $medico = Medico::create($validated);
        return response()->json($medico->load(['usuario', 'especialidad']), 201);
    }

    public function update(Request $request, Medico $medico): JsonResponse
    {
        $validated = $request->validate([
            'id_especialidad' => 'nullable|exists:especialidades,id',
            'especialidad_texto' => 'nullable|string|max:255',
            'cedula_profesional' => 'nullable|string|max:50',
            'nombre_clinica' => 'nullable|string|max:255',
            'verificado' => 'nullable|boolean',
        ]);
        $medico->update($validated);
        return response()->json($medico->fresh(['usuario', 'especialidad']));
    }

    public function destroy(Medico $medico): JsonResponse
    {
        $medico->delete();
        return response()->json(null, 204);
    }
}
