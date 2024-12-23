<?php

namespace App\Models\Equipos;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Equipo extends Model
{
    use HasFactory;

    protected $table = 'equipos';

    protected $primaryKey = 'id_equipo';

    protected $fillable = [
        'nombre',
        'id_marca',
        'id_tipo',
        'modelo',
        'descripcion',
    ];

    public function tipoEquipo()
    {
        return $this->belongsTo(TipoEquipo::class, 'id_tipo');
    }

    public function marca()
    {
        return $this->belongsTo(Marca::class, 'id_marca');
    }
}