<?php

namespace App\Models\Equipos;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoEquipo extends Model
{
    use HasFactory;

    protected $table = 'tipos_equipo';

    protected $primaryKey = 'id_tipo';

    protected $fillable = [
        'nombre',
        'descripcion',
    ];

    public function equipos()
    {
        return $this->hasMany(Equipo::class, 'id_tipo', 'id_tipo');
    }
}