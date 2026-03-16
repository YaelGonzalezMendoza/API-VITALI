<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Ruta que usa Laravel al enviar el correo de recuperación de contraseña (nombre requerido por la notificación).
Route::get('reset-password/{token}', function (Request $request, string $token) {
    $email = $request->query('email');
    return response()->json([
        'message' => 'Abre la app Vitali e ingresa este enlace o el código que recibiste por correo.',
        'token' => $token,
        'email' => $email,
    ]);
})->name('password.reset');
