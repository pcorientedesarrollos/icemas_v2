<?php

namespace App\Http\Controllers\Equipos;

use App\Http\Controllers\Controller;
use App\Models\Clientes\Cliente;
use App\Models\Clientes\Sucursal;
use App\Models\Equipos\Equipo;
use App\Models\Equipos\Marca;
use App\Models\Equipos\TipoEquipo;
use Illuminate\Http\Request;

class EquipoController extends Controller
{
    public function index(Request $request)
    {
        $query = Equipo::query()
            ->with(['marca', 'tipoEquipo', 'cliente', 'sucursal']);

        if ($request->filled('nombre')) {
            $query->where('nombre', 'like', '%'.$request->nombre.'%');
        }

        if ($request->filled('marca')) {
            $query->whereHas('marca', function ($q) use ($request) {
                $q->where('nombre', 'like', '%'.$request->marca.'%');
            });
        }

        if ($request->filled('serie')) {
            $query->where('serie', 'like', '%'.$request->serie.'%');
        }

        if ($request->filled('tipo')) {
            $query->whereHas('tipoEquipo', function ($q) use ($request) {
                $q->where('nombre', 'like', '%'.$request->tipo.'%');
            });
        }

        if ($request->filled('cliente')) {
            $query->whereHas('cliente', function ($q) use ($request) {
                $q->where('nombre', 'like', '%'.$request->cliente.'%');
            });
        }

        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        $equipos = $query->paginate(10);

        // dd($equipos);
        return view('equipos.equipos.index', compact('equipos'));
    }
    // public function index()
    // {
    //     $equipos = Equipo::with('cliente','sucursal','tipoEquipo','marca')->orderBy('id_equipo', 'desc')->get();
    //   //  dd($equipos);
    //     return view('equipos.equipos.index', compact('equipos'));
    // }

    public function create()
    {
        $marcas = Marca::all();
        $tipos = TipoEquipo::all();
        $clientes = Cliente::all();
        $sucursales = Sucursal::all();

        return view('equipos.equipos.create', compact('marcas', 'tipos', 'clientes', 'sucursales'));
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'nombre' => 'required|string|max:255',
            'id_marca' => 'required|integer',
            'id_tipo' => 'required|integer',
            'modelo' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'id_cliente' => 'required|integer',
            'id_sucursal' => 'required|integer',
            'estado' => 'required|integer',
        ]);

        Equipo::create($request->all());

        return redirect()->route('equipos.index')->with('success', 'Equipo creado con éxito.');
    }

    public function show($id)
    {
        $equipo = Equipo::findOrFail($id);

        // dd($equipo);
        return view('equipos.equipos.show', compact('equipo'));
    }

    public function edit($id)
    {
        $equipo = Equipo::findOrFail($id);
        $marcas = Marca::all();
        $tipos = TipoEquipo::all();
        $clientes = Cliente::all();
        $sucursales = Sucursal::all();

        return view('equipos.equipos.edit', compact('equipo', 'marcas', 'tipos', 'clientes', 'sucursales'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'id_marca' => 'required|integer',
            'id_tipo' => 'required|integer',
            'modelo' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'id_cliente' => 'required|integer',
            'id_sucursal' => 'required|integer',
            'estado' => 'required|integer',
            'serie' => 'required|string|max:100',
        ]);

        $equipo = Equipo::findOrFail($id);
        $equipo->update($request->all());

        return redirect()->route('equipos.index')->with('success', 'Equipo actualizado con éxito.');
    }

    public function destroy($id)
    {
        $equipo = Equipo::findOrFail($id);
        // Verificar si hay servicios asociados
        if ($equipo->servicios()->exists()) {
            return redirect()->route('equipos.index')
                ->with('toast_error', 'No se puede eliminar el equipo porque tiene servicios asociados');
        }
        $equipo->delete();

        /* return redirect()->route('equipos.index')->with('success', 'Equipo eliminado con éxito.'); */
        return redirect()->route('equipos.index')
            ->with('toast_success', 'Equipo eliminado exitosamente');
    }

    public function servicios($id)
    {
        $equipo = Equipo::findOrFail($id);
        $servicios = $equipo->servicios;

        return view('equipos.servicios.index', compact('equipo', 'servicios'));
    }

    public function autocompleteNombre(Request $request)
    {
        $term = $request->get('term');
        $nombres = Equipo::where('nombre', 'LIKE', '%'.$term.'%')
            ->pluck('nombre')
            ->unique()
            ->values()
            ->toArray();

        return response()->json($nombres);
    }

    public function autocompleteMarca(Request $request)
    {
        $term = $request->get('term');
        $marcas = Marca::where('nombre', 'LIKE', '%'.$term.'%')
            ->pluck('nombre')
            ->toArray();

        return response()->json($marcas);
    }

    public function autocompleteTipo(Request $request)
    {
        $term = $request->get('term');
        $tipos = TipoEquipo::where('nombre', 'LIKE', '%'.$term.'%')
            ->pluck('nombre')
            ->toArray();

        return response()->json($tipos);
    }

    public function autocompleteCliente(Request $request)
    {
        $term = $request->get('term');
        $clientes = Cliente::where('nombre', 'LIKE', '%'.$term.'%')
            ->pluck('nombre')
            ->toArray();

        return response()->json($clientes);
    }

    public function autocompleteSerie(Request $request)
    {
        $term = $request->get('term');
        $series = Equipo::where('serie', 'LIKE', '%'.$term.'%')
            ->pluck('serie')
            ->unique()
            ->values()
            ->toArray();

        return response()->json($series);
    }


/**
 * Obtener equipos por sucursal
 */
public function porSucursal($idSucursal)
{
   $equipos = Equipo::where('id_sucursal', $idSucursal)
                     ->with(['marca', 'tipoEquipo'])
                     ->select('id_equipo', 'nombre', 'id_marca', 'id_tipo', 'modelo', 'serie')
                     ->get();
    
    return response()->json($equipos);
}

/**
 * Guardar equipo via AJAX
 */
public function storeAjax(Request $request)
{
    $request->validate([
        'nombre' => 'required|string|max:255',
        'id_marca' => 'required|integer',
        'id_tipo' => 'required|integer',
        'modelo' => 'required|string|max:255',
        'descripcion' => 'nullable|string',
        'id_cliente' => 'required|integer',
        'id_sucursal' => 'required|integer',
        'estado' => 'required|integer',
        'serie' => 'nullable|string|max:100',
    ]);

    try {
        $equipo = Equipo::create($request->all());

        // Cargar las relaciones para la respuesta
        $equipo->load(['marca', 'tipoEquipo']);

        return response()->json([
            'success' => true,
            'message' => 'Equipo creado exitosamente',
            'equipo' => $equipo
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error al crear el equipo: ' . $e->getMessage()
        ], 500);
    }
}
}
