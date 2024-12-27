<?php
namespace App\Http\Controllers\Clientes;

use App\Http\Controllers\Controller;
use App\Models\Clientes\Sucursal;
use App\Http\Requests\Clientes\StoreSucursalRequest;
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

    //dd($request->validated());
    $sucursal = new Sucursal($request->validated());
    $sucursal->save();
    $id = $request->id_cliente;


    return redirect()->route('clientes.sucursales', $id)->with('success', 'Sucursal created successfully.');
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

    public function edit(Sucursal $sucursal)
    {
        return view('sucursales.edit', compact('sucursal'));
    }

    public function update(StoreSucursalRequest $request, Sucursal $sucursal)
    {
        $sucursal->update($request->validated());
        return redirect()->route('sucursales.index')->with('success', 'Sucursal updated successfully.');
    }

    public function destroy(Sucursal $sucursal)
    {
        $sucursal->delete();
        return redirect()->route('sucursales.index')->with('success', 'Sucursal deleted successfully.');
    }

    public function getEquipos(Sucursal $sucursal)
{
    $equipos = $sucursal->equipos;
    return response()->json($equipos);
}
}
