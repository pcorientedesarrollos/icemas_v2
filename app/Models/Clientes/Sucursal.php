<?php

namespace App\Models\Clientes;

use App\Models\Equipos\Equipo;
use App\Models\Servicios\Servicio;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sucursal extends Model
{
    use HasFactory;

    protected $table = 'sucursales';

    protected $primaryKey = 'id_sucursal';

    protected $fillable = [
        'id_cliente',
        'nombre',
        'direccion',
        'telefono',
        'contacto',
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'id_cliente');
    }
    public function equipos()
    {
        return $this->hasMany(Equipo::class, 'id_sucursal');
    }

    public function servicios()
    {
        return $this->hasMany(Servicio::class, 'id_sucursal');
    }
}
