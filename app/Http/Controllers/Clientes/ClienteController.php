<?php

namespace App\Http\Controllers\Clientes;

use App\Http\Controllers\Controller;
use App\Models\Clientes\Cliente;
use Illuminate\Http\Request;
use App\Http\Requests\Clientes\StoreClienteRequest;
use App\Models\Equipos\Equipo;

class ClienteController extends Controller
{
    //

    public function index()
    {
        $clientes = Cliente::all();
        return view('clientes.index', compact('clientes'));
    }

    public function create()
    {
        return view('clientes.create');
    }

    public function store(StoreClienteRequest $request)
    {
        $cliente = Cliente::create($request->validated());
        return redirect()->route(route: 'clientes.index')->with('success', 'Cliente created successfully.');
    }

    public function show(Cliente $cliente)
    {
        return view('clientes.show', compact('cliente'));
    }

    public function edit(Cliente $cliente)
    {
        return view('clientes.edit', compact('cliente'));
    }

    public function update(StoreClienteRequest $request, Cliente $cliente)
    {
        $cliente->update($request->validated());
        return redirect()->route('clientes.index')->with('success', 'Cliente updated successfully.');
    }

    public function destroy(Cliente $cliente)
    {
        $cliente->delete();
        return redirect()->route('clientes.index')->with('success', 'Cliente deleted successfully.');
    }
    public function getSucursales(Cliente $cliente)
{
    $sucursales = $cliente->sucursales;
    return response()->json($sucursales);
}

public function checkNombre(Request $request)
{
    dd("sdfsdfsd");
    $exists = Cliente::where('nombre', 'LIKE', '%' . $request->nombre . '%')->exists();
    return response()->json(['exists' => $exists]);
}


}
