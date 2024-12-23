<?php

namespace App\Models\Tecnicos;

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
        'activo'
    ];
}
