<?php

namespace App\Models\Servicios;

use Illuminate\Database\Eloquent\Model;
use App\Models\Clientes\Cliente;
use App\Models\Tecnicos\Tecnico;
use App\Models\Servicios\TipoServicio;
use App\Models\Clientes\Sucursal;
use App\Models\Equipos\Equipo;
use App\Models\Servicios\FotoServicio;
use App\Models\User;

class Servicio extends Model
{
    protected $table = 'servicios';
    protected $primaryKey = 'id_servicio';


    protected $fillable = [
        'id_servicio',
        'id_tecnico',
        'id_tipo_servicio',
        'id_cliente',
        'id_sucursal',
        'id_equipo',
        'fecha_servicio',
        'tipo',
        'descripcion',
        'detalle_trabajo',
        'folio',
        'estado',
        'firma',
        'lastUser_id',

    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'id_cliente');
    }

    public function tecnico()
    {
        return $this->belongsTo(Tecnico::class, 'id_tecnico');
    }

    public function tipoServicio()
    {
        return $this->belongsTo(TipoServicio::class, 'id_tipo_servicio');
    }

    public function sucursal()
    {
        return $this->belongsTo(Sucursal::class, 'id_sucursal');
    }

    public function equipo()
    {
        return $this->belongsTo(Equipo::class, 'id_equipo');
    }

    public function fotos()
    {
        return $this->hasMany(FotoServicio::class, 'id_servicio');
    }

        public function lastModifiedBy()

    {
        return $this->belongsTo(User::class, 'lastUser_id');
    }

   // public $timestamps = false;
}
