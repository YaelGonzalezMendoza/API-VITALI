<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CitaController;
use App\Http\Controllers\Api\CatalogoMedicamentoController;
use App\Http\Controllers\Api\DetalleRecetaController;
use App\Http\Controllers\Api\EspecialidadController;
use App\Http\Controllers\Api\MedicoController;
use App\Http\Controllers\Api\PacienteController;
use App\Http\Controllers\Api\PasswordResetController;
use App\Http\Controllers\Api\RecetaController;
use App\Http\Controllers\Api\RecordatorioController;
use App\Http\Controllers\Api\RolController;
use App\Http\Controllers\Api\UsuarioController;
use Illuminate\Support\Facades\Route;

// Public
Route::post('login', [AuthController::class, 'login']);
Route::post('register', [AuthController::class, 'register']);
Route::post('forgot-password', [PasswordResetController::class, 'forgotPassword']);
Route::post('reset-password', [PasswordResetController::class, 'resetPassword']);
Route::get('medicos', [MedicoController::class, 'index']);
Route::get('medicos-debug', function () {
    $count = \App\Models\Medico::count();
    $medicos = \App\Models\Medico::with(['usuario', 'especialidad'])->orderBy('id')->get();
    return response()->json([
        'tabla' => 'medicos',
        'total_registros' => $count,
        'data' => $medicos,
        'medicos' => $medicos,
    ]);
});
Route::get('medicos/{medico}', [MedicoController::class, 'show']);
Route::get('roles', [RolController::class, 'index']);
Route::get('especialidades', [EspecialidadController::class, 'index']);
Route::get('catalogo-medicamentos', [CatalogoMedicamentoController::class, 'index']);
Route::get('catalogo-medicamentos/{catalogo_medicamento}', [CatalogoMedicamentoController::class, 'show']);

// Protected (Bearer token)
Route::middleware('auth.api')->group(function () {
    Route::get('me', [AuthController::class, 'me']);
    Route::put('user', [AuthController::class, 'updateProfile']);
    Route::post('logout', [AuthController::class, 'logout']);
    Route::post('citas', [CitaController::class, 'store']);
    Route::get('citas/paciente/{paciente}', [CitaController::class, 'indexByPaciente']);
    Route::get('recetas/paciente/{paciente}', [RecetaController::class, 'indexByPaciente']);
    Route::get('recordatorios/{paciente}', [RecordatorioController::class, 'indexByPaciente']);
    Route::get('pacientes', [PacienteController::class, 'index']);
    Route::get('citas/medico/{medico}', [CitaController::class, 'indexByMedico']);
    Route::post('recetas', [RecetaController::class, 'store']);
    Route::post('roles', [RolController::class, 'store']);
    Route::get('roles/{role}', [RolController::class, 'show']);
    Route::put('roles/{role}', [RolController::class, 'update']);
    Route::delete('roles/{role}', [RolController::class, 'destroy']);
    Route::apiResource('usuarios', UsuarioController::class);
    Route::apiResource('especialidades', EspecialidadController::class)->except(['index']);
    Route::apiResource('pacientes', PacienteController::class);
    Route::apiResource('medicos', MedicoController::class)->except(['index', 'show']);
    Route::apiResource('citas', CitaController::class);
    Route::apiResource('recetas', RecetaController::class);
    Route::apiResource('catalogo-medicamentos', CatalogoMedicamentoController::class)->except(['index', 'show']);
    Route::get('recetas/{receta}/detalles', [DetalleRecetaController::class, 'index']);
    Route::post('recetas/{receta}/detalles', [DetalleRecetaController::class, 'store']);
    Route::apiResource('detalles-receta', DetalleRecetaController::class)->except(['index', 'store']);
    Route::patch('recordatorios/{recordatorio}/marcar-tomado', [RecordatorioController::class, 'marcarTomado'])->name('recordatorios.marcar-tomado');
    Route::apiResource('recordatorios', RecordatorioController::class);
});
