<?php

namespace App\Models\Equipos;

use App\Models\Clientes\Cliente;
use App\Models\Servicios\Servicio;
use App\Models\Clientes\Sucursal;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Equipo extends Model
{
    use HasFactory;

    protected $table = 'equipos';

    protected $primaryKey = 'id_equipo';

    protected $fillable = [
        'nombre',
        'modelo',
        'descripcion',
        'id_marca',
        'id_tipo',
        'id_cliente',
        'id_sucursal',
        'estado',
        'serie'
    ];

    public function tipoEquipo()
    {
        return $this->belongsTo(TipoEquipo::class, 'id_tipo');
    }

    public function marca()
    {
        return $this->belongsTo(Marca::class, 'id_marca');
    }

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'id_cliente');
    }

    public function sucursal()
    {
        return $this->belongsTo(Sucursal::class, 'id_sucursal');
    }

    public function servicios()
{
    return $this->hasMany(Servicio::class, 'id_equipo');
}
}
