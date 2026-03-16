<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cita;
use App\Models\Paciente;
use App\Models\Medico;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CitaController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Cita::with(['paciente', 'medico'])->get());
    }

    public function indexByPaciente(Paciente $paciente): JsonResponse
    {
        return response()->json(Cita::where('id_paciente', $paciente->id)->with(['medico', 'medico.usuario'])->get());
    }

    public function indexByMedico(Medico $medico): JsonResponse
    {
        return response()->json(Cita::where('id_medico', $medico->id)->with('paciente')->get());
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id_paciente' => 'required|exists:pacientes,id',
            'id_medico' => 'required|exists:medicos,id',
            'fecha_hora' => 'required|date',
            'estado' => 'nullable|string|max:50',
            'motivo' => 'nullable|string',
        ]);
        $validated['created_at'] = now();
        $cita = Cita::create($validated);
        return response()->json($cita->load(['paciente', 'medico']), 201);
    }

    public function show(Cita $cita): JsonResponse
    {
        return response()->json($cita->load(['paciente', 'medico']));
    }

    public function update(Request $request, Cita $cita): JsonResponse
    {
        $validated = $request->validate([
            'fecha_hora' => 'sometimes|date',
            'estado' => 'nullable|string|max:50',
            'motivo' => 'nullable|string',
            'oculto_paciente' => 'sometimes|boolean',
            'oculto_medico' => 'sometimes|boolean',
            'oculto_historial_paciente' => 'sometimes|boolean',
        ]);
        $cita->update($validated);
        return response()->json($cita->fresh(['paciente', 'medico']));
    }

    public function destroy(Cita $cita): JsonResponse
    {
        $cita->delete();
        return response()->json(null, 204);
    }
}
