<?php

namespace App\Http\Requests\Usuario;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class StoreUsuarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_rol' => ['required', 'exists:roles,id'],
            'nombre' => ['required', 'string', 'max:100'],
            'apellido_paterno' => ['required', 'string', 'max:100'],
            'apellido_materno' => ['nullable', 'string', 'max:100'],
            'correo_electronico' => ['required', 'email', 'max:150', 'unique:usuarios,correo_electronico'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'curp' => ['nullable', 'string', 'max:18'],
            'estado' => ['nullable', 'string', 'max:50'],
        ];
    }
}
