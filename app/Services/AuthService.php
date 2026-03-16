<?php

namespace App\Services;

use App\Models\Medico;
use App\Models\Rol;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthService
{
    public function login(string $correoElectronico, string $password): array
    {
        $correo = trim($correoElectronico);
        $usuario = Usuario::where('correo_electronico', $correo)->first();

        if (! $usuario) {
            throw ValidationException::withMessages([
                'correo_electronico' => ['Las credenciales proporcionadas no son correctas.'],
            ]);
        }

        $passwordHash = $usuario->getAuthPassword();
        if (! Hash::check($password, $passwordHash)) {
            throw ValidationException::withMessages([
                'correo_electronico' => ['Las credenciales proporcionadas no son correctas.'],
            ]);
        }

        if (strtolower($usuario->estado ?? '') === 'inactivo') {
            abort(403, 'Tu cuenta está desactivada. Contacta al administrador.');
        }

        $token = $usuario->createToken();

        return [
            'usuario' => $usuario->load(['rol', 'paciente', 'medico'])->makeHidden(['api_token', 'password']),
            'token' => $token,
        ];
    }

    public function register(array $data): array
    {
        $data['fecha_registro'] = $data['fecha_registro'] ?? now();
        $data['estado'] = $data['estado'] ?? 'activo';
        $usuario = Usuario::create($data);

        if ($this->isRolPaciente($data['id_rol'] ?? null)) {
            \App\Models\Paciente::create(['id_usuario' => $usuario->id]);
        }

        if ($this->isRolMedico($data['id_rol'] ?? null)) {
            Medico::create([
                'id_usuario' => $usuario->id,
                'id_especialidad' => $data['id_especialidad'] ?? null,
                'especialidad_texto' => isset($data['especialidad_texto']) ? trim($data['especialidad_texto']) : null,
                'cedula_profesional' => $data['cedula_profesional'] ?? null,
                'nombre_clinica' => $data['nombre_clinica'] ?? null,
                'verificado' => false,
            ]);
        }

        $token = $usuario->createToken();

        return [
            'usuario' => $usuario->load(['rol', 'paciente', 'medico', 'medico.especialidad'])->makeHidden(['api_token', 'password']),
            'token' => $token,
        ];
    }

    private function isRolPaciente($idRol): bool
    {
        return (string) $idRol === '01';
    }

    private function isRolMedico($idRol): bool
    {
        $rolMedico = Rol::whereRaw('LOWER(nombre) LIKE ?', ['%médico%'])
            ->orWhereRaw('LOWER(nombre) LIKE ?', ['%medico%'])
            ->first();

        return $rolMedico && (string) $idRol === (string) $rolMedico->id;
    }

    public function logout(Usuario $usuario): void
    {
        $usuario->forceFill(['api_token' => null])->save();
    }

    public function getAuthenticatedUser(Usuario $usuario): Usuario
    {
        $usuario->refresh();
        return $usuario->load(['rol', 'paciente', 'medico'])->makeHidden(['api_token', 'password']);
    }

    public function updateProfile(Usuario $usuario, array $data): Usuario
    {
        $allowed = ['nombre', 'apellido_paterno', 'apellido_materno', 'curp', 'correo_electronico'];
        if (isset($data['fecha_de_nacimiento'])) {
            $allowed[] = 'fecha_nacimiento';
            $data['fecha_nacimiento'] = $data['fecha_de_nacimiento'];
            unset($data['fecha_de_nacimiento']);
        }
        $payload = array_intersect_key($data, array_flip($allowed));
        $usuario->update($payload);
        return $usuario->fresh(['rol']);
    }
}
