<?php

namespace App\Http\Controllers\Reportes;


use App\Http\Controllers\Controller;
use App\Models\Clientes\Cliente;
use App\Models\Servicios\Servicio;
use Illuminate\Http\Request;
use PDF;

class ReporteController extends Controller
{
    /**
     * Muestra el índice de reportes disponibles
     */
    public function index()
    {
        return view('reportes.index');
    }

    public function serviciosPorCliente(Request $request)
    {
        $clientes = Cliente::orderBy('nombre')->get();

        if ($request->has('cliente_id')) {
            $cliente = Cliente::findOrFail($request->cliente_id);
            $servicios = Servicio::with(['sucursal', 'equipo', 'tipoServicio', 'tecnico'])
                ->where('id_cliente', $request->cliente_id)
                ->orderBy('fecha_servicio', 'desc')
                ->get();

            $pdf = PDF::loadView('reportes.pdf.servicios-cliente', compact('cliente', 'servicios'))
                ->setPaper('letter', 'landscape');

            return $pdf->stream('servicios-cliente-'.$cliente->nombre.'.pdf');
        }

        return view('reportes.servicios-por-cliente', compact('clientes'));
    }
}
