<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Medicamento extends Model
{
    protected $table = 'medicamentos';

    public $timestamps = false;

    protected $fillable = ['nombre', 'presentacion', 'descripcion'];

    public function detallesReceta(): HasMany
    {
        return $this->hasMany(DetalleReceta::class, 'id_medicamento');
    }
}
