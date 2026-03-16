<?php

namespace App\Http\Controllers\Api;

use App\Mail\PasswordResetCodeMail;
use App\Models\Usuario;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class PasswordResetController extends Controller
{
    private const CODE_EXPIRY_MINUTES = 15;

    public function forgotPassword(Request $request): JsonResponse
    {
        $request->validate([
            'email' => 'required_without:correo_electronico|nullable|email',
            'correo_electronico' => 'required_without:email|nullable|email',
        ]);

        $email = $request->input('correo_electronico') ?? $request->input('email');
        if (empty($email)) {
            return response()->json(['message' => 'El campo correo electrónico es obligatorio.', 'errors' => ['correo_electronico' => ['El campo correo electrónico es obligatorio.']]], 422);
        }

        $usuario = Usuario::where('correo_electronico', $email)->first();
        if (!$usuario) {
            return response()->json(['message' => 'No pudimos enviar el código.'], 400);
        }

        $code = (string) random_int(1000, 9999);

        try {
            $expiresAt = now()->addMinutes(self::CODE_EXPIRY_MINUTES);
            DB::table('password_reset_codes')->where('correo_electronico', $email)->delete();
            DB::table('password_reset_codes')->insert([
                'correo_electronico' => $email,
                'code' => $code,
                'expires_at' => $expiresAt,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            Mail::to($email)->send(new PasswordResetCodeMail($code));
        } catch (\Throwable $e) {
            Log::error('Error al enviar correo de recuperación: ' . $e->getMessage(), [
                'exception' => $e,
                'email' => $email,
            ]);
            return response()->json(['message' => 'No se pudo enviar el correo.'], 500);
        }

        return response()->json(['message' => 'Código enviado a tu correo.']);
    }

    public function resetPassword(Request $request): JsonResponse
    {
        $request->validate([
            'codigo' => 'nullable|string|size:4',
            'code' => 'nullable|string|size:4',
            'token' => 'nullable|string|size:4',
            'email' => 'required_without:correo_electronico|nullable|email',
            'correo_electronico' => 'required_without:email|nullable|email',
            'password' => 'required|confirmed|min:8',
        ]);

        $email = $request->input('correo_electronico') ?? $request->input('email');
        $codigo = $request->input('codigo') ?? $request->input('code') ?? $request->input('token');
        if (empty($email) || empty($codigo)) {
            return response()->json(['message' => 'Correo y código son obligatorios.'], 422);
        }

        $row = DB::table('password_reset_codes')
            ->where('correo_electronico', $email)
            ->where('code', $codigo)
            ->where('expires_at', '>', now())
            ->first();

        if (!$row) {
            return response()->json(['message' => 'Código inválido o expirado.'], 400);
        }

        $usuario = Usuario::where('correo_electronico', $email)->first();
        if (!$usuario) {
            return response()->json(['message' => 'Código inválido o expirado.'], 400);
        }

        $usuario->forceFill(['password' => bcrypt($request->password)])->save();
        DB::table('password_reset_codes')->where('correo_electronico', $email)->delete();

        return response()->json(['message' => 'Contraseña actualizada.']);
    }
}
