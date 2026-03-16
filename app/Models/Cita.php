<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cita extends Model
{
    protected $table = 'citas';

    public $timestamps = false;

    protected $fillable = [
        'id_paciente',
        'id_medico',
        'fecha_hora',
        'estado',
        'motivo',
        'oculto_paciente',
        'oculto_medico',
        'oculto_historial_paciente',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'fecha_hora' => 'datetime',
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
}
