@extends('layouts.app')

@section('main-content')
<div class="container-fluid px-4 py-6">
    {{-- Header con título y botón --}}
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Clientes</h1>
        <a href="{{ route('clientes.create') }}" class="btn-primary-tw inline-flex items-center gap-2">
            <i class="fas fa-plus"></i>
            <span>Agregar Cliente</span>
        </a>
    </div>

    {{-- Card de búsqueda con Tailwind --}}
    <x-tailwind.card title="Búsqueda de clientes" class="mb-6">
        <form action="{{ route('clientes.index') }}" method="GET" class="space-y-4">
            <div class="flex gap-3">
                <input
                    type="text"
                    name="search"
                    class="input-tw flex-1"
                    placeholder="Buscar por nombre, empresa o teléfono"
                    value="{{ request('search') }}"
                >
                <button type="submit" class="btn-primary-tw inline-flex items-center gap-2">
                    <i class="fas fa-search"></i>
                    <span>Buscar</span>
                </button>
                <a href="{{ route('clientes.index') }}" class="btn-outline-tw inline-flex items-center gap-2">
                    <i class="fas fa-sync"></i>
                    <span>Limpiar</span>
                </a>
            </div>
        </form>
    </x-tailwind.card>

    {{-- Card de resultados --}}
    <x-tailwind.card title="Resultados">
        @php
            $hasSearch = request()->has('search') && !empty(request('search'));
        @endphp

        @if(!$hasSearch)
            <x-tailwind.alert variant="info">
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                    </svg>
                    <span class="font-medium">Por favor, utiliza el buscador para encontrar clientes.</span>
                </div>
            </x-tailwind.alert>
        @elseif($clientes->isEmpty())
            <x-tailwind.alert variant="warning">
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    <span class="font-medium">No se encontraron clientes con los criterios de búsqueda.</span>
                </div>
            </x-tailwind.alert>
        @else
            {{-- Tabla moderna con Tailwind --}}
            <div class="overflow-x-auto">
                <table class="table-tw">
                    <thead class="table-header-tw">
                        <tr>
                            <th class="table-header-cell-tw">ID</th>
                            <th class="table-header-cell-tw">Nombre</th>
                            <th class="table-header-cell-tw">Empresa</th>
                            <th class="table-header-cell-tw">Teléfono</th>
                            <th class="table-header-cell-tw">Sucursales</th>
                            <th class="table-header-cell-tw text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($clientes as $cliente)
                            <tr class="table-row-tw">
                                <td class="table-cell-tw">
                                    <x-tailwind.badge variant="primary">
                                        #{{ $cliente->id_cliente }}
                                    </x-tailwind.badge>
                                </td>
                                <td class="table-cell-tw font-medium text-gray-900">
                                    {{ $cliente->nombre }}
                                </td>
                                <td class="table-cell-tw text-gray-600">
                                    {{ $cliente->empresa }}
                                </td>
                                <td class="table-cell-tw text-gray-600">
                                    <div class="flex items-center gap-2">
                                        <i class="fas fa-phone text-gray-400"></i>
                                        {{ $cliente->telefono }}
                                    </div>
                                </td>
                                <td class="table-cell-tw">
                                    <x-tailwind.badge variant="success">
                                        {{ $cliente->sucursales_count ?? 0 }} sucursales
                                    </x-tailwind.badge>
                                </td>
                                <td class="table-cell-tw text-right">
                                    <div class="flex justify-end gap-2">
                                        <a href="{{ route('clientes.show', $cliente->id_cliente) }}"
                                           class="inline-flex items-center px-3 py-1 bg-blue-100 hover:bg-blue-200 text-blue-700 rounded-lg transition-colors"
                                           title="Ver detalles">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('clientes.edit', $cliente->id_cliente) }}"
                                           class="inline-flex items-center px-3 py-1 bg-yellow-100 hover:bg-yellow-200 text-yellow-700 rounded-lg transition-colors"
                                           title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('clientes.destroy', $cliente->id_cliente) }}"
                                              method="POST"
                                              class="inline-block"
                                              onsubmit="return confirm('¿Estás seguro de eliminar este cliente?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="inline-flex items-center px-3 py-1 bg-red-100 hover:bg-red-200 text-red-700 rounded-lg transition-colors"
                                                    title="Eliminar">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Paginación --}}
            <div class="mt-6">
                {{ $clientes->links() }}
            </div>
        @endif
    </x-tailwind.card>
</div>
@endsection
