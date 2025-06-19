<?php

namespace App\Http\Controllers\Clientes;

use App\Http\Controllers\Controller;
use App\Http\Requests\Clientes\StoreClienteRequest;
use App\Models\Clientes\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    //

    // public function index()
    // {
    //     $clientes = Cliente::all();
    //     return view('clientes.index', compact('clientes'));
    // }

    public function index(Request $request)
    {
        // Si no hay búsqueda activa, devolver colección vacía
    if (!$request->filled('search')) {
        $clientes = collect(); // Colección vacía
        return view('clientes.index', compact('clientes'));
    }

     $query = Cliente::query();

    if ($request->filled('search')) {
        $searchTerm = $request->search;
        $query->where(function($q) use ($searchTerm) {
            $q->where('nombre', 'LIKE', '%' . $searchTerm . '%')
              ->orWhere('empresa', 'LIKE', '%' . $searchTerm . '%')
              ->orWhere('telefono', 'LIKE', '%' . $searchTerm . '%');
        });
    }

    $clientes = $query->paginate(10);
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
        $nombre = $request->query('nombre');
        $exists = Cliente::where('nombre', $nombre)->exists();

        return response()->json(['exists' => $exists]);
    }

    public function autocomplete(Request $request)
{
    $term = $request->get('term');

    $results = Cliente::where('nombre', 'LIKE', '%' . $term . '%')
        ->orWhere('empresa', 'LIKE', '%' . $term . '%')
        ->orWhere('telefono', 'LIKE', '%' . $term . '%')
        ->select('nombre', 'empresa', 'telefono')
        ->take(10)
        ->get()
        ->map(function($cliente) {
            return [
                'value' => $cliente->nombre,
                'label' => "{$cliente->nombre} - {$cliente->empresa} ({$cliente->telefono})"
            ];
        });

    return response()->json($results);
}
}
