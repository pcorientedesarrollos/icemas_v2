@extends('layouts.modern')

@section('page-title', 'Detalles del Cliente')
@section('page-subtitle', $cliente->nombre)

@section('content')
<div class="space-y-6">
    {{-- Header con acciones --}}
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center space-x-4">
            <a href="{{ route('clientes.index') }}"
               class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors duration-200">
                <i class="fas fa-arrow-left mr-2"></i> Volver
            </a>
        </div>
        <div class="flex items-center space-x-3">
            <a href="{{ route('clientes.edit', $cliente->id_cliente) }}"
               class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200">
                <i class="fas fa-edit mr-2"></i> Editar
            </a>
        </div>
    </div>

    {{-- Información del Cliente --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4 rounded-t-xl">
            <div class="flex items-center space-x-3">
                <div class="bg-white/20 p-2 rounded-lg">
                    <i class="fas fa-building text-white text-xl"></i>
                </div>
                <h3 class="text-lg font-semibold text-white">Información del Cliente</h3>
            </div>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="border-b border-gray-100 pb-4">
                    <label class="block text-sm font-medium text-gray-500 mb-1">
                        <i class="fas fa-hashtag text-gray-400 mr-1"></i> ID
                    </label>
                    <p class="text-base font-semibold text-gray-900">#{{ $cliente->id_cliente }}</p>
                </div>
                <div class="border-b border-gray-100 pb-4">
                    <label class="block text-sm font-medium text-gray-500 mb-1">
                        <i class="fas fa-user text-gray-400 mr-1"></i> Nombre
                    </label>
                    <p class="text-base text-gray-900">{{ $cliente->nombre }}</p>
                </div>
                <div class="border-b border-gray-100 pb-4">
                    <label class="block text-sm font-medium text-gray-500 mb-1">
                        <i class="fas fa-building text-gray-400 mr-1"></i> Empresa
                    </label>
                    <p class="text-base text-gray-900">{{ $cliente->empresa }}</p>
                </div>
                <div class="border-b border-gray-100 pb-4">
                    <label class="block text-sm font-medium text-gray-500 mb-1">
                        <i class="fas fa-phone text-gray-400 mr-1"></i> Teléfono
                    </label>
                    <p class="text-base text-gray-900">{{ $cliente->telefono ?: 'No registrado' }}</p>
                </div>
                <div class="border-b border-gray-100 pb-4">
                    <label class="block text-sm font-medium text-gray-500 mb-1">
                        <i class="fas fa-calendar text-gray-400 mr-1"></i> Fecha de Registro
                    </label>
                    <p class="text-base text-gray-900">
                        {{ $cliente->created_at ? $cliente->created_at->format('d/m/Y') : 'N/A' }}
                    </p>
                </div>
                <div class="border-b border-gray-100 pb-4">
                    <label class="block text-sm font-medium text-gray-500 mb-1">
                        <i class="fas fa-map-marker-alt text-gray-400 mr-1"></i> Sucursales
                    </label>
                    <p class="text-base font-semibold text-blue-600">{{ $cliente->sucursales->count() }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Sucursales --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <div class="flex items-center space-x-2">
                <div class="bg-green-100 p-2 rounded-lg">
                    <i class="fas fa-map-marker-alt text-green-600"></i>
                </div>
                <h3 class="font-heading font-semibold text-gray-800">Sucursales</h3>
            </div>
            <a href="{{ route('clientes.sucursales.create', $cliente->id_cliente) }}"
               class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors duration-200">
                <i class="fas fa-plus mr-2"></i> Nueva Sucursal
            </a>
        </div>
        <div class="p-6">
            @if($cliente->sucursales->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Nombre
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Dirección
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Teléfono
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Contacto
                                </th>
                                <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Acciones
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($cliente->sucursales as $sucursal)
                                <tr class="hover:bg-gray-50 transition-colors" x-data="{ menuOpen: false }">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        {{ $sucursal->nombre }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-700">
                                        {{ $sucursal->direccion }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                        {{ $sucursal->telefono }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                        {{ $sucursal->contacto }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm relative">
                                        <div class="relative inline-block text-left">
                                            <button @click="menuOpen = !menuOpen"
                                                    @click.away="menuOpen = false"
                                                    class="inline-flex items-center justify-center w-8 h-8 text-gray-400 hover:text-gray-600 focus:outline-none focus:ring-0 border-0 bg-transparent rounded-lg hover:bg-gray-100 transition-colors">
                                                <i class="fas fa-ellipsis-v"></i>
                                            </button>

                                            <div x-show="menuOpen"
                                                 x-cloak
                                                 class="absolute right-0 mt-2 w-48 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 z-50">
                                                <div class="py-1">
                                                    <a href="{{ route('sucursales.edit', $sucursal->id_sucursal) }}"
                                                       class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 no-underline">
                                                        <i class="fas fa-edit w-5 text-yellow-600"></i>
                                                        <span class="ml-3">Editar</span>
                                                    </a>
                                                    <a href="{{ route('equipos.index') }}?sucursal={{ $sucursal->id_sucursal }}"
                                                       class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 no-underline">
                                                        <i class="fas fa-laptop w-5 text-purple-600"></i>
                                                        <span class="ml-3">Equipos</span>
                                                    </a>
                                                    <a href="{{ route('sucursales.servicios', $sucursal->id_sucursal) }}"
                                                       class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 no-underline">
                                                        <i class="fas fa-tools w-5 text-green-600"></i>
                                                        <span class="ml-3">Servicios</span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-12">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-gray-100 rounded-full mb-4">
                        <i class="fas fa-map-marker-alt text-gray-400 text-2xl"></i>
                    </div>
                    <p class="text-gray-500 text-base">Este cliente no tiene sucursales registradas.</p>
                    <a href="{{ route('clientes.sucursales.create', $cliente->id_cliente) }}"
                       class="inline-flex items-center mt-4 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                        <i class="fas fa-plus mr-2"></i> Agregar Primera Sucursal
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
