<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Recordatorio;
use App\Models\Paciente;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RecordatorioController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Recordatorio::with('paciente')->get());
    }

    public function indexByPaciente(Paciente $paciente): JsonResponse
    {
        return response()->json(Recordatorio::where('id_paciente', $paciente->id)->get());
    }

    public function marcarTomado(Recordatorio $recordatorio): JsonResponse
    {
        $recordatorio->update(['estado' => 'tomado']);
        return response()->json($recordatorio);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id_paciente' => 'required|exists:pacientes,id',
            'titulo' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'fecha_hora' => 'required|date',
            'estado' => 'nullable|string|max:50',
        ]);
        $recordatorio = Recordatorio::create($validated);
        return response()->json($recordatorio, 201);
    }

    public function show(Recordatorio $recordatorio): JsonResponse
    {
        return response()->json($recordatorio->load('paciente'));
    }

    public function update(Request $request, Recordatorio $recordatorio): JsonResponse
    {
        $validated = $request->validate([
            'titulo' => 'sometimes|string|max:255',
            'descripcion' => 'nullable|string',
            'fecha_hora' => 'sometimes|date',
            'estado' => 'nullable|string|max:50',
        ]);
        $recordatorio->update($validated);
        return response()->json($recordatorio);
    }

    public function destroy(Recordatorio $recordatorio): JsonResponse
    {
        $recordatorio->delete();
        return response()->json(null, 204);
    }
}
