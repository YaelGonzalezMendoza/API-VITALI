<?php

namespace App\Http\Requests\Auth;

use App\Models\Rol;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'id_rol' => ['required', 'exists:roles,id'],
            'nombre' => ['required', 'string', 'max:100'],
            'apellido_paterno' => ['required', 'string', 'max:100'],
            'apellido_materno' => ['nullable', 'string', 'max:100'],
            'correo_electronico' => ['required', 'email', 'max:150', 'unique:usuarios,correo_electronico'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'fecha_nacimiento' => ['required', 'date'],
            'curp' => ['nullable', 'string', 'max:18'],
            'estado' => ['nullable', 'string', 'in:activo,inactivo,suspendido'],
            'id_especialidad' => ['nullable', 'exists:especialidades,id'],
            'especialidad_texto' => [
                Rule::requiredIf(fn () => $this->isRolMedico()),
                'nullable',
                'string',
                'max:255',
            ],
            'cedula_profesional' => ['nullable', 'string', 'max:50'],
            'nombre_clinica' => ['nullable', 'string', 'max:255'],
        ];

        return $rules;
    }

    public function messages(): array
    {
        return [
            'especialidad_texto.required' => 'Debes indicar tu especialidad al registrarte como médico.',
        ];
    }

    private function isRolMedico(): bool
    {
        $rolMedico = Rol::whereRaw('LOWER(nombre) LIKE ?', ['%médico%'])
            ->orWhereRaw('LOWER(nombre) LIKE ?', ['%medico%'])
            ->first();

        return $rolMedico && (string) $this->input('id_rol') === (string) $rolMedico->id;
    }
}
