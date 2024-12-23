<?php

namespace App\Models\Servicios;

use Illuminate\Database\Eloquent\Model;

class TipoServicio extends Model
{
    protected $table = 'tipos_servicio';
    protected $primaryKey = 'id_tipo_servicio';

    protected $fillable = [
        'nombre',
        'descripcion'
    ];
}
