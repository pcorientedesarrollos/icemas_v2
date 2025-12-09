<?php

namespace App\Http\Controllers;

use App\Models\Servicios\Servicio;
use Carbon\Carbon; // Asegúrate de importar Request
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    /* public function index()
    {
        $servicios = Servicio::where('estado', '!=', 'Pendiente')->get();

        $pendientes = $servicios->where('estado', 'Pendiente')->count();
        $enProceso = $servicios->where('estado', 'En proceso')->count();
        $completados = $servicios->where('estado', 'Completado')->count();
        $cancelados = $servicios->where('estado', 'Cancelado')->count();

        return view('home', compact('servicios', 'pendientes', 'enProceso', 'completados', 'cancelados'));
    } */

    public function index(Request $request)
    {
        // Determinar el periodo a consultar
        $filtro = $request->input('filtro', 'mes_actual');
        $mes = $request->input('mes', now()->month);
        $anio = $request->input('anio', now()->year);

        $query = Servicio::query();
        $periodoTexto = '';

        switch ($filtro) {
            case 'mes_actual':
                $query->whereMonth('fecha_servicio', now()->month)
                    ->whereYear('fecha_servicio', now()->year);
                $periodoTexto = 'Mes Actual ('.now()->translatedFormat('F Y').')';
                break;
            case 'mes_especifico':
                $query->whereMonth('fecha_servicio', $mes)
                    ->whereYear('fecha_servicio', $anio);
                $periodoTexto = Carbon::create($anio, $mes, 1)->translatedFormat('F Y');
                break;
            case 'todos':
                $periodoTexto = 'Histórico Completo';
                break;
            default:
                // Por defecto, mostrar el mes actual
                $query->whereMonth('fecha_servicio', now()->month)
                    ->whereYear('fecha_servicio', now()->year);
                $periodoTexto = 'Mes Actual ('.now()->translatedFormat('F Y').')';
                break;
        }

        $servicios = $query->get();

        // Usar vista moderna por defecto (migración completa a Tailwind)
        return view('home-modern', compact('servicios', 'filtro', 'mes', 'anio', 'periodoTexto'));
    }
}
