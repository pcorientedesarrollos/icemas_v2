@extends('layouts.modern')

@section('page-title', 'Detalles del Técnico')
@section('page-subtitle', $tecnico->nombre)

@section('content')
<div class="space-y-6">
    {{-- Header con acciones --}}
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center space-x-4">
            <a href="{{ route('tecnicos.index') }}"
               class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors duration-200">
                <i class="fas fa-arrow-left mr-2"></i> Volver
            </a>
        </div>
        <div class="flex items-center space-x-3">
            <a href="{{ route('tecnicos.edit', $tecnico->id_tecnico) }}"
               class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200">
                <i class="fas fa-edit mr-2"></i> Editar
            </a>
            @if($tecnico->firma)
                <a href="{{ route('tecnicos.firma', $tecnico) }}"
                   class="inline-flex items-center px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors duration-200">
                    <i class="fas fa-signature mr-2"></i> Ver Firma
                </a>
            @else
                <a href="{{ route('tecnicos.firma', $tecnico) }}"
                   class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors duration-200">
                    <i class="fas fa-signature mr-2"></i> Capturar Firma
                </a>
            @endif
        </div>
    </div>

    {{-- Estado Badge --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-semibold text-gray-800">Estado del Técnico</h3>
            @if($tecnico->activo)
                <x-tailwind.badge variant="success">
                    <i class="fas fa-check-circle mr-1"></i> Activo
                </x-tailwind.badge>
            @else
                <x-tailwind.badge variant="danger">
                    <i class="fas fa-times-circle mr-1"></i> Inactivo
                </x-tailwind.badge>
            @endif
        </div>
    </div>

    {{-- Información del Técnico --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Columna Izquierda - Información Personal --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="bg-gradient-to-r from-purple-600 to-purple-700 px-6 py-4 rounded-t-xl">
                <div class="flex items-center space-x-3">
                    <div class="bg-white/20 p-2 rounded-lg">
                        <i class="fas fa-user-cog text-white text-xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-white">Información Personal</h3>
                </div>
            </div>
            <div class="p-6 space-y-4">
                <div class="border-b border-gray-100 pb-4">
                    <label class="block text-sm font-medium text-gray-500 mb-1">
                        <i class="fas fa-hashtag text-gray-400 mr-1"></i> ID
                    </label>
                    <p class="text-base font-semibold text-gray-900">#{{ $tecnico->id_tecnico }}</p>
                </div>

                <div class="border-b border-gray-100 pb-4">
                    <label class="block text-sm font-medium text-gray-500 mb-1">
                        <i class="fas fa-user text-gray-400 mr-1"></i> Nombre Completo
                    </label>
                    <p class="text-base text-gray-900">{{ $tecnico->nombre }}</p>
                </div>

                <div class="border-b border-gray-100 pb-4">
                    <label class="block text-sm font-medium text-gray-500 mb-1">
                        <i class="fas fa-phone text-gray-400 mr-1"></i> Teléfono
                    </label>
                    <p class="text-base text-gray-900">{{ $tecnico->telefono }}</p>
                </div>

                <div class="border-b border-gray-100 pb-4">
                    <label class="block text-sm font-medium text-gray-500 mb-1">
                        <i class="fas fa-envelope text-gray-400 mr-1"></i> Correo Electrónico
                    </label>
                    <p class="text-base text-gray-900">{{ $tecnico->email }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-1">
                        <i class="fas fa-tools text-gray-400 mr-1"></i> Especialidad
                    </label>
                    <p class="text-base text-gray-900">{{ $tecnico->especialidad }}</p>
                </div>
            </div>
        </div>

        {{-- Columna Derecha - Estadísticas --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4 rounded-t-xl">
                <div class="flex items-center space-x-3">
                    <div class="bg-white/20 p-2 rounded-lg">
                        <i class="fas fa-chart-line text-white text-xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-white">Estadísticas</h3>
                </div>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-blue-50 rounded-lg p-4 border border-blue-100">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-blue-600 font-medium mb-1">Total Servicios</p>
                                <p class="text-2xl font-bold text-blue-900">{{ $tecnico->servicios->count() }}</p>
                            </div>
                            <div class="bg-blue-100 p-3 rounded-lg">
                                <i class="fas fa-clipboard-list text-blue-600 text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-green-50 rounded-lg p-4 border border-green-100">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-green-600 font-medium mb-1">Completados</p>
                                <p class="text-2xl font-bold text-green-900">
                                    {{ $tecnico->servicios->where('estado', 'Completado')->count() }}
                                </p>
                            </div>
                            <div class="bg-green-100 p-3 rounded-lg">
                                <i class="fas fa-check-circle text-green-600 text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-yellow-50 rounded-lg p-4 border border-yellow-100">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-yellow-600 font-medium mb-1">En Proceso</p>
                                <p class="text-2xl font-bold text-yellow-900">
                                    {{ $tecnico->servicios->where('estado', 'En proceso')->count() }}
                                </p>
                            </div>
                            <div class="bg-yellow-100 p-3 rounded-lg">
                                <i class="fas fa-spinner text-yellow-600 text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-purple-50 rounded-lg p-4 border border-purple-100">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-purple-600 font-medium mb-1">Pendientes</p>
                                <p class="text-2xl font-bold text-purple-900">
                                    {{ $tecnico->servicios->where('estado', 'Pendiente')->count() }}
                                </p>
                            </div>
                            <div class="bg-purple-100 p-3 rounded-lg">
                                <i class="fas fa-clock text-purple-600 text-xl"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Servicios Realizados --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-100">
            <div class="flex items-center space-x-2">
                <div class="bg-green-100 p-2 rounded-lg">
                    <i class="fas fa-clipboard-check text-green-600"></i>
                </div>
                <h3 class="font-heading font-semibold text-gray-800">Servicios Realizados</h3>
            </div>
        </div>
        <div class="p-6">
            @if($tecnico->servicios->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Fecha
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Cliente
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Equipo
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Estado
                                </th>
                                <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Acciones
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($tecnico->servicios as $servicio)
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ \Carbon\Carbon::parse($servicio->fecha_servicio)->format('d/m/Y') }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-900">
                                        {{ $servicio->cliente->nombre }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-700">
                                        {{ $servicio->equipo->nombre ?? 'N/A' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @php
                                            $badgeColor = match($servicio->estado) {
                                                'Completado' => 'success',
                                                'En proceso' => 'warning',
                                                'Pendiente' => 'info',
                                                'Cancelado' => 'danger',
                                                default => 'secondary'
                                            };
                                        @endphp
                                        <x-tailwind.badge :variant="$badgeColor">
                                            {{ $servicio->estado }}
                                        </x-tailwind.badge>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <a href="{{ route('servicios.show', $servicio->id_servicio) }}"
                                           class="inline-flex items-center px-3 py-1.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors"
                                           title="Ver servicio">
                                            <i class="fas fa-eye text-xs"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-12">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-gray-100 rounded-full mb-4">
                        <i class="fas fa-clipboard text-gray-400 text-2xl"></i>
                    </div>
                    <p class="text-gray-500 text-base">No hay servicios registrados para este técnico.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection