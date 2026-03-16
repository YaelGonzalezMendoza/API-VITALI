<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Medico extends Model
{
    protected $table = 'medicos';

    public $timestamps = false;

    protected $fillable = [
        'id_usuario',
        'id_especialidad',
        'especialidad_texto',
        'cedula_profesional',
        'nombre_clinica',
        'verificado',
    ];

    protected $appends = ['especialidad_mostrable', 'nombre_completo'];

    protected function casts(): array
    {
        return ['verificado' => 'boolean'];
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'id_usuario');
    }

    public function especialidad(): BelongsTo
    {
        return $this->belongsTo(Especialidad::class, 'id_especialidad');
    }

    public function citas(): HasMany
    {
        return $this->hasMany(Cita::class, 'id_medico');
    }

    public function recetas(): HasMany
    {
        return $this->hasMany(Receta::class, 'id_medico');
    }

    public function getNombreCompletoAttribute(): string
    {
        return $this->usuario?->nombre_completo ?? '';
    }

    /** Especialidad mostrable: texto que escribió el médico o nombre del catálogo si eligió uno. */
    public function getEspecialidadMostrableAttribute(): ?string
    {
        if (! empty(trim((string) $this->especialidad_texto))) {
            return trim($this->especialidad_texto);
        }
        return $this->especialidad?->nombre;
    }
}
