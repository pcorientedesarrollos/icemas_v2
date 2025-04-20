<?php

namespace App\Models\Tecnicos;

use App\Models\Servicios\Servicio;
use Illuminate\Database\Eloquent\Model;

class Tecnico extends Model
{
    protected $table = 'tecnicos';
    protected $primaryKey = 'id_tecnico';

    protected $fillable = [
        'nombre',
        'telefono',
        'email',
        'especialidad',
        'activo',
        'firma'
    ];
    public function servicios()
    {
        return $this->hasMany(Servicio::class, 'id_tecnico');
    }
}
