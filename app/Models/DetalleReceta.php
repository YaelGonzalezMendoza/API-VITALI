<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetalleReceta extends Model
{
    protected $table = 'detalles_receta';

    public $timestamps = false;

    protected $appends = ['nombre_medicamento'];

    protected $fillable = [
        'id_receta',
        'id_medicamento',
        'medicamento_nombre',
        'dosis',
        'frecuencia',
        'duracion',
        'indicaciones',
    ];

    public function receta(): BelongsTo
    {
        return $this->belongsTo(Receta::class, 'id_receta');
    }

    public function medicamento(): BelongsTo
    {
        return $this->belongsTo(Medicamento::class, 'id_medicamento');
    }

    /** Nombre a mostrar: texto guardado o nombre del medicamento del catálogo. */
    public function getNombreMedicamentoAttribute(): ?string
    {
        if (! empty(trim((string) $this->medicamento_nombre))) {
            return trim($this->medicamento_nombre);
        }
        return $this->medicamento?->nombre ?? null;
    }
}
