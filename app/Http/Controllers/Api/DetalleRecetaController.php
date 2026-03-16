<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DetalleReceta;
use App\Models\Receta;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DetalleRecetaController extends Controller
{
    public function index(Receta $receta): JsonResponse
    {
        return response()->json($receta->detalles()->with('medicamento')->get());
    }

    public function store(Request $request, Receta $receta): JsonResponse
    {
        $validated = $request->validate([
            'id_medicamento' => 'nullable|exists:medicamentos,id',
            'medicamento' => 'nullable|string|max:255',
            'dosis' => 'nullable|string|max:255',
            'frecuencia' => 'nullable|string|max:255',
            'duracion' => 'nullable|string|max:255',
            'indicaciones' => 'nullable|string',
        ]);

        $idMedicamento = $validated['id_medicamento'] ?? null;
        $medicamentoNombre = isset($validated['medicamento']) ? trim($validated['medicamento']) : null;

        if (! $idMedicamento && (null === $medicamentoNombre || '' === $medicamentoNombre)) {
            return response()->json([
                'message' => 'Se requiere id_medicamento o medicamento (nombre del medicamento en texto).',
            ], 422);
        }

        $detalle = DetalleReceta::create([
            'id_receta' => $receta->id,
            'id_medicamento' => $idMedicamento,
            'medicamento_nombre' => $medicamentoNombre ?: null,
            'dosis' => $validated['dosis'] ?? null,
            'frecuencia' => $validated['frecuencia'] ?? null,
            'duracion' => $validated['duracion'] ?? null,
            'indicaciones' => $validated['indicaciones'] ?? null,
        ]);

        return response()->json($detalle->load('medicamento'), 201);
    }

    public function show(DetalleReceta $detalles_recetum): JsonResponse
    {
        return response()->json($detalles_recetum->load(['receta', 'medicamento']));
    }

    public function update(Request $request, DetalleReceta $detalles_recetum): JsonResponse
    {
        $validated = $request->validate([
            'id_medicamento' => 'nullable|exists:medicamentos,id',
            'medicamento' => 'nullable|string|max:255',
            'dosis' => 'nullable|string|max:255',
            'frecuencia' => 'nullable|string|max:255',
            'duracion' => 'nullable|string|max:255',
            'indicaciones' => 'nullable|string',
        ]);
        $data = array_filter([
            'id_medicamento' => $validated['id_medicamento'] ?? null,
            'medicamento_nombre' => isset($validated['medicamento']) ? trim($validated['medicamento']) : null,
            'dosis' => $validated['dosis'] ?? null,
            'frecuencia' => $validated['frecuencia'] ?? null,
            'duracion' => $validated['duracion'] ?? null,
            'indicaciones' => $validated['indicaciones'] ?? null,
        ], fn ($v) => null !== $v);
        $detalles_recetum->update($data);
        return response()->json($detalles_recetum->fresh('medicamento'));
    }

    public function destroy(DetalleReceta $detalles_recetum): JsonResponse
    {
        $detalles_recetum->delete();
        return response()->json(null, 204);
    }
}
