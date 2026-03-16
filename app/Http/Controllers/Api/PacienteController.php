<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Paciente;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PacienteController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Paciente::with('usuario')->get());
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate(['id_usuario' => 'required|exists:usuarios,id']);
        $paciente = Paciente::create($validated);
        return response()->json($paciente->load('usuario'), 201);
    }

    public function show(Paciente $paciente): JsonResponse
    {
        return response()->json($paciente->load('usuario'));
    }

    public function update(Request $request, Paciente $paciente): JsonResponse
    {
        $paciente->update($request->only(['id_usuario']));
        return response()->json($paciente->fresh('usuario'));
    }

    public function destroy(Paciente $paciente): JsonResponse
    {
        $paciente->delete();
        return response()->json(null, 204);
    }
}
