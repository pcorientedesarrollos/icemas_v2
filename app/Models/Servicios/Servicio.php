<?php

namespace App\Models\Servicios;

use Illuminate\Database\Eloquent\Model;

class Servicio extends Model
{
    protected $table = 'servicios';

    protected $fillable = [
        'id_servicio',
        'id_equipo_sucursal',
        'id_tecnico',
        'id_tipo_servicio',
        'fecha_servicio',
        'tipo',
        'descripcion',
        'detalle_trabajo',
        'total',
        'estado',
    ];

    public $timestamps = false;
}
