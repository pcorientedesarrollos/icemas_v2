<?php
namespace App\Http\Controllers\Tecnicos;

use App\Http\Controllers\Controller;
use App\Models\Tecnicos\Tecnico;
use Illuminate\Http\Request;

class TecnicoController extends Controller
{
    public function index()
    {
        $tecnicos = Tecnico::all();
        return view('tecnicos.index', compact('tecnicos'));
    }

    public function create()
    {
        return view('tecnicos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required',
            'telefono' => 'required',
            'email' => 'required|email|unique:tecnicos',
            'especialidad' => 'required',
            'activo' => 'required|boolean'
        ]);

        Tecnico::create($request->all());
        return redirect()->route('tecnicos.index')->with('success', 'Técnico creado exitosamente');
    }

    public function show(Tecnico $tecnico)
    {
        $tecnico->load(['servicios' => function($query) {
            $query->orderBy('fecha_servicio', 'desc');
        }]);

        return view('tecnicos.show', compact('tecnico'));
    }

    public function edit(Tecnico $tecnico)
    {
        return view('tecnicos.edit', compact('tecnico'));
    }

    public function update(Request $request, Tecnico $tecnico)
    {
        $request->validate([
            'nombre' => 'required',
            'telefono' => 'required',
            'email' => 'required|email|unique:tecnicos,email,'.$tecnico->id_tecnico.',id_tecnico',
            'especialidad' => 'required',
            'activo' => 'required|boolean'
        ]);

        $tecnico->update($request->all());
        return redirect()->route('tecnicos.index')->with('success', 'Técnico actualizado exitosamente');
    }

    public function destroy(Tecnico $tecnico)
    {
        // Verificar si el técnico tiene servicios asociados
        if ($tecnico->servicios()->exists()) {
            return redirect()->route('tecnicos.index')
                ->with('toast_error', 'No se puede eliminar el técnico porque tiene servicios asociados');
        }
        $tecnico->delete();
        // return redirect()->route('tecnicos.index')->with('success', 'Técnico eliminado exitosamente');
        return redirect()->route('tecnicos.index')
        ->with('toast_success', 'Técnico eliminado exitosamente');
    }
}
