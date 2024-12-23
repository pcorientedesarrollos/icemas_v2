<?php

namespace App\Models\Equipos;

use App\Models\Clientes\Sucursal;
use Illuminate\Database\Eloquent\Model;

class EquipoSucursal extends Model
{
    protected $table = 'equipos_sucursal';
    protected $primaryKey = 'id_equipo_sucursal';

    protected $fillable = [
        'id_equipo',
        'id_sucursal',
        'numero_serie',
        'fecha_instalacion',
        'estado',
        'notas'
    ];

    public function equipo()
    {
        return $this->belongsTo(Equipo::class, 'id_equipo');
    }

    public function sucursal()
    {
        return $this->belongsTo(Sucursal::class, 'id_sucursal');
    }
}
