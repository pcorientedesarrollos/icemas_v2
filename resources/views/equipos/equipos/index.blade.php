@extends('layouts.modern')

@section('page-title', 'Equipos')
@section('page-subtitle', 'Gestión de equipos y dispositivos')

@section('content')
<div class="space-y-6" x-data="{
    filtersOpen: {{ request()->hasAny(['nombre', 'marca', 'tipo', 'cliente', 'serie', 'estado']) ? 'true' : 'false' }}
}">
    {{-- Filtros de búsqueda --}}
    <div class="bg-white rounded-lg shadow-sm overflow-hidden">
        <div class="bg-gradient-to-r from-primary-600 to-primary-700 px-6 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="bg-white/20 p-2 rounded-lg">
                        <i class="fas fa-filter text-white"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-white">Filtros de búsqueda</h3>
                </div>
                <button @click="filtersOpen = !filtersOpen"
                        class="text-white hover:bg-white/20 p-2 rounded-lg transition-colors duration-200">
                    <i :class="filtersOpen ? 'fa-chevron-up' : 'fa-chevron-down'" class="fas"></i>
                </button>
            </div>
        </div>

        <div x-show="filtersOpen" x-transition class="p-6">
            <form action="{{ route('equipos.index') }}" method="GET" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    {{-- Nombre --}}
                    <div>
                        <label for="nombre" class="block text-sm font-medium text-gray-700 mb-1">
                            <i class="fas fa-desktop text-gray-400 mr-1"></i> Nombre
                        </label>
                        <input type="text" name="nombre" id="nombre"
                               value="{{ request('nombre') }}"
                               placeholder="Buscar por nombre"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                    </div>

                    {{-- Marca --}}
                    <div>
                        <label for="marca" class="block text-sm font-medium text-gray-700 mb-1">
                            <i class="fas fa-tag text-gray-400 mr-1"></i> Marca
                        </label>
                        <input type="text" name="marca" id="marca"
                               value="{{ request('marca') }}"
                               placeholder="Buscar por marca"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                    </div>

                    {{-- Tipo --}}
                    <div>
                        <label for="tipo" class="block text-sm font-medium text-gray-700 mb-1">
                            <i class="fas fa-th-list text-gray-400 mr-1"></i> Tipo
                        </label>
                        <input type="text" name="tipo" id="tipo"
                               value="{{ request('tipo') }}"
                               placeholder="Buscar por tipo"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                    </div>

                    {{-- Cliente --}}
                    <div>
                        <label for="cliente" class="block text-sm font-medium text-gray-700 mb-1">
                            <i class="fas fa-user text-gray-400 mr-1"></i> Cliente
                        </label>
                        <input type="text" name="cliente" id="cliente"
                               value="{{ request('cliente') }}"
                               placeholder="Buscar por cliente"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                    </div>

                    {{-- No. Serie --}}
                    <div>
                        <label for="serie" class="block text-sm font-medium text-gray-700 mb-1">
                            <i class="fas fa-barcode text-gray-400 mr-1"></i> No. Serie
                        </label>
                        <input type="text" name="serie" id="serie"
                               value="{{ request('serie') }}"
                               placeholder="Buscar por No. Serie"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                    </div>

                    {{-- Estado --}}
                    <div>
                        <label for="estado" class="block text-sm font-medium text-gray-700 mb-1">
                            <i class="fas fa-toggle-on text-gray-400 mr-1"></i> Estado
                        </label>
                        <select name="estado" id="estado"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                            <option value="">Todos</option>
                            <option value="1" {{ request('estado') === '1' ? 'selected' : '' }}>Activo</option>
                            <option value="0" {{ request('estado') === '0' ? 'selected' : '' }}>Inactivo</option>
                        </select>
                    </div>
                </div>

                {{-- Botones de acción --}}
                <div class="flex flex-wrap gap-3 pt-4 border-t border-gray-200">
                    <button type="submit"
                            class="px-6 py-2.5 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors duration-200 flex items-center">
                        <i class="fas fa-search mr-2"></i> Buscar
                    </button>
                    <a href="{{ route('equipos.index') }}"
                       class="px-6 py-2.5 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors duration-200 flex items-center">
                        <i class="fas fa-sync mr-2"></i> Limpiar
                    </a>
                    <a href="{{ route('equipos.create') }}"
                       class="ml-auto px-6 py-2.5 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors duration-200 flex items-center">
                        <i class="fas fa-plus mr-2"></i> Agregar Equipo
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- Resultados --}}
    @if(request()->hasAny(['nombre', 'marca', 'tipo', 'cliente', 'serie', 'estado']))
        <div class="bg-white rounded-lg shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <div>
                    <h3 class="text-lg font-semibold text-gray-800">
                        Resultados de la búsqueda
                        @if($equipos->total() > 0)
                            <span class="text-sm font-normal text-gray-500">({{ $equipos->total() }} equipos)</span>
                        @endif
                    </h3>
                </div>
            </div>

            @if($equipos->count() > 0)
                {{-- Tabla de equipos --}}
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">F. Alta</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Cliente</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Sucursal</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipo</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Marca</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nombre</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No. Serie</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($equipos as $equipo)
                                <tr class="hover:bg-gray-50 transition-colors duration-150">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="text-sm font-medium text-gray-900">#{{ $loop->count - $loop->iteration + 1 }}</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="text-sm text-gray-700">
                                            {{ $equipo->created_at ? $equipo->created_at->format('d/m/Y') : 'S/F' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ $equipo->cliente->nombre }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-700">{{ $equipo->sucursal->nombre }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-700">{{ $equipo->tipoEquipo->nombre }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-700">{{ $equipo->marca->nombre }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <a href="{{ route('equipos.show', $equipo->id_equipo) }}"
                                           class="text-sm font-medium text-primary-600 hover:text-primary-700">
                                            {{ $equipo->nombre }}
                                        </a>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-700 font-mono">{{ $equipo->serie }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($equipo->estado)
                                            <x-tailwind.badge variant="success">Activo</x-tailwind.badge>
                                        @else
                                            <x-tailwind.badge variant="danger">Inactivo</x-tailwind.badge>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        <x-tailwind.dropdown>
                                            <x-slot name="trigger">
                                                <button class="text-gray-600 hover:text-gray-900 p-2">
                                                    <i class="fas fa-ellipsis-v"></i>
                                                </button>
                                            </x-slot>

                                            <a href="{{ route('equipos.show', $equipo->id_equipo) }}"
                                               class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                                                <i class="fas fa-eye mr-2 text-blue-500"></i> Ver detalles
                                            </a>
                                            <a href="{{ route('equipos.edit', $equipo->id_equipo) }}"
                                               class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                                                <i class="fas fa-edit mr-2 text-yellow-500"></i> Editar
                                            </a>
                                            <a href="{{ route('equipos.servicios', $equipo->id_equipo) }}"
                                               class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                                                <i class="fas fa-tools mr-2 text-green-500"></i> Ver servicios
                                            </a>
                                            <a href="{{ route('equipos.servicios.create', $equipo->id_equipo) }}"
                                               class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                                                <i class="fas fa-plus mr-2 text-primary-500"></i> Nuevo servicio
                                            </a>
                                            <div class="border-t border-gray-200"></div>
                                            <form action="{{ route('equipos.destroy', $equipo->id_equipo) }}" method="POST"
                                                  onsubmit="return confirm('¿Está seguro de que desea eliminar este equipo?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="w-full text-left px-4 py-2 text-red-600 hover:bg-red-50">
                                                    <i class="fas fa-trash mr-2"></i> Eliminar
                                                </button>
                                            </form>
                                        </x-tailwind.dropdown>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Paginación --}}
                <div class="px-6 py-4 border-t border-gray-200">
                    {{ $equipos->links() }}
                </div>
            @else
                <div class="px-6 py-12 text-center">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-gray-100 rounded-full mb-4">
                        <i class="fas fa-search text-gray-400 text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 mb-1">No se encontraron equipos</h3>
                    <p class="text-gray-500">No hay equipos que coincidan con los criterios de búsqueda.</p>
                </div>
            @endif
        </div>
    @else
        {{-- Estado inicial --}}
        <div class="bg-white rounded-lg shadow-sm p-12 text-center">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-primary-100 rounded-full mb-4">
                <i class="fas fa-laptop text-primary-600 text-3xl"></i>
            </div>
            <h3 class="text-xl font-semibold text-gray-900 mb-2">Buscar Equipos</h3>
            <p class="text-gray-600 mb-6">Use los filtros de búsqueda para encontrar equipos específicos</p>
            <a href="{{ route('equipos.create') }}"
               class="inline-flex items-center px-6 py-3 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors duration-200">
                <i class="fas fa-plus mr-2"></i> Agregar Nuevo Equipo
            </a>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
