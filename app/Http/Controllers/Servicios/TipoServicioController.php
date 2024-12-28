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
        return view('servicios.tipos-servicio.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'required|string'
        ]);

        TipoServicio::create($request->all());
        return redirect()->route('tipos-servicio.index')->with('success', 'Tipo de servicio creado exitosamente');
    }

    public function edit($id)
    {
        $tipoServicio = TipoServicio::findOrFail($id);
        return view('servicios.tipos-servicio.edit', compact('tipoServicio'));
    }

    public function update(Request $request, $id)
    {
        $tipoServicio = TipoServicio::findOrFail($id);

        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'required|string'
        ]);

        $tipoServicio->update($request->all());
        return redirect()->route('tipos-servicio.index')->with('success', 'Tipo de servicio actualizado exitosamente');
    }

    public function destroy($id)
    {
        $tipoServicio = TipoServicio::findOrFail($id);
        $tipoServicio->delete();
        return redirect()->route('tipos-servicio.index')->with('success', 'Tipo de servicio eliminado exitosamente');
    }
}
