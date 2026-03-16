<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Receta extends Model
{
    protected $table = 'recetas';

    public $timestamps = false;

    protected $fillable = [
        'id_paciente',
        'id_medico',
        'diagnostico',
        'observaciones',
        'fecha_emision',
        'estado',
        'oculto_paciente',
        'oculto_medico',
        'oculto_historial_paciente',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'fecha_emision' => 'date',
            'created_at' => 'datetime',
            'oculto_paciente' => 'boolean',
            'oculto_medico' => 'boolean',
            'oculto_historial_paciente' => 'boolean',
        ];
    }

    public function paciente(): BelongsTo
    {
        return $this->belongsTo(Paciente::class, 'id_paciente');
    }

    public function medico(): BelongsTo
    {
        return $this->belongsTo(Medico::class, 'id_medico');
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(DetalleReceta::class, 'id_receta');
    }
}
