@extends('layouts.modern')

@section('page-title', 'Editar Cliente')
@section('page-subtitle', 'Modificar información del cliente')

@section('content')
<div class="max-w-3xl mx-auto">
    {{-- Información de última modificación --}}
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
        <div class="flex items-start space-x-3">
            <div class="bg-blue-100 p-2 rounded-lg">
                <i class="fas fa-info-circle text-blue-600"></i>
            </div>
            <div class="flex-1">
                <h4 class="text-sm font-semibold text-blue-900 mb-1">Información de Modificación</h4>
                <div class="text-sm text-blue-700 space-y-1">
                    <p><strong>Creado:</strong> {{ $cliente->created_at ? $cliente->created_at->format('d/m/Y H:i') : 'Sin Registro' }}</p>
                    <p><strong>Última edición:</strong> {{ $cliente->updated_at ? $cliente->updated_at->format('d/m/Y H:i') : 'Sin Registro' }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
        {{-- Header --}}
        <div class="px-6 py-4 border-b border-gray-100">
            <div class="flex items-center space-x-2">
                <div class="bg-blue-100 p-2 rounded-lg">
                    <i class="fas fa-building text-blue-600"></i>
                </div>
                <h3 class="font-heading font-semibold text-gray-800">Información del Cliente</h3>
            </div>
        </div>

        {{-- Formulario --}}
        <form action="{{ route('clientes.update', $cliente->id_cliente) }}" method="POST" class="p-6">
            @csrf
            @method('PUT')

            <div class="space-y-6">
                {{-- Nombre --}}
                <div>
                    <label for="nombre" class="block text-sm font-medium text-gray-700 mb-2">
                        Nombre <span class="text-red-500">*</span>
                    </label>
                    <input type="text"
                           name="nombre"
                           id="nombre"
                           value="{{ old('nombre', $cliente->nombre) }}"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('nombre') border-red-300 @enderror"
                           required>
                    @error('nombre')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Empresa --}}
                <div>
                    <label for="empresa" class="block text-sm font-medium text-gray-700 mb-2">
                        Empresa <span class="text-red-500">*</span>
                    </label>
                    <input type="text"
                           name="empresa"
                           id="empresa"
                           value="{{ old('empresa', $cliente->empresa) }}"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('empresa') border-red-300 @enderror"
                           required>
                    @error('empresa')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Teléfono --}}
                <div>
                    <label for="telefono" class="block text-sm font-medium text-gray-700 mb-2">
                        Teléfono
                    </label>
                    <input type="text"
                           name="telefono"
                           id="telefono"
                           value="{{ old('telefono', $cliente->telefono) }}"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('telefono') border-red-300 @enderror"
                           placeholder="Opcional">
                    @error('telefono')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Botones --}}
            <div class="flex flex-col sm:flex-row gap-3 mt-8 pt-6 border-t border-gray-200">
                <button type="submit"
                        class="flex-1 sm:flex-none px-6 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-lg hover:from-blue-700 hover:to-blue-800 transition-all duration-200 shadow-md">
                    <i class="fas fa-save mr-2"></i> Actualizar Cliente
                </button>
                <a href="{{ route('clientes.index') }}"
                   class="flex-1 sm:flex-none text-center px-6 py-2.5 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors duration-200">
                    <i class="fas fa-times mr-2"></i> Cancelar
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
