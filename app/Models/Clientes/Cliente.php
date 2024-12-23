<?php

namespace App\Models\Clientes;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    use HasFactory;

    protected $table = 'clientes';
    protected $primaryKey = 'id_cliente';

    protected $fillable = [
        'nombre',
        'empresa',
        'telefono',
    ];

    public function sucursales()
    {
        return $this->hasMany(Sucursal::class, 'id_cliente', 'id_cliente');
    }
}