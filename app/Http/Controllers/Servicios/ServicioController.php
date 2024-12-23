<?php

namespace App\Http\Controllers\Servicios;

use App\Models\Equipos\EquipoSucursal;
use App\Models\Servicios\Servicio;
use App\Http\Controllers\Controller;
use App\Models\Servicios\TipoServicio;
use App\Models\Tecnicos\Tecnico;
use Illuminate\Http\Request;

class ServicioController extends Controller
{
    public function index()
    {
        $servicios =  Servicio::all();

        return view('servicios.index', compact('servicios'));
    }

    public function create()
{
    $equipos_sucursal = EquipoSucursal::all();
    $tecnicos = Tecnico::all();
    $tipos_servicio = TipoServicio::all();

    return view('servicios.create', compact('equipos_sucursal', 'tecnicos', 'tipos_servicio'));
}

    public function store(Request $request)
    {
        $request->validate([
            'id_equipo_sucursal' => 'required',
            'id_tecnico' => 'required',
            'id_tipo_servicio' => 'required',
            'fecha_servicio' => 'required|date',
            'tipo' => 'required|string',
            'descripcion' => 'required|string',
            'detalle_trabajo' => 'nullable|string',
            'total' => 'required|numeric',
            'estado' => 'required|string',
        ]);

        return Servicio::create($request->all());
    }

    public function show($id)
    {
        return Servicio::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'id_equipo_sucursal' => 'required',
            'id_tecnico' => 'required',
            'id_tipo_servicio' => 'required',
            'fecha_servicio' => 'required|date',
            'tipo' => 'required|string',
            'descripcion' => 'required|string',
            'detalle_trabajo' => 'nullable|string',
            'total' => 'required|numeric',
            'estado' => 'required|string',
        ]);

        $servicio = Servicio::findOrFail($id);
        $servicio->update($request->all());

        return $servicio;
    }

    public function destroy($id)
    {
        $servicio = Servicio::findOrFail($id);
        $servicio->delete();

        return response()->noContent();
    }
}
