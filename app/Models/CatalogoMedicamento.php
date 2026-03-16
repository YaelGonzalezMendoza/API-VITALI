<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CatalogoMedicamento extends Model
{
    protected $table = 'catalogo_medicamentos';

    public $timestamps = false;

    protected $fillable = ['nombre', 'presentacion', 'descripcion'];
}
