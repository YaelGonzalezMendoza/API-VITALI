<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Receta;
use App\Models\Paciente;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RecetaController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Receta::with(['paciente', 'medico'])->get());
    }

    public function indexByPaciente(Paciente $paciente): JsonResponse
    {
        return response()->json(Receta::where('id_paciente', $paciente->id)->with(['medico', 'medico.usuario', 'detalles'])->get());
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id_paciente' => 'required_without:paciente_id|nullable|exists:pacientes,id',
            'paciente_id' => 'required_without:id_paciente|nullable|exists:pacientes,id',
            'id_medico' => 'required_without:medico_id|nullable|exists:medicos,id',
            'medico_id' => 'required_without:id_medico|nullable|exists:medicos,id',
            'diagnostico' => 'required|string|max:150',
            'observaciones' => 'nullable|string',
            'fecha_emision' => 'nullable|date',
        ]);

        $idPaciente = $validated['id_paciente'] ?? $validated['paciente_id'] ?? null;
        $idMedico = $validated['id_medico'] ?? $validated['medico_id'] ?? null;

        if (! $idPaciente || ! $idMedico) {
            return response()->json(['message' => 'Se requieren id_paciente e id_medico (o paciente_id y medico_id).'], 422);
        }

        $receta = Receta::create([
            'id_paciente' => $idPaciente,
            'id_medico' => $idMedico,
            'diagnostico' => $validated['diagnostico'],
            'observaciones' => $validated['observaciones'] ?? null,
            'fecha_emision' => $validated['fecha_emision'] ?? now()->toDateString(),
            'created_at' => now(),
        ]);

        return response()->json($receta->load(['paciente', 'medico']), 201);
    }

    public function show(Receta $receta): JsonResponse
    {
        return response()->json($receta->load(['paciente', 'medico', 'detalles']));
    }

    public function update(Request $request, Receta $receta): JsonResponse
    {
        $validated = $request->validate([
            'diagnostico' => 'nullable|string|max:150',
            'observaciones' => 'nullable|string',
            'fecha_emision' => 'nullable|date',
            'estado' => 'nullable|string|max:50',
            'oculto_paciente' => 'sometimes|boolean',
            'oculto_medico' => 'sometimes|boolean',
            'oculto_historial_paciente' => 'sometimes|boolean',
        ]);
        $receta->update($validated);
        return response()->json($receta->fresh(['paciente', 'medico']));
    }

    public function destroy(Receta $receta): JsonResponse
    {
        $receta->delete();
        return response()->json(null, 204);
    }
}
