@extends('layouts.modern')

@section('page-title', 'Equipos')
@section('page-subtitle', 'Gestión de equipos y dispositivos')

@section('content')
<div class="space-y-6">
    {{-- Buscador --}}
    <div class="bg-white rounded-lg shadow-sm p-6">
        <form action="{{ route('equipos.index') }}" method="GET">
            <div class="flex flex-col md:flex-row gap-4">
                <div class="flex-1">
                    <label for="search" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-search text-gray-400 mr-1"></i> Buscar equipo
                    </label>
                    <input type="text"
                           name="search"
                           id="search"
                           value="{{ request('search') }}"
                           placeholder="Buscar por nombre, marca, serie o cliente"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                </div>
                <div class="flex gap-2 items-end">
                    <button type="submit"
                            class="px-6 py-2.5 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors duration-200">
                        <i class="fas fa-search mr-2"></i> Buscar
                    </button>
                    <a href="{{ route('equipos.index') }}"
                       class="px-6 py-2.5 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors duration-200">
                        <i class="fas fa-sync mr-2"></i> Limpiar
                    </a>
                </div>
            </div>
        </form>
    </div>

    {{-- Resultados --}}
    <div class="bg-white rounded-lg shadow-sm">
        <div class="px-6 py-4 border-b border-gray-200 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h3 class="text-lg font-semibold text-gray-800">
                    Equipos
                    @if(isset($equipos) && $equipos->total() > 0)
                        <span class="text-sm font-normal text-gray-500">({{ $equipos->total() }} equipos)</span>
                    @endif
                </h3>
            </div>
            <a href="{{ route('equipos.create') }}"
               class="flex items-center px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors duration-200">
                <i class="fas fa-plus mr-2"></i> Agregar Equipo
            </a>
        </div>

        <div class="p-6">
            @php
                $hasSearch = request()->has('search') && !empty(request('search'));
            @endphp

            @if(!$hasSearch)
                <div class="text-center py-12">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-100 text-blue-600 rounded-full mb-4">
                        <i class="fas fa-info-circle text-2xl"></i>
                    </div>
                    <p class="text-gray-600">Utilice el buscador para encontrar equipos</p>
                </div>
            @elseif($equipos->isEmpty())
                <div class="text-center py-12">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-yellow-100 text-yellow-600 rounded-full mb-4">
                        <i class="fas fa-exclamation-triangle text-2xl"></i>
                    </div>
                    <p class="text-gray-600">No se encontraron resultados para: <strong>"{{ request('search') }}"</strong></p>
                </div>
            @else
                {{-- Tabla Desktop --}}
                <div class="hidden lg:block overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-gray-200">
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nombre</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Marca</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipo</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Serie</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Cliente</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($equipos as $equipo)
                                <tr class="hover:bg-gray-50 transition-colors duration-150">
                                    <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $equipo->nombre }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-600">{{ $equipo->marca->nombre ?? 'N/A' }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-600">{{ $equipo->tipoEquipo->nombre ?? 'N/A' }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-600">{{ $equipo->serie }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-600">{{ $equipo->cliente->nombre ?? 'N/A' }}</td>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center space-x-2">
                                            <a href="{{ route('equipos.show', $equipo) }}"
                                               class="text-blue-600 hover:text-blue-800 transition-colors"
                                               title="Ver detalles">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('equipos.edit', $equipo) }}"
                                               class="text-yellow-600 hover:text-yellow-800 transition-colors"
                                               title="Editar">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="{{ route('equipos.servicios', $equipo) }}"
                                               class="text-green-600 hover:text-green-800 transition-colors"
                                               title="Ver servicios">
                                                <i class="fas fa-clipboard-list"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Cards Mobile --}}
                <div class="lg:hidden space-y-4">
                    @foreach($equipos as $equipo)
                        <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow duration-200">
                            <div class="flex justify-between items-start mb-3">
                                <div>
                                    <p class="font-semibold text-gray-900 text-lg">{{ $equipo->nombre }}</p>
                                    <p class="text-sm text-gray-500">{{ $equipo->marca->nombre ?? 'N/A' }}</p>
                                </div>
                            </div>

                            <div class="space-y-2 text-sm mb-4">
                                <div class="flex items-center">
                                    <i class="fas fa-tag text-gray-400 w-5"></i>
                                    <span class="text-gray-600">{{ $equipo->tipoEquipo->nombre ?? 'N/A' }}</span>
                                </div>
                                <div class="flex items-center">
                                    <i class="fas fa-barcode text-gray-400 w-5"></i>
                                    <span class="text-gray-600">{{ $equipo->serie }}</span>
                                </div>
                                <div class="flex items-center">
                                    <i class="fas fa-user text-gray-400 w-5"></i>
                                    <span class="text-gray-600">{{ $equipo->cliente->nombre ?? 'N/A' }}</span>
                                </div>
                            </div>

                            <div class="flex gap-2 pt-3 border-t border-gray-200">
                                <a href="{{ route('equipos.show', $equipo) }}"
                                   class="flex-1 text-center px-3 py-2 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200 transition-colors text-sm">
                                    <i class="fas fa-eye"></i> Ver
                                </a>
                                <a href="{{ route('equipos.edit', $equipo) }}"
                                   class="flex-1 text-center px-3 py-2 bg-yellow-100 text-yellow-700 rounded-lg hover:bg-yellow-200 transition-colors text-sm">
                                    <i class="fas fa-edit"></i> Editar
                                </a>
                                <a href="{{ route('equipos.servicios', $equipo) }}"
                                   class="flex-1 text-center px-3 py-2 bg-green-100 text-green-700 rounded-lg hover:bg-green-200 transition-colors text-sm">
                                    <i class="fas fa-clipboard-list"></i> Servicios
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Paginación --}}
                @if($equipos->hasPages())
                    <div class="mt-6 flex justify-center">
                        {{ $equipos->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>
</div>
@endsection
