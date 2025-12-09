@extends('layouts.modern')

@section('page-title', 'Sucursales')
@section('page-subtitle', 'Gestión de sucursales por cliente')

@section('content')
    <div class="space-y-6">
        {{-- Header --}}
        <div class="bg-white rounded-lg shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-2xl font-bold text-gray-800">Sucursales</h3>
                    <p class="text-gray-600 mt-1">{{ $sucursales->count() }} sucursales registradas</p>
                </div>
                <div class="bg-green-100 text-green-600 p-4 rounded-lg">
                    <i class="fas fa-map-marker-alt text-3xl"></i>
                </div>
            </div>
        </div>

        {{-- Tabla --}}
        <div class="bg-white rounded-lg shadow-sm">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800">Lista de Sucursales</h3>
            </div>

            <div class="p-6">
                @if($sucursales->isEmpty())
                    <div class="text-center py-12">
                        <div
                            class="inline-flex items-center justify-center w-16 h-16 bg-gray-100 text-gray-400 rounded-full mb-4">
                            <i class="fas fa-map-marker-alt text-2xl"></i>
                        </div>
                        <p class="text-gray-600">No hay sucursales registradas</p>
                    </div>
                @else
                    {{-- Tabla Desktop --}}
                    <div class="hidden md:block overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b border-gray-200">
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        ID</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Cliente</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Nombre</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Dirección</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Teléfono</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Contacto</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Acciones</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($sucursales as $sucursal)
                                    <tr class="hover:bg-gray-50 transition-colors duration-150">
                                        <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $sucursal->id_sucursal }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-900">{{ $sucursal->cliente->nombre ?? 'N/A' }}</td>
                                        <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $sucursal->nombre }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-600">{{ $sucursal->direccion }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-600">
                                            <i class="fas fa-phone text-gray-400 mr-1"></i>
                                            {{ $sucursal->telefono }}
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-600">{{ $sucursal->contacto }}</td>
                                        <td class="px-4 py-3">
                                            <div class="flex items-center space-x-2">
                                                <a href="{{ route('sucursales.show', $sucursal->id_sucursal) }}"
                                                    class="text-blue-600 hover:text-blue-800 transition-colors"
                                                    title="Ver detalles">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('sucursales.edit', $sucursal->id_sucursal) }}"
                                                    class="text-yellow-600 hover:text-yellow-800 transition-colors" title="Editar">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="{{ route('sucursales.servicios', $sucursal->id_sucursal) }}"
                                                    class="text-green-600 hover:text-green-800 transition-colors"
                                                    title="Ver servicios">
                                                    <i class="fas fa-tools"></i>
                                                </a>
                                                <form action="{{ route('sucursales.destroy', $sucursal->id_sucursal) }}"
                                                    method="POST" class="inline"
                                                    onsubmit="return confirm('¿Está seguro de eliminar esta sucursal?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-800 transition-colors"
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

                    {{-- Cards Mobile --}}
                    <div class="md:hidden space-y-4">
                        @foreach($sucursales as $sucursal)
                            <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow duration-200">
                                <div class="flex justify-between items-start mb-3">
                                    <div>
                                        <p class="text-sm text-gray-500">Sucursal #{{ $sucursal->id_sucursal }}</p>
                                        <p class="font-semibold text-gray-900 text-lg">{{ $sucursal->nombre }}</p>
                                    </div>
                                </div>

                                <div class="space-y-2 text-sm mb-4">
                                    <div class="flex items-center">
                                        <i class="fas fa-building text-gray-400 w-5"></i>
                                        <span class="text-gray-600">{{ $sucursal->cliente->nombre ?? 'N/A' }}</span>
                                    </div>
                                    <div class="flex items-center">
                                        <i class="fas fa-map-marker-alt text-gray-400 w-5"></i>
                                        <span class="text-gray-600">{{ $sucursal->direccion }}</span>
                                    </div>
                                    <div class="flex items-center">
                                        <i class="fas fa-phone text-gray-400 w-5"></i>
                                        <span class="text-gray-600">{{ $sucursal->telefono }}</span>
                                    </div>
                                    <div class="flex items-center">
                                        <i class="fas fa-user text-gray-400 w-5"></i>
                                        <span class="text-gray-600">{{ $sucursal->contacto }}</span>
                                    </div>
                                </div>

                                <div class="flex gap-2 pt-3 border-t border-gray-200">
                                    <a href="{{ route('sucursales.show', $sucursal->id_sucursal) }}"
                                        class="flex-1 text-center px-3 py-2 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200 transition-colors text-sm">
                                        <i class="fas fa-eye"></i> Ver
                                    </a>
                                    <a href="{{ route('sucursales.edit', $sucursal->id_sucursal) }}"
                                        class="flex-1 text-center px-3 py-2 bg-yellow-100 text-yellow-700 rounded-lg hover:bg-yellow-200 transition-colors text-sm">
                                        <i class="fas fa-edit"></i> Editar
                                    </a>
                                    <a href="{{ route('sucursales.servicios', $sucursal->id_sucursal) }}"
                                        class="flex-1 text-center px-3 py-2 bg-green-100 text-green-700 rounded-lg hover:bg-green-200 transition-colors text-sm">
                                        <i class="fas fa-tools"></i> Servicios
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection