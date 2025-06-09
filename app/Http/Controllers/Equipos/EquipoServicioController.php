<?php

namespace App\Http\Controllers\Equipos;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Equipos\Equipo;
use App\Models\Servicios\Servicio;


class EquipoServicioController extends Controller
{
    public function generarPdf($id)
{
    $equipo = Equipo::findOrFail($id);
    $servicios = Servicio::where('id_equipo', $id)
                ->orderBy('fecha_servicio', 'desc')
                ->get();
    
    $pdf = PDF::loadView('equipos.servicios.pdf', compact('equipo', 'servicios'));
    
    return $pdf->stream('servicios_equipo_' . $equipo->id_equipo . '.pdf');
}
}
