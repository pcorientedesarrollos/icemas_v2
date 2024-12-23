<?php

namespace App\Http\Controllers\Equipos;

use App\Models\Equipos\Equipo;
use App\Models\Equipos\Marca;
use App\Models\Equipos\TipoEquipo;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class EquipoController extends Controller
{
    public function index()
    {
        $equipos = Equipo::all();
        return view('equipos.equipos.index', compact('equipos'));
    }

    public function create()
    {
        $marcas = Marca::all();
        $tipos = TipoEquipo::all();
        return view('equipos.equipos.create', compact('marcas', 'tipos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'id_marca' => 'required|integer',
            'id_tipo' => 'required|integer',
            'modelo' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
        ]);

        Equipo::create($request->all());
        return redirect()->route('equipos.index')->with('success', 'Equipo creado con éxito.');
    }

    public function show($id)
    {
        $equipo = Equipo::findOrFail($id);
        return view('equipos.equipos.show', compact('equipo'));
    }

    public function edit($id)
    {
        $equipo = Equipo::findOrFail($id);
        $marcas = Marca::all();
        $tipos = TipoEquipo::all();
        return view('equipos.equipos.edit', compact('equipo','marcas', 'tipos'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'id_marca' => 'required|integer',
            'id_tipo' => 'required|integer',
            'modelo' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
        ]);

        $equipo = Equipo::findOrFail($id);
        $equipo->update($request->all());
        return redirect()->route('equipos.index')->with('success', 'Equipo actualizado con éxito.');
    }

    public function destroy($id)
    {
        $equipo = Equipo::findOrFail($id);
        $equipo->delete();
        return redirect()->route('equipos.index')->with('success', 'Equipo eliminado con éxito.');
    }
}