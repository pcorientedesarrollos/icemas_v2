<?php

namespace App\Http\Controllers\Equipos;

use App\Models\Equipos\Marca;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;


class MarcaController extends Controller
{
    public function index()
    {
        $marcas = Marca::all();
        return view('equipos.marcas.index', compact('marcas'));
    }

    public function create()
    {
        return view('equipos.marcas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
        ]);

        $marca = Marca::create($request->all());

        if($request->ajax()) {
            return response()->json([
                'success' => true,
                'marca' => $marca
            ]);
        }

        return redirect()->back()->with('success', 'Marca creada exitosamente');
    }

    public function edit($id)
    {
        $marca = Marca::findOrFail($id);
        return view('equipos.marcas.edit', compact('marca'));
    }

    public function update(Request $request, $id)
    {
        $marca = Marca::findOrFail($id);

        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
        ]);

        $marca->update($request->all());
        return redirect()->route('marcas.index')->with('success', 'Marca actualizada correctamente');
    }

    public function destroy($id)
    {
        $marca = Marca::findOrFail($id);
        $marca->delete();
        return redirect()->route('marcas.index')->with('success', 'Marca eliminada correctamente');
    }

    public function checkNombre(Request $request)
    {
        $nombre = $request->query('nombre');
        $exists = Marca::where('nombre', $nombre)->exists();
        return response()->json(['exists' => $exists]);
    }
}
