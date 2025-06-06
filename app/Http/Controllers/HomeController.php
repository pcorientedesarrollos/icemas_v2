<?php

namespace App\Http\Controllers;

use App\Models\Servicios\Servicio;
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
    public function index()
    {
        $servicios = Servicio::where('estado', '!=', 'Pendiente')->get();

        $pendientes = $servicios->where('estado', 'Pendiente')->count();
        $enProceso = $servicios->where('estado', 'En proceso')->count();
        $completados = $servicios->where('estado', 'Completado')->count();
        $cancelados = $servicios->where('estado', 'Cancelado')->count();

        return view('home', compact('servicios', 'pendientes', 'enProceso', 'completados', 'cancelados'));
    }
}
