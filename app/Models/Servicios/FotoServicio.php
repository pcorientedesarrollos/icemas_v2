<?php

namespace App\Models\Servicios;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class FotoServicio extends Model
{
    use HasFactory;

    protected $table = 'fotos_servicio';

    protected $fillable = [
        'id_servicio',
        'imagen',
    ];

    public function servicio()
    {
        return $this->belongsTo(Servicio::class, 'id_servicio');
    }
}