<script>
$(document).ready(function() {
    // Configuración común para todos los autocomplete
    const autocompleteConfig = {
        minLength: 2,
        delay: 300,
        classes: {
            "ui-autocomplete": "bg-white border border-gray-300 rounded-lg shadow-lg mt-1 max-h-60 overflow-auto"
        }
    };

    // Autocompletado para nombre
    $('input[name="nombre"]').autocomplete({
        ...autocompleteConfig,
        source: "{{ route('equipos.autocomplete.nombre') }}"
    });

    // Autocompletado para marca
    $('input[name="marca"]').autocomplete({
        ...autocompleteConfig,
        source: "{{ route('equipos.autocomplete.marca') }}"
    });

    // Autocompletado para tipo
    $('input[name="tipo"]').autocomplete({
        ...autocompleteConfig,
        source: "{{ route('equipos.autocomplete.tipo') }}"
    });

    // Autocompletado para cliente
    $('input[name="cliente"]').autocomplete({
        ...autocompleteConfig,
        source: "{{ route('equipos.autocomplete.cliente') }}"
    });

    // Autocompletado para serie
    $('input[name="serie"]').autocomplete({
        ...autocompleteConfig,
        source: "{{ route('equipos.autocomplete.serie') }}"
    });
});
</script>
@endpush