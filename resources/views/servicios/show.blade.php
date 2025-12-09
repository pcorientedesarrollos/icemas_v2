@extends('layouts.modern')

@section('page-title', 'Detalle del Servicio')
@section('page-subtitle', 'Información completa del servicio técnico')

@section('content')
    <div class="max-w-6xl mx-auto space-y-6">
        {{-- Acciones Rápidas --}}
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <a href="{{ route('servicios.index') }}"
                class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors">
                <i class="fas fa-arrow-left mr-2"></i> Volver al listado
            </a>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('servicios.pdf', $servicio->id_servicio) }}" target="_blank"
                    class="inline-flex items-center px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors shadow-sm">
                    <i class="fas fa-file-pdf mr-2"></i> Generar PDF
                </a>
                <a href="{{ route('servicios.edit', $servicio) }}"
                    class="inline-flex items-center px-4 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition-colors shadow-sm">
                    <i class="fas fa-edit mr-2"></i> Editar
                </a>
            </div>
        </div>

        {{-- Información Principal --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Folio y Tipo --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="bg-orange-100 p-3 rounded-lg">
                        <i class="fas fa-id-card text-orange-600 text-xl"></i>
                    </div>
                    <h3 class="font-heading font-semibold text-gray-800">Identificación</h3>
                </div>
                <div class="space-y-3">
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wide">Folio</p>
                        <p class="text-lg font-bold text-gray-900">{{ $servicio->folio }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wide">Tipo de Servicio</p>
                        <p class="text-sm font-medium text-gray-700">
                            {{ $servicio->tipoServicio ? $servicio->tipoServicio->nombre : 'N/A' }}</p>
                    </div>
                </div>
            </div>

            {{-- Estado y Fechas --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="bg-blue-100 p-3 rounded-lg">
                        <i class="fas fa-calendar-check text-blue-600 text-xl"></i>
                    </div>
                    <h3 class="font-heading font-semibold text-gray-800">Estado y Fechas</h3>
                </div>
                <div class="space-y-3">
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wide">Estado</p>
                        @php
                            $estadoConfig = [
                                'Completado' => ['bg' => 'bg-emerald-100', 'text' => 'text-emerald-700', 'icon' => 'fa-check-circle'],
                                'En proceso' => ['bg' => 'bg-blue-100', 'text' => 'text-blue-700', 'icon' => 'fa-spinner'],
                                'Pendiente' => ['bg' => 'bg-amber-100', 'text' => 'text-amber-700', 'icon' => 'fa-clock'],
                                'Cancelado' => ['bg' => 'bg-red-100', 'text' => 'text-red-700', 'icon' => 'fa-times-circle']
                            ];
                            $config = $estadoConfig[$servicio->estado] ?? ['bg' => 'bg-gray-100', 'text' => 'text-gray-700', 'icon' => 'fa-circle'];
                        @endphp
                        <span
                            class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-semibold {{ $config['bg'] }} {{ $config['text'] }}">
                            <i class="fas {{ $config['icon'] }} mr-2"></i>
                            {{ $servicio->estado }}
                        </span>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wide">Fecha de Inicio</p>
                        <p class="text-sm font-medium text-gray-700">
                            {{ \Carbon\Carbon::parse($servicio->fecha_servicio)->format('d/m/Y') }}</p>
                    </div>
                    @if($servicio->fecha_finalizacion)
                        <div>
                            <p class="text-xs text-gray-500 uppercase tracking-wide">Fecha de Finalización</p>
                            <p class="text-sm font-medium text-gray-700">
                                {{ \Carbon\Carbon::parse($servicio->fecha_finalizacion)->format('d/m/Y') }}</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Técnico --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="bg-purple-100 p-3 rounded-lg">
                        <i class="fas fa-user-cog text-purple-600 text-xl"></i>
                    </div>
                    <h3 class="font-heading font-semibold text-gray-800">Técnico Responsable</h3>
                </div>
                <div class="flex items-center space-x-3">
                    <div
                        class="bg-gradient-to-br from-purple-400 to-purple-500 text-white rounded-full w-12 h-12 flex items-center justify-center font-bold text-lg">
                        {{ strtoupper(substr($servicio->tecnico->nombre ?? 'N', 0, 1)) }}
                    </div>
                    <div>
                        <p class="font-semibold text-gray-900">{{ $servicio->tecnico->nombre ?? 'No asignado' }}</p>
                        <p class="text-xs text-gray-500">Técnico asignado</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Cliente y Sucursal --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-100">
                <div class="flex items-center space-x-3">
                    <div class="bg-green-100 p-2 rounded-lg">
                        <i class="fas fa-building text-green-600"></i>
                    </div>
                    <h3 class="font-heading font-semibold text-gray-800">Información del Cliente</h3>
                </div>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-3">
                        <div>
                            <p class="text-xs text-gray-500 uppercase tracking-wide">Cliente</p>
                            <p class="text-base font-semibold text-gray-900">{{ $servicio->cliente->nombre }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase tracking-wide">Sucursal</p>
                            <p class="text-sm text-gray-700">{{ $servicio->sucursal->nombre }}</p>
                        </div>
                    </div>
                    <div class="space-y-3">
                        @if($servicio->cliente->domicilio)
                            <div>
                                <p class="text-xs text-gray-500 uppercase tracking-wide">Domicilio</p>
                                <p class="text-sm text-gray-700">{{ $servicio->cliente->domicilio }}</p>
                            </div>
                        @endif
                        @if($servicio->cliente->puesto)
                            <div>
                                <p class="text-xs text-gray-500 uppercase tracking-wide">Puesto</p>
                                <p class="text-sm text-gray-700">{{ $servicio->cliente->puesto }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Equipo --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-100">
                <div class="flex items-center space-x-3">
                    <div class="bg-indigo-100 p-2 rounded-lg">
                        <i class="fas fa-laptop text-indigo-600"></i>
                    </div>
                    <h3 class="font-heading font-semibold text-gray-800">Información del Equipo</h3>
                </div>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wide">Equipo</p>
                        <p class="text-sm font-medium text-gray-900">{{ $servicio->equipo->nombre }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wide">Marca</p>
                        <p class="text-sm text-gray-700">{{ $servicio->equipo->marca->nombre }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wide">Modelo</p>
                        <p class="text-sm text-gray-700">{{ $servicio->equipo->modelo }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wide">Serie</p>
                        <p class="text-sm font-mono text-gray-700">{{ $servicio->equipo->serie }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Descripción y Trabajo --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            {{-- Falla Reportada --}}
            @if($servicio->tipo)
                <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                    <div class="px-6 py-4 border-b border-gray-100">
                        <div class="flex items-center space-x-3">
                            <div class="bg-red-100 p-2 rounded-lg">
                                <i class="fas fa-exclamation-triangle text-red-600"></i>
                            </div>
                            <h3 class="font-heading font-semibold text-gray-800">Falla Reportada</h3>
                        </div>
                    </div>
                    <div class="p-6">
                        <p class="text-sm text-gray-700">{{ $servicio->tipo }}</p>
                    </div>
                </div>
            @endif

            {{-- Descripción --}}
            @if($servicio->descripcion)
                <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                    <div class="px-6 py-4 border-b border-gray-100">
                        <div class="flex items-center space-x-3">
                            <div class="bg-yellow-100 p-2 rounded-lg">
                                <i class="fas fa-file-alt text-yellow-600"></i>
                            </div>
                            <h3 class="font-heading font-semibold text-gray-800">Trabajo Realizado</h3>
                        </div>
                    </div>
                    <div class="p-6">
                        <p class="text-sm text-gray-700 whitespace-pre-line">{{ $servicio->descripcion }}</p>
                    </div>
                </div>
            @endif
        </div>

        {{-- Detalle del Trabajo --}}
        @if($servicio->detalle_trabajo)
            <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-100">
                    <div class="flex items-center space-x-3">
                        <div class="bg-teal-100 p-2 rounded-lg">
                            <i class="fas fa-clipboard-list text-teal-600"></i>
                        </div>
                        <h3 class="font-heading font-semibold text-gray-800">Observaciones</h3>
                    </div>
                </div>
                <div class="p-6">
                    <p class="text-sm text-gray-700 whitespace-pre-line">{{ $servicio->detalle_trabajo }}</p>
                </div>
            </div>
        @endif

        {{-- Evidencia Fotográfica --}}
        @if($servicio->fotos->count() > 0)
            <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-100">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="bg-pink-100 p-2 rounded-lg">
                                <i class="fas fa-camera text-pink-600"></i>
                            </div>
                            <h3 class="font-heading font-semibold text-gray-800">Evidencia Fotográfica</h3>
                        </div>
                        <span
                            class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-pink-100 text-pink-700">
                            <i class="fas fa-images mr-1.5"></i>
                            {{ $servicio->fotos->count() }} {{ $servicio->fotos->count() == 1 ? 'foto' : 'fotos' }}
                        </span>
                    </div>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($servicio->fotos as $foto)
                            <div
                                class="group relative aspect-square overflow-hidden rounded-lg border border-gray-200 hover:border-pink-300 transition-all duration-200">
                                <img src="{{ asset('storage/' . $foto->imagen) }}" alt="Foto del servicio {{ $loop->iteration }}"
                                    class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                                    <div class="absolute bottom-0 left-0 right-0 p-3">
                                        <p class="text-white text-xs font-medium">Foto {{ $loop->iteration }}</p>
                                    </div>
                                </div>
                                <a href="{{ asset('storage/' . $foto->imagen) }}" target="_blank"
                                    class="absolute top-2 right-2 bg-white/90 hover:bg-white text-gray-700 rounded-full w-8 h-8 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                                    <i class="fas fa-expand-alt text-xs"></i>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @else
            <div class="bg-gray-50 rounded-xl border border-gray-200 p-12">
                <div class="text-center">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-gray-200 rounded-full mb-4">
                        <i class="fas fa-camera text-gray-400 text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-700 mb-2">Sin evidencia fotográfica</h3>
                    <p class="text-sm text-gray-500">No se han capturado fotos para este servicio</p>
                </div>
            </div>
        @endif

        {{-- Firma --}}
        @if($servicio->firma)
            <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-100">
                    <div class="flex items-center space-x-3">
                        <div class="bg-green-100 p-2 rounded-lg">
                            <i class="fas fa-signature text-green-600"></i>
                        </div>
                        <h3 class="font-heading font-semibold text-gray-800">Firma del Cliente</h3>
                    </div>
                </div>
                <div class="p-6">
                    <div class="bg-gray-50 rounded-lg p-4 inline-block">
                        <img src="{{ asset('storage/firmas/' . $servicio->firma) }}" alt="Firma del cliente"
                            class="max-w-xs h-auto border border-gray-300 rounded">
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection