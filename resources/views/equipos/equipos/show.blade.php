@extends('layouts.modern')

@section('page-title', 'Detalles del Equipo')
@section('page-subtitle', $equipo->nombre)

@section('content')
<div class="space-y-6">
    {{-- Header con acciones --}}
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center space-x-4">
            <a href="{{ route('equipos.index') }}"
               class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors duration-200">
                <i class="fas fa-arrow-left mr-2"></i> Volver
            </a>
        </div>
        <div class="flex items-center space-x-3">
            <a href="{{ route('equipos.edit', $equipo->id_equipo) }}"
               class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200">
                <i class="fas fa-edit mr-2"></i> Editar
            </a>
            <form action="{{ route('equipos.destroy', $equipo->id_equipo) }}" method="POST" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit"
                        onclick="return confirm('¿Está seguro de eliminar este equipo?')"
                        class="inline-flex items-center px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors duration-200">
                    <i class="fas fa-trash mr-2"></i> Eliminar
                </button>
            </form>
        </div>
    </div>

    {{-- Estado Badge --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-semibold text-gray-800">Estado del Equipo</h3>
            @if($equipo->estado == 1)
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

    {{-- Información del Equipo --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Columna Izquierda - Información General --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="bg-gradient-to-r from-green-600 to-green-700 px-6 py-4 rounded-t-xl">
                <div class="flex items-center space-x-3">
                    <div class="bg-white/20 p-2 rounded-lg">
                        <i class="fas fa-laptop text-white text-xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-white">Información General</h3>
                </div>
            </div>
            <div class="p-6 space-y-4">
                <div class="border-b border-gray-100 pb-4">
                    <label class="block text-sm font-medium text-gray-500 mb-1">
                        <i class="fas fa-tag text-gray-400 mr-1"></i> Nombre
                    </label>
                    <p class="text-base font-semibold text-gray-900">{{ $equipo->nombre }}</p>
                </div>

                <div class="border-b border-gray-100 pb-4">
                    <label class="block text-sm font-medium text-gray-500 mb-1">
                        <i class="fas fa-hashtag text-gray-400 mr-1"></i> Modelo
                    </label>
                    <p class="text-base text-gray-900">{{ $equipo->modelo }}</p>
                </div>

                <div class="border-b border-gray-100 pb-4">
                    <label class="block text-sm font-medium text-gray-500 mb-1">
                        <i class="fas fa-barcode text-gray-400 mr-1"></i> Número de Serie
                    </label>
                    <p class="text-base text-gray-900">{{ $equipo->serie }}</p>
                </div>

                <div class="border-b border-gray-100 pb-4">
                    <label class="block text-sm font-medium text-gray-500 mb-1">
                        <i class="fas fa-copyright text-gray-400 mr-1"></i> Marca
                    </label>
                    <p class="text-base text-gray-900">{{ $equipo->marca->nombre }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-1">
                        <i class="fas fa-desktop text-gray-400 mr-1"></i> Tipo de Equipo
                    </label>
                    <p class="text-base text-gray-900">{{ $equipo->tipoEquipo->nombre }}</p>
                </div>
            </div>
        </div>

        {{-- Columna Derecha - Cliente y Ubicación --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4 rounded-t-xl">
                <div class="flex items-center space-x-3">
                    <div class="bg-white/20 p-2 rounded-lg">
                        <i class="fas fa-building text-white text-xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-white">Cliente y Ubicación</h3>
                </div>
            </div>
            <div class="p-6 space-y-4">
                <div class="border-b border-gray-100 pb-4">
                    <label class="block text-sm font-medium text-gray-500 mb-1">
                        <i class="fas fa-user text-gray-400 mr-1"></i> Cliente
                    </label>
                    <p class="text-base text-gray-900">{{ $equipo->cliente->nombre }}</p>
                </div>

                <div class="border-b border-gray-100 pb-4">
                    <label class="block text-sm font-medium text-gray-500 mb-1">
                        <i class="fas fa-map-marker-alt text-gray-400 mr-1"></i> Sucursal
                    </label>
                    <p class="text-base text-gray-900">{{ $equipo->sucursal->nombre }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-1">
                        <i class="fas fa-align-left text-gray-400 mr-1"></i> Descripción
                    </label>
                    <p class="text-base text-gray-700 bg-gray-50 p-3 rounded-lg">
                        {{ $equipo->descripcion ?: 'Sin descripción' }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
