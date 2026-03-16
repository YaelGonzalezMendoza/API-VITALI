<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Especialidad extends Model
{
    protected $table = 'especialidades';

    public $timestamps = false;

    protected $fillable = ['nombre'];

    public function medicos(): HasMany
    {
        return $this->hasMany(Medico::class, 'id_especialidad');
    }
}
