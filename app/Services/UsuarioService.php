<?php

namespace App\Services;

use App\Models\Usuario;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class UsuarioService
{
    public function getAll(?int $idRol = null): Collection
    {
        $query = Usuario::with(['rol', 'medico', 'medico.especialidad'])->orderBy('nombre');
        if ($idRol !== null) {
            $query->where('id_rol', $idRol);
        }
        return $query->get();
    }

    public function getPaginated(int $perPage = 15, ?int $idRol = null): LengthAwarePaginator
    {
        $query = Usuario::with(['rol', 'medico', 'medico.especialidad'])->orderBy('nombre');
        if ($idRol !== null) {
            $query->where('id_rol', $idRol);
        }
        return $query->paginate($perPage);
    }

    public function find(int $id): ?Usuario
    {
        return Usuario::with(['rol', 'paciente', 'medico'])->find($id);
    }

    public function create(array $data): Usuario
    {
        return Usuario::create($data);
    }

    public function update(Usuario $usuario, array $data): Usuario
    {
        if (isset($data['password']) && ! empty($data['password'])) {
            $data['password'] = bcrypt($data['password']);
        } else {
            unset($data['password']);
        }
        $usuario->update($data);
        return $usuario->fresh(['rol']);
    }

    public function delete(Usuario $usuario): bool
    {
        return $usuario->delete();
    }
}
