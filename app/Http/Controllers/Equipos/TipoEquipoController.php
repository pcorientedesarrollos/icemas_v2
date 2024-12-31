<?php

namespace App\Http\Controllers\Equipos;

use App\Models\Equipos\TipoEquipo;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class TipoEquipoController extends Controller
{
    public function index()
    {
        $tiposEquipo = TipoEquipo::all();
        return view('equipos.tipos-equipo.index', compact('tiposEquipo'));
    }

    public function create()
    {
        return view('equipos.tipos-equipo.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
        ]);

        TipoEquipo::create($request->all());
        return redirect()->route('tipos-equipo.index')->with('success', 'Tipo de equipo creado exitosamente.');
    }

    public function show(TipoEquipo $tipos_equipo)
    {
        return view('equipos.tipos-equipo.show', compact('tipos_equipo'));
    }

    public function edit($tiposEquipo)
    {
        $tipoEquipo = TipoEquipo::find($tiposEquipo);
        //dd($tipoEquipo);
        return view('equipos.tipos-equipo.edit', compact('tipoEquipo'));
    }

    public function update(Request $request, TipoEquipo $tipos_equipo)
    {
       // dd($tipos_equipo);
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
        ]);

        $tipos_equipo->update($request->all());
        return redirect()->route('tipos-equipo.index')->with('success', 'Tipo de equipo actualizado exitosamente.');
    }

    public function destroy(TipoEquipo $tipos_equipo)
    {
        $tipos_equipo->delete();
        return redirect()->route('tipos-equipo.index')->with('success', 'Tipo de equipo eliminado exitosamente.');
    }

    public function checkNombre(Request $request)
    {
        $nombre = $request->query('nombre');
        $exists = TipoEquipo::where('nombre', $nombre)->exists();
        return response()->json(['exists' => $exists]);
    }
}
