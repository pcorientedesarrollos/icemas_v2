@extends('layouts.modern')

@section('page-title', 'Servicios')
@section('page-subtitle', 'Gestión de servicios técnicos')

@section('content')
<div class="space-y-6">
    {{-- Header con botón de acción --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Servicios Técnicos</h2>
            <p class="text-sm text-gray-500 mt-1">
                @if(isset($servicios) && $servicios->total() > 0)
                    Mostrando {{ $servicios->count() }} de {{ $servicios->total() }} servicios
                @else
                    Sin filtros aplicados
                @endif
            </p>
        </div>
        <a href="{{ route('servicios.create') }}"
           class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-xl hover:from-blue-700 hover:to-blue-800 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
            <i class="fas fa-plus mr-2"></i>
            <span class="font-semibold">Nuevo Servicio</span>
        </a>
    </div>

    {{-- Filtros compactos y profesionales --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100">
        <form action="{{ route('servicios.index') }}" method="GET" id="formFiltros" class="p-4">
            <div class="flex items-center gap-3">
                {{-- Búsqueda --}}
                <input type="text" name="busqueda" id="busqueda" value="{{ request('busqueda') }}"
                       placeholder="Cliente, Folio, Equipo, No. Serie o Detalle..."
                       class="flex-1 px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                       autocomplete="off">

                {{-- Año --}}
                <select name="anio" id="anio"
                        class="w-32 px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Año</option>
                    @for($year = now()->year; $year >= 2020; $year--)
                        <option value="{{ $year }}" {{ request('anio', now()->year) == $year ? 'selected' : '' }}>
                            {{ $year }}
                        </option>
                    @endfor
                </select>

                {{-- Mes --}}
                <select name="mes" id="mes"
                        class="w-40 px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Mes</option>
                    @php
                        $meses = [
                            1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
                            5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
                            9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
                        ];
                    @endphp
                    @foreach($meses as $num => $nombre)
                        <option value="{{ $num }}" {{ request('mes', now()->month) == $num ? 'selected' : '' }}>
                            {{ $nombre }}
                        </option>
                    @endforeach
                </select>

                {{-- Estado --}}
                <select name="estado" id="estado"
                        class="w-48 px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Todos los Estados</option>
                    <option value="Pendiente" {{ request('estado') == 'Pendiente' ? 'selected' : '' }}>Pendiente</option>
                    <option value="En proceso" {{ request('estado') == 'En proceso' ? 'selected' : '' }}>En proceso</option>
                    <option value="Completado" {{ request('estado') == 'Completado' ? 'selected' : '' }}>Completado</option>
                    <option value="Cancelado" {{ request('estado') == 'Cancelado' ? 'selected' : '' }}>Cancelado</option>
                </select>

                {{-- Botón Limpiar --}}
                <a href="{{ route('servicios.index') }}"
                   class="px-3 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200"
                   title="Limpiar filtros">
                    <i class="fas fa-sync-alt"></i>
                </a>
            </div>

            {{-- Indicadores de filtros activos - Más compactos --}}
            @if(request()->hasAny(['busqueda', 'anio', 'mes', 'estado']))
                <div class="mt-3 flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center px-2.5 py-1 bg-blue-50 text-blue-700 rounded-md text-xs font-medium">
                        <i class="fas fa-filter mr-1 text-xs"></i>
                        {{ count(array_filter(request()->only(['busqueda', 'anio', 'mes', 'estado']))) }} filtro(s)
                    </span>
                    @if(request('busqueda'))
                        <span class="inline-flex items-center px-2.5 py-1 bg-purple-50 text-purple-700 rounded-md text-xs">
                            <i class="fas fa-search mr-1 text-xs"></i>
                            <span class="max-w-[200px] truncate">{{ request('busqueda') }}</span>
                        </span>
                    @endif
                    @if(request('anio'))
                        <span class="inline-flex items-center px-2.5 py-1 bg-green-50 text-green-700 rounded-md text-xs">
                            <i class="fas fa-calendar mr-1 text-xs"></i>
                            Año {{ request('anio') }}
                        </span>
                    @endif
                    @if(request('mes'))
                        <span class="inline-flex items-center px-2.5 py-1 bg-green-50 text-green-700 rounded-md text-xs">
                            <i class="fas fa-calendar mr-1 text-xs"></i>
                            @php
                                $meses = [1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril', 5 => 'Mayo', 6 => 'Junio',
                                          7 => 'Julio', 8 => 'Agosto', 9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'];
                            @endphp
                            {{ $meses[request('mes')] }}
                        </span>
                    @endif
                    @if(request('estado'))
                        <span class="inline-flex items-center px-2.5 py-1 bg-indigo-50 text-indigo-700 rounded-md text-xs">
                            <i class="fas fa-tag mr-1 text-xs"></i> {{ request('estado') }}
                        </span>
                    @endif
                </div>
            @endif
        </form>
    </div>

    {{-- Tabla de resultados --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        @php
            $hasFilters = request()->hasAny(['busqueda', 'anio', 'mes', 'estado']);
        @endphp

        @if(!$hasFilters)
            <div class="text-center py-16">
                <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-br from-blue-100 to-blue-50 rounded-2xl mb-4">
                    <i class="fas fa-filter text-blue-600 text-3xl"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-800 mb-2">Sin filtros aplicados</h3>
                <p class="text-gray-500">Utilice los filtros superiores para buscar servicios específicos</p>
            </div>
        @elseif($servicios->isEmpty())
            <div class="text-center py-16">
                <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-br from-yellow-100 to-yellow-50 rounded-2xl mb-4">
                    <i class="fas fa-search text-yellow-600 text-3xl"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-800 mb-2">No se encontraron resultados</h3>
                <p class="text-gray-500">Intente ajustar los filtros de búsqueda</p>
            </div>
        @else
            {{-- Tabla Desktop --}}
            <div class="hidden lg:block overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gradient-to-r from-gray-50 to-gray-100 border-b border-gray-200">
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">ID</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Folio</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Fecha</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Cliente</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Sucursal</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Equipo</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Serie</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Estado</th>
                            <th class="px-6 py-4 text-center text-xs font-bold text-gray-600 uppercase tracking-wider">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($servicios as $index => $servicio)
                            <tr class="hover:bg-blue-50/50 transition-all duration-200 group" x-data="{ menuOpen: false }">
                                <td class="px-6 py-4">
                                    <span class="text-sm font-bold text-gray-900">{{ $servicio->id_servicio }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-sm font-medium text-gray-700">{{ $servicio->folio }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-sm text-gray-600">{{ \Carbon\Carbon::parse($servicio->fecha_servicio)->format('d/m/Y') }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-sm text-gray-700">{{ $servicio->cliente->nombre ?? 'N/A' }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-sm text-gray-700">{{ $servicio->sucursal->nombre ?? 'N/A' }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-sm text-gray-700">{{ $servicio->equipo->nombre ?? 'N/A' }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-sm font-mono text-gray-600">{{ $servicio->equipo->serie ?? 'N/A' }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    @php
                                        $estadoConfig = [
                                            'Completado' => ['bg' => 'bg-emerald-100', 'text' => 'text-emerald-700', 'icon' => 'fa-check-circle'],
                                            'En proceso' => ['bg' => 'bg-blue-100', 'text' => 'text-blue-700', 'icon' => 'fa-spinner'],
                                            'Pendiente' => ['bg' => 'bg-amber-100', 'text' => 'text-amber-700', 'icon' => 'fa-clock'],
                                            'Cancelado' => ['bg' => 'bg-red-100', 'text' => 'text-red-700', 'icon' => 'fa-times-circle']
                                        ];
                                        $config = $estadoConfig[$servicio->estado] ?? ['bg' => 'bg-gray-100', 'text' => 'text-gray-700', 'icon' => 'fa-circle'];
                                    @endphp
                                    <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-semibold {{ $config['bg'] }} {{ $config['text'] }}">
                                        <i class="fas {{ $config['icon'] }} mr-1.5"></i>
                                        {{ $servicio->estado }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-center">
                                        <div class="relative inline-block text-left">
                                            <button @click="menuOpen = !menuOpen"
                                                    @click.away="menuOpen = false"
                                                    class="inline-flex items-center justify-center w-8 h-8 text-gray-400 hover:text-gray-600 focus:outline-none focus:ring-0 border-0 bg-transparent rounded-lg hover:bg-gray-100 transition-colors">
                                                <i class="fas fa-ellipsis-v"></i>
                                            </button>

                                            <div x-show="menuOpen"
                                                 x-cloak
                                                 class="absolute right-0 mt-2 w-56 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 z-50">
                                                <div class="py-1">
                                                    <button @click="menuOpen = false; $dispatch('open-pdf-modal', { url: '{{ route('servicios.pdf', $servicio) }}' })"
                                                       class="w-full flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 text-left border-0 bg-transparent"
                                                       style="border: none; background: none;">
                                                        <i class="fas fa-eye w-5 text-blue-600"></i>
                                                        <span class="ml-3">Previsualizar PDF</span>
                                                    </button>
                                                    <a href="{{ route('servicios.edit', $servicio) }}"
                                                       class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                                        <i class="fas fa-edit w-5 text-yellow-600"></i>
                                                        <span class="ml-3">Editar</span>
                                                    </a>
                                                    <button @click="$dispatch('open-gallery', { servicioId: {{ $servicio->id_servicio }}, fotos: {{ Js::from($servicio->fotos->map(fn($f) => ['id' => $f->id, 'url' => asset('storage/'.$f->imagen)])) }} })"
                                                            class="flex items-center w-full px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                                        <i class="fas fa-camera w-5 text-indigo-600"></i>
                                                        <span class="ml-3">Fotos ({{ $servicio->fotos->count() }})</span>
                                                    </button>
                                                    @if($servicio->firma)
                                                        <a href="{{ asset('storage/firmas/' . $servicio->firma) }}"
                                                           target="_blank"
                                                           class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                                            <i class="fas fa-check w-5 text-green-600"></i>
                                                            <span class="ml-3">Ver Firma</span>
                                                        </a>
                                                    @else
                                                        <a href="{{ route('servicios.firma', $servicio) }}"
                                                           class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                                            <i class="fas fa-signature w-5 text-purple-600"></i>
                                                            <span class="ml-3">Capturar Firma</span>
                                                        </a>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Cards Mobile --}}
            <div class="lg:hidden divide-y divide-gray-100">
                @foreach($servicios as $servicio)
                    <div class="p-5 hover:bg-blue-50/50 transition-all duration-200">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <p class="text-xs text-gray-500 mb-1">Folio #{{ $servicio->id_servicio }}</p>
                                <p class="text-lg font-bold text-gray-900">{{ $servicio->folio }}</p>
                            </div>
                            @php
                                $estadoConfig = [
                                    'Completado' => ['bg' => 'bg-emerald-100', 'text' => 'text-emerald-700', 'icon' => 'fa-check-circle'],
                                    'En proceso' => ['bg' => 'bg-blue-100', 'text' => 'text-blue-700', 'icon' => 'fa-spinner'],
                                    'Pendiente' => ['bg' => 'bg-amber-100', 'text' => 'text-amber-700', 'icon' => 'fa-clock'],
                                    'Cancelado' => ['bg' => 'bg-red-100', 'text' => 'text-red-700', 'icon' => 'fa-times-circle']
                                ];
                                $config = $estadoConfig[$servicio->estado] ?? ['bg' => 'bg-gray-100', 'text' => 'text-gray-700', 'icon' => 'fa-circle'];
                            @endphp
                            <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-semibold {{ $config['bg'] }} {{ $config['text'] }}">
                                <i class="fas {{ $config['icon'] }} mr-1.5"></i>
                                {{ $servicio->estado }}
                            </span>
                        </div>

                        <div class="space-y-2 text-sm mb-4">
                            <div class="flex items-center text-gray-600">
                                <i class="fas fa-calendar w-5 text-gray-400"></i>
                                {{ \Carbon\Carbon::parse($servicio->fecha_servicio)->format('d/m/Y') }}
                            </div>
                            <div class="flex items-center text-gray-600">
                                <i class="fas fa-user w-5 text-gray-400"></i>
                                {{ $servicio->cliente->nombre ?? 'N/A' }}
                            </div>
                            <div class="flex items-center text-gray-600">
                                <i class="fas fa-laptop w-5 text-gray-400"></i>
                                {{ $servicio->equipo->nombre ?? 'N/A' }}
                            </div>
                            <div class="flex items-center text-gray-600 font-mono">
                                <i class="fas fa-barcode w-5 text-gray-400"></i>
                                {{ $servicio->equipo->serie ?? 'N/A' }}
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-2">
                            <a href="{{ route('servicios.show', $servicio) }}"
                               class="flex items-center justify-center px-3 py-2.5 bg-red-100 text-red-700 rounded-xl hover:bg-red-600 hover:text-white transition-all duration-200 text-sm font-medium">
                                <i class="fas fa-file-pdf mr-2"></i> PDF
                            </a>
                            <a href="{{ route('servicios.edit', $servicio) }}"
                               class="flex items-center justify-center px-3 py-2.5 bg-amber-100 text-amber-700 rounded-xl hover:bg-amber-600 hover:text-white transition-all duration-200 text-sm font-medium">
                                <i class="fas fa-edit mr-2"></i> Editar
                            </a>
                            <a href="{{ route('fotos_servicio.index', $servicio) }}"
                               class="flex items-center justify-center px-3 py-2.5 bg-blue-100 text-blue-700 rounded-xl hover:bg-blue-600 hover:text-white transition-all duration-200 text-sm font-medium">
                                <i class="fas fa-camera mr-2"></i> Fotos
                            </a>
                            @if($servicio->firma)
                                <a href="{{ asset('storage/firmas/' . $servicio->firma) }}"
                                   target="_blank"
                                   class="flex items-center justify-center px-3 py-2.5 bg-emerald-100 text-emerald-700 rounded-xl hover:bg-emerald-600 hover:text-white transition-all duration-200 text-sm font-medium">
                                    <i class="fas fa-check mr-2"></i> Firma
                                </a>
                            @else
                                <a href="{{ route('servicios.firma', $servicio) }}"
                                   class="flex items-center justify-center px-3 py-2.5 bg-purple-100 text-purple-700 rounded-xl hover:bg-purple-600 hover:text-white transition-all duration-200 text-sm font-medium">
                                    <i class="fas fa-signature mr-2"></i> Firmar
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Paginación elegante --}}
            @if($servicios->hasPages())
                <div class="px-6 py-5 border-t border-gray-100 bg-gradient-to-r from-gray-50 to-white">
                    <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                        <div class="text-sm text-gray-600">
                            Mostrando <span class="font-semibold text-gray-900">{{ $servicios->firstItem() }}</span>
                            a <span class="font-semibold text-gray-900">{{ $servicios->lastItem() }}</span>
                            de <span class="font-semibold text-gray-900">{{ $servicios->total() }}</span> registros
                        </div>

                        <div class="flex items-center space-x-2">
                            {{-- Botón Anterior --}}
                            @if ($servicios->onFirstPage())
                                <span class="px-4 py-2 text-sm font-medium text-gray-400 bg-gray-100 rounded-lg cursor-not-allowed">
                                    <i class="fas fa-chevron-left mr-1"></i> Anterior
                                </span>
                            @else
                                <a href="{{ $servicios->previousPageUrl() }}"
                                   class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-200 rounded-lg hover:bg-blue-600 hover:text-white hover:border-blue-600 transition-all duration-200">
                                    <i class="fas fa-chevron-left mr-1"></i> Anterior
                                </a>
                            @endif

                            {{-- Números de página --}}
                            <div class="hidden sm:flex items-center space-x-1">
                                @foreach ($servicios->getUrlRange(1, $servicios->lastPage()) as $page => $url)
                                    @if ($page == $servicios->currentPage())
                                        <span class="px-4 py-2 text-sm font-bold text-white bg-gradient-to-r from-blue-600 to-blue-700 rounded-lg shadow-md">
                                            {{ $page }}
                                        </span>
                                    @elseif ($page == 1 || $page == $servicios->lastPage() || abs($page - $servicios->currentPage()) < 3)
                                        <a href="{{ $url }}"
                                           class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-200 rounded-lg hover:bg-blue-600 hover:text-white hover:border-blue-600 transition-all duration-200">
                                            {{ $page }}
                                        </a>
                                    @elseif (abs($page - $servicios->currentPage()) == 3)
                                        <span class="px-2 text-gray-400">...</span>
                                    @endif
                                @endforeach
                            </div>

                            {{-- Botón Siguiente --}}
                            @if ($servicios->hasMorePages())
                                <a href="{{ $servicios->nextPageUrl() }}"
                                   class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-200 rounded-lg hover:bg-blue-600 hover:text-white hover:border-blue-600 transition-all duration-200">
                                    Siguiente <i class="fas fa-chevron-right ml-1"></i>
                                </a>
                            @else
                                <span class="px-4 py-2 text-sm font-medium text-gray-400 bg-gray-100 rounded-lg cursor-not-allowed">
                                    Siguiente <i class="fas fa-chevron-right ml-1"></i>
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            @endif
        @endif
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const busquedaInput = document.getElementById('busqueda');
    const anioSelect = document.getElementById('anio');
    const mesSelect = document.getElementById('mes');
    const estadoSelect = document.getElementById('estado');
    const form = document.getElementById('formFiltros');

    let timeout = null;

    // Función para enviar el formulario automáticamente
    function autoSubmit() {
        clearTimeout(timeout);
        timeout = setTimeout(function() {
            form.submit();
        }, 500); // Espera 500ms después de que el usuario deja de escribir
    }

    // Búsqueda automática al escribir
    busquedaInput.addEventListener('input', autoSubmit);

    // Envío inmediato al cambiar filtros
    anioSelect.addEventListener('change', function() {
        form.submit();
    });

    mesSelect.addEventListener('change', function() {
        form.submit();
    });

    estadoSelect.addEventListener('change', function() {
        form.submit();
    });
});
</script>
@endpush

{{-- Modal de previsualización PDF --}}
<div x-data="{
    open: false,
    pdfUrl: ''
}"
     @open-pdf-modal.window="open = true; pdfUrl = $event.detail.url"
     @keydown.escape.window="open = false"
     x-show="open"
     x-cloak
     class="fixed inset-0 z-50 overflow-y-auto"
     style="display: none;">

    {{-- Overlay --}}
    <div class="fixed inset-0 bg-black bg-opacity-75 transition-opacity"
         @click="open = false"></div>

    {{-- Modal Panel --}}
    <div class="fixed inset-0 flex items-center justify-center p-1">
        <div @click.away="open = false"
             class="relative bg-white rounded-lg shadow-2xl w-full h-full flex flex-col"
             style="width: 98vw; height: 98vh;"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95">

            {{-- Header --}}
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 rounded-t-2xl bg-gradient-to-r from-blue-50 to-white">
                <div class="flex items-center space-x-3">
                    <div class="flex items-center justify-center w-10 h-10 bg-blue-100 rounded-lg">
                        <i class="fas fa-file-pdf text-blue-600 text-lg"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Previsualización PDF</h3>
                        <p class="text-sm text-gray-500">Orden de Servicio</p>
                    </div>
                </div>
                <div class="flex items-center space-x-2">
                    <a :href="pdfUrl + '?download=1'"
                       class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                        <i class="fas fa-download mr-2"></i>
                        Descargar
                    </a>
                    <button @click="open = false"
                            class="inline-flex items-center justify-center w-10 h-10 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-lg transition-colors">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
            </div>

            {{-- PDF Viewer --}}
            <div class="flex-1 overflow-hidden rounded-b-2xl">
                <iframe :src="pdfUrl"
                        class="w-full h-full border-0"
                        x-show="open"></iframe>
            </div>
        </div>
    </div>
</div>

{{-- Modal Galeria de Fotos - Mejorado --}}
<div x-data="{
        open: false,
        servicioId: null,
        fotos: [],
        currentIndex: 0,
        isLoading: true,
        isDeleting: false,
        deleteConfirm: false,
        get currentPhoto() {
            return this.fotos[this.currentIndex] || null;
        },
        openGallery(data) {
            this.servicioId = data.servicioId;
            this.fotos = data.fotos;
            this.currentIndex = 0;
            this.open = true;
            this.isLoading = true;
            this.deleteConfirm = false;
        },
        closeGallery() {
            this.open = false;
            this.servicioId = null;
            this.fotos = [];
            this.currentIndex = 0;
            this.isLoading = true;
            this.deleteConfirm = false;
        },
        nextPhoto() {
            if (this.currentIndex < this.fotos.length - 1) {
                this.isLoading = true;
                this.currentIndex++;
                this.deleteConfirm = false;
            }
        },
        prevPhoto() {
            if (this.currentIndex > 0) {
                this.isLoading = true;
                this.currentIndex--;
                this.deleteConfirm = false;
            }
        },
        selectPhoto(index) {
            if (index !== this.currentIndex) {
                this.isLoading = true;
                this.currentIndex = index;
                this.deleteConfirm = false;
            }
        },
        imageLoaded() {
            this.isLoading = false;
        },
        toggleDeleteConfirm() {
            this.deleteConfirm = !this.deleteConfirm;
        },
        async deletePhoto(fotoId) {
            this.isDeleting = true;

            try {
                const response = await fetch('{{ url('fotos_servicio') }}/' + fotoId, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    }
                });

                const data = await response.json();

                if (response.ok && data.success) {
                    // Eliminar foto del array
                    const deletedIndex = this.currentIndex;
                    this.fotos = this.fotos.filter((foto, index) => index !== deletedIndex);

                    // Ajustar índice actual
                    if (this.fotos.length === 0) {
                        this.closeGallery();
                    } else if (this.currentIndex >= this.fotos.length) {
                        this.currentIndex = this.fotos.length - 1;
                    }

                    // Mostrar mensaje de éxito
                    this.showToast('Foto eliminada exitosamente', 'success');
                } else {
                    throw new Error(data.message || 'Error al eliminar la foto');
                }
            } catch (error) {
                console.error('Error:', error);
                this.showToast(error.message || 'Error al eliminar la foto', 'error');
            } finally {
                this.isDeleting = false;
                this.deleteConfirm = false;
            }
        },
        showToast(message, type = 'success') {
            const toast = document.createElement('div');
            toast.className = 'fixed top-4 right-4 z-[9999] px-6 py-4 rounded-xl shadow-2xl flex items-center space-x-3 animate-slide-in ' + (type === 'success' ? 'bg-emerald-600' : 'bg-red-600');

            const icon = document.createElement('i');
            icon.className = 'fas text-white text-xl ' + (type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle');

            const text = document.createElement('span');
            text.className = 'text-white font-semibold';
            text.textContent = message;

            toast.appendChild(icon);
            toast.appendChild(text);
            document.body.appendChild(toast);

            setTimeout(() => {
                toast.style.animation = 'slide-out 0.3s ease-out';
                setTimeout(() => toast.remove(), 300);
            }, 3000);
        }
    }"
    @open-gallery.window="openGallery($event.detail)"
    @keydown.escape.window="if(open) closeGallery()"
    @keydown.arrow-right.window="if(open) nextPhoto()"
    @keydown.arrow-left.window="if(open) prevPhoto()"
    x-show="open"
    x-cloak
    class="fixed inset-0 z-50 flex items-center justify-center p-4"
    style="display: none; background-color: rgba(15, 23, 42, 0.95); backdrop-filter: blur(4px);"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0">

    {{-- Modal Container --}}
    <div @click.away="closeGallery()"
         class="relative bg-slate-800 rounded-2xl shadow-2xl w-full max-w-6xl max-h-[90vh] flex flex-col overflow-hidden border border-slate-700"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 scale-90 translate-y-4"
         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-90">

        {{-- Header con Gradiente --}}
        <div class="flex items-center justify-between px-6 py-4 bg-gradient-to-r from-blue-600 via-blue-700 to-indigo-700 rounded-t-2xl">
            <div class="flex items-center space-x-4">
                <div class="flex items-center justify-center w-12 h-12 bg-white/20 backdrop-blur-sm rounded-xl shadow-lg">
                    <i class="fas fa-camera-retro text-white text-xl"></i>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-white tracking-tight">Evidencia Fotográfica</h3>
                    <p class="text-sm text-blue-100 mt-0.5">
                        Foto <span x-text="currentIndex + 1" class="font-bold"></span> de <span x-text="fotos.length" class="font-bold"></span>
                    </p>
                </div>
            </div>
            <div class="flex items-center space-x-3">
                {{-- Boton Subir Foto --}}
                <a :href="`{{ route('fotos_servicio.create', '') }}/${servicioId}`"
                   class="inline-flex items-center px-5 py-2.5 bg-white text-blue-700 rounded-xl hover:bg-blue-50 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 font-semibold text-sm">
                    <i class="fas fa-cloud-upload-alt mr-2"></i>
                    Agregar Foto
                </a>
                {{-- Boton Eliminar Foto --}}
                <button x-show="currentPhoto"
                        @click="toggleDeleteConfirm()"
                        class="inline-flex items-center px-4 py-2.5 bg-red-500 text-white rounded-xl hover:bg-red-600 transition-all duration-200 shadow-lg font-semibold text-sm">
                    <i class="fas fa-trash-alt mr-2"></i>
                    Eliminar
                </button>
                {{-- Boton Cerrar --}}
                <button @click="closeGallery()"
                        class="inline-flex items-center justify-center w-10 h-10 text-white/80 hover:text-white hover:bg-white/20 rounded-xl transition-all duration-200">
                    <i class="fas fa-times text-lg"></i>
                </button>
            </div>
        </div>

        {{-- Content --}}
        <div class="flex-1 overflow-hidden flex flex-col" style="min-height: 500px;">
            {{-- Area de Imagen Principal --}}
            <div class="flex-1 flex items-center justify-center p-8 bg-gradient-to-b from-slate-900 to-slate-800 relative" style="min-height: 380px;">

                {{-- Indicador de carga --}}
                <div x-show="isLoading && currentPhoto"
                     class="absolute inset-0 flex items-center justify-center bg-slate-900/50 z-10">
                    <div class="flex flex-col items-center">
                        <div class="w-12 h-12 border-4 border-blue-500 border-t-transparent rounded-full animate-spin"></div>
                        <p class="text-slate-400 text-sm mt-3">Cargando imagen...</p>
                    </div>
                </div>

                {{-- Imagen Principal con transicion --}}
                <template x-if="currentPhoto">
                    <div class="relative max-w-full max-h-full">
                        <img :src="currentPhoto.url"
                             :alt="'Foto ' + (currentIndex + 1)"
                             class="max-w-full max-h-full object-contain rounded-xl shadow-2xl ring-1 ring-white/10 transition-all duration-300"
                             style="max-height: 350px;"
                             @load="imageLoaded()"
                             x-on:error="$el.src='https://via.placeholder.com/600x400/1e293b/64748b?text=Imagen+No+Disponible'; imageLoaded()">
                    </div>
                </template>

                {{-- Placeholder si no hay foto --}}
                <template x-if="!currentPhoto && fotos.length === 0">
                    <div class="flex flex-col items-center justify-center text-slate-500">
                        <div class="w-24 h-24 bg-slate-700/50 rounded-2xl flex items-center justify-center mb-6">
                            <i class="fas fa-images text-5xl text-slate-600"></i>
                        </div>
                        <p class="text-xl font-semibold text-slate-400 mb-2">Sin evidencia fotografica</p>
                        <p class="text-sm text-slate-500 mb-6">Capture imagenes para documentar el servicio</p>
                        <a :href="`{{ route('fotos_servicio.create', '') }}/${servicioId}`"
                           class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-xl hover:from-blue-700 hover:to-indigo-700 transition-all duration-200 shadow-lg font-semibold">
                            <i class="fas fa-camera mr-2"></i>
                            Capturar Primera Foto
                        </a>
                    </div>
                </template>

                {{-- Flechas de Navegacion --}}
                <template x-if="fotos.length > 1">
                    <div>
                        {{-- Flecha Izquierda --}}
                        <button @click="prevPhoto()"
                                x-show="currentIndex > 0"
                                class="absolute left-6 top-1/2 -translate-y-1/2 w-12 h-12 bg-white hover:bg-blue-50 text-slate-700 hover:text-blue-600 rounded-full flex items-center justify-center transition-all duration-200 shadow-lg hover:scale-110">
                            <i class="fas fa-chevron-left text-lg"></i>
                        </button>

                        {{-- Flecha Derecha --}}
                        <button @click="nextPhoto()"
                                x-show="currentIndex < fotos.length - 1"
                                class="absolute right-6 top-1/2 -translate-y-1/2 w-12 h-12 bg-white hover:bg-blue-50 text-slate-700 hover:text-blue-600 rounded-full flex items-center justify-center transition-all duration-200 shadow-lg hover:scale-110">
                            <i class="fas fa-chevron-right text-lg"></i>
                        </button>
                    </div>
                </template>


                {{-- Confirmacion de Eliminar (aparece sobre la imagen) --}}
                <div x-show="deleteConfirm"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 scale-95"
                     x-transition:enter-end="opacity-100 scale-100"
                     class="absolute bottom-4 right-4 flex items-center space-x-2 bg-red-600 backdrop-blur-sm px-4 py-3 rounded-xl shadow-lg">
                    <span class="text-white text-sm font-medium">¿Eliminar esta foto?</span>
                    <button @click="deletePhoto(currentPhoto.id)"
                            :disabled="isDeleting"
                            class="px-3 py-1.5 bg-white text-red-600 rounded-lg text-sm font-bold hover:bg-red-50 transition-colors disabled:opacity-50">
                        <span x-show="!isDeleting">Sí</span>
                        <i x-show="isDeleting" class="fas fa-spinner fa-spin"></i>
                    </button>
                    <button @click="deleteConfirm = false"
                            class="px-3 py-1.5 bg-red-700 text-white rounded-lg text-sm font-medium hover:bg-red-800 transition-colors">
                        No
                    </button>
                </div>

            </div>

            {{-- Miniaturas Footer Mejorado --}}
            <div x-show="fotos.length > 0"
                 class="bg-slate-900 border-t border-slate-700 px-6 py-5">
                <div class="flex items-center justify-between mb-4">
                    <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider flex items-center">
                        <i class="fas fa-th mr-2 text-blue-500"></i>
                        Vista Rapida
                    </h4>
                    <span class="text-xs text-slate-500">
                        Click para seleccionar
                    </span>
                </div>
                <div class="flex gap-3 overflow-x-auto pb-2 scrollbar-thin scrollbar-thumb-slate-700 scrollbar-track-slate-800">
                    <template x-for="(foto, index) in fotos" :key="foto.id">
                        <button @click="selectPhoto(index)"
                                :class="index === currentIndex
                                    ? 'ring-2 ring-blue-500 ring-offset-2 ring-offset-slate-900 scale-105 shadow-lg shadow-blue-500/20'
                                    : 'opacity-60 hover:opacity-100 hover:scale-105'"
                                class="relative flex-shrink-0 w-20 h-20 rounded-xl overflow-hidden transition-all duration-200 bg-slate-800 group cursor-pointer">
                            <img :src="foto.url"
                                 :alt="'Miniatura ' + (index + 1)"
                                 class="w-full h-full object-cover"
                                 x-on:error="$el.src='https://via.placeholder.com/80x80/1e293b/64748b?text=' + (index + 1)">
                            {{-- Overlay con numero --}}
                            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-200"></div>
                            <div :class="index === currentIndex ? 'bg-blue-600' : 'bg-slate-900/80'"
                                 class="absolute bottom-1 left-1 text-white text-xs px-2 py-1 rounded-lg font-bold shadow-lg"
                                 x-text="index + 1"></div>
                            {{-- Indicador de seleccion --}}
                            <div x-show="index === currentIndex"
                                 class="absolute top-1 right-1 w-5 h-5 bg-blue-600 rounded-full flex items-center justify-center shadow-lg">
                                <i class="fas fa-check text-white text-xs"></i>
                            </div>
                        </button>
                    </template>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Estilos para Toast Notifications --}}
<style>
@keyframes slide-in {
    from {
        transform: translateX(100%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

@keyframes slide-out {
    from {
        transform: translateX(0);
        opacity: 1;
    }
    to {
        transform: translateX(100%);
        opacity: 0;
    }
}

.animate-slide-in {
    animation: slide-in 0.3s ease-out;
}
</style>

@endsection
