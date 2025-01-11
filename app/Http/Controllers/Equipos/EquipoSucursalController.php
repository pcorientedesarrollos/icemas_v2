<?php

namespace App\Http\Controllers\Equipos;

use App\Http\Controllers\Controller;
use App\Models\Clientes\Sucursal;
use App\Models\Equipos\Equipo;
use App\Models\Equipos\EquipoSucursal;
use Illuminate\Http\Request;

class EquipoSucursalController extends Controller
{
    public function index()
    {
        $equiposSucursales = EquipoSucursal::with(['equipo', 'sucursal'])->orderBy('id_equipo', 'desc')->get();
        return view('equipos.equipo-sucursal.index', compact('equiposSucursales'));
    }

    public function create()
    {
        $equipos = Equipo::all();
        $sucursales = Sucursal::all();
        return view('equipos-sucursales.create', compact('equipos', 'sucursales'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_equipo' => 'required',
            'id_sucursal' => 'required',
            'numero_serie' => 'required',
            'fecha_instalacion' => 'required|date',
            'estado' => 'required',
            'notas' => 'nullable'
        ]);

        EquipoSucursal::create($request->all());
        return redirect()->route('equipos-sucursales.index');
    }

    public function show(EquipoSucursal $equipoSucursal)
    {
        return view('equipos-sucursales.show', compact('equipoSucursal'));
    }

    public function edit(EquipoSucursal $equipoSucursal)
    {
        $equipos = Equipo::all();
        $sucursales = Sucursal::all();
        return view('equipos-sucursales.edit', compact('equipoSucursal', 'equipos', 'sucursales'));
    }

    public function update(Request $request, EquipoSucursal $equipoSucursal)
    {
        $request->validate([
            'id_equipo' => 'required',
            'id_sucursal' => 'required',
            'numero_serie' => 'required',
            'fecha_instalacion' => 'required|date',
            'estado' => 'required',
            'notas' => 'nullable'
        ]);

        $equipoSucursal->update($request->all());
        return redirect()->route('equipos-sucursales.index');
    }

    public function destroy(EquipoSucursal $equipoSucursal)
    {
        $equipoSucursal->delete();
        return redirect()->route('equipos-sucursales.index');
    }
}
