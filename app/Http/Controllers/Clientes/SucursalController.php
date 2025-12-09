<?php
namespace App\Http\Controllers\Clientes;

use App\Http\Controllers\Controller;
use App\Models\Clientes\Sucursal;
use App\Http\Requests\Clientes\StoreSucursalRequest;
use App\Models\Clientes\Cliente;
use Illuminate\Http\Request;

class SucursalController extends Controller
{
    public function index($id)
    {
        $sucursales = Sucursal::all();
        return view('sucursales.index', compact('sucursales'));
    }

    public function create($clienteId)
{
    return view('sucursales.create', compact('clienteId'));
}

public function store(StoreSucursalRequest $request)
{
    $sucursal = new Sucursal($request->validated());
    $sucursal->save();
    $id = $request->id_cliente;

    // Si es una petición AJAX, devolver JSON
    if ($request->ajax()) {
        return response()->json([
            'success' => true,
            'message' => 'Sucursal creada satisfactoriamente.',
            'sucursal' => $sucursal
        ]);
    }

    return redirect()->route('clientes.show', $id)->with('success', 'Sucursal creada satifactoriamente.');
}

    public function show($sucursale)
    {
       // dd($sucursale);
        $sucursal = Sucursal::find($sucursale);
        return view('sucursales.show', compact('sucursal'));
    }

    public function showByCliente($cliente)
    {
        $sucursales = Sucursal::where('id_cliente', $cliente)->get();
      //  dd($sucursales);
        return view('sucursales.index', compact('sucursales'));
    }

    public function edit(Sucursal $sucursale)
    {
        $clientes = Cliente::all();
        return view('sucursales.edit', compact('sucursale','clientes'));
    }

    public function update(StoreSucursalRequest $request, Sucursal $sucursale)
    {
        $sucursale->update($request->validated());

        // Si es una petición AJAX, devolver JSON
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Sucursal actualizada satisfactoriamente.',
                'sucursal' => $sucursale
            ]);
        }

        return redirect()->route('clientes.show', $sucursale->id_cliente)->with('success', 'Sucursal updated successfully.');
    }

    public function destroy(Sucursal $sucursal)
    {
        $sucursal->delete();
        return redirect()->route('sucursales.index')->with('success', 'Sucursal deleted successfully.');
    }

    public function getEquipos(Sucursal $sucursal)
        {
            $equipos = $sucursal->equipos()->where('estado', 1)->get();
            return response()->json($equipos);
        }

    public function servicios($id)
        {
            $sucursal = Sucursal::findOrFail($id);
            $servicios = $sucursal->servicios;
            return view('sucursales.servicios', compact('sucursal', 'servicios'));
        }

        public function porCliente($idCliente)
{
    // Verificar que el cliente existe
    $cliente = Cliente::find($idCliente);
    
    if (!$cliente) {
        return response()->json([]);
    }
    
    // Usar la relación del modelo Cliente para obtener sus sucursales
    $sucursales = $cliente->sucursales()
                         ->select('id_sucursal', 'nombre')
                         ->orderBy('nombre')
                         ->get();
    
    return response()->json($sucursales);
}
}
