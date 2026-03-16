<?php

namespace App\Auth;

use App\Models\Usuario;
use Illuminate\Auth\EloquentUserProvider;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Str;

class UsuarioProvider extends EloquentUserProvider
{
    public function retrieveByCredentials(array $credentials): ?Authenticatable
    {
        if (empty($credentials) || (count($credentials) === 1 && Str::contains(key($credentials), 'password'))) {
            return null;
        }

        $query = $this->newModelQuery();

        foreach ($credentials as $key => $value) {
            if (Str::contains($key, 'password')) {
                continue;
            }
            if ($this->getModel() instanceof Usuario && $key === 'email') {
                $query->where('correo_electronico', $value);
            } else {
                $query->where($key, $value);
            }
        }

        return $query->first();
    }
}
