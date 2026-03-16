<?php

namespace App\Http\Requests\Usuario;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class UpdateUsuarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $usuarioId = $this->route('usuario')->id ?? $this->route('usuario');
        return [
            'id_rol' => ['sometimes', 'exists:roles,id'],
            'nombre' => ['sometimes', 'string', 'max:100'],
            'apellido_paterno' => ['sometimes', 'string', 'max:100'],
            'apellido_materno' => ['nullable', 'string', 'max:100'],
            'correo_electronico' => ['sometimes', 'email', 'max:150', 'unique:usuarios,correo_electronico,' . $usuarioId],
            'password' => ['sometimes', 'confirmed', Password::min(8)],
            'curp' => ['nullable', 'string', 'max:18'],
            'estado' => ['nullable', 'string', 'max:50'],
        ];
    }
}
