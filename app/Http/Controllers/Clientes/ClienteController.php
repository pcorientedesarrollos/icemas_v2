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
    // Verificar si el nombre ya existe
    $existingCliente = Cliente::where('nombre', $request->nombre)->first();
    if ($existingCliente) {
        return redirect()->route('clientes.create')
            ->withInput($request->all())
            ->withErrors(['nombre' => 'El nombre del cliente ya existe.']);
    }

    // Crear el cliente si el nombre no está duplicado
    $cliente = Cliente::create($request->validated());
    return redirect()->route('clientes.index')->with('success', 'Cliente creado exitosamente.');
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
    try {
        \Log::info('Recibida petición de verificación de nombre', [
            'nombre' => $request->query('nombre'),
            'method' => $request->method(),
            'headers' => $request->headers->all()
        ]);

        $nombre = $request->query('nombre');
        $exists = Cliente::where('nombre', $nombre)->exists();

        \Log::info('Resultado de la verificación', [
            'nombre' => $nombre,
            'exists' => $exists
        ]);

        return response()->json([
            'exists' => $exists,
            'checked_name' => $nombre
        ]);
    } catch (\Exception $e) {
        \Log::error('Error en checkNombre', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);

        return response()->json([
            'error' => 'Error al verificar el nombre'
        ], 500);
    }
}
}
