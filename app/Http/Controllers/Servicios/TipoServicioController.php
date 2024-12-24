<?php

namespace App\Http\Controllers\Servicios;

use App\Http\Controllers\Controller;
use App\Models\Servicios\TipoServicio;
use Illuminate\Http\Request;

class TipoServicioController extends Controller
{
    public function index()
    {
        $tiposServicio = TipoServicio::all();
        return view('servicios.tipos-servicio.index', compact('tiposServicio'));
    }

    public function create()
    {
        return view('tipos-servicio.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required',
            'descripcion' => 'required'
        ]);

        TipoServicio::create($request->all());
        return redirect()->route('tipos-servicio.index');
    }

    public function show(TipoServicio $tipoServicio)
    {
        return view('servicios.tipos-servicio.show', compact('tipoServicio'));
    }

    public function edit(TipoServicio $tipoServicio)
    {
        return view('tipos-servicio.edit', compact('tipoServicio'));
    }

    public function update(Request $request, TipoServicio $tipoServicio)
    {
        $request->validate([
            'nombre' => 'required',
            'descripcion' => 'required'
        ]);

        $tipoServicio->update($request->all());
        return redirect()->route('tipos-servicio.index');
    }

    public function destroy(TipoServicio $tipoServicio)
    {
        $tipoServicio->delete();
        return redirect()->route('tipos-servicio.index');
    }
}
