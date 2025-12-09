@extends('layouts.modern')

@section('page-title', 'Editar Equipo')
@section('page-subtitle', 'Modificar información del equipo')

@section('content')
<div class="max-w-5xl mx-auto">
    {{-- Información de última modificación --}}
    <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
        <div class="flex items-start space-x-3">
            <div class="bg-green-100 p-2 rounded-lg">
                <i class="fas fa-info-circle text-green-600"></i>
            </div>
            <div class="flex-1">
                <h4 class="text-sm font-semibold text-green-900 mb-1">Información de Modificación</h4>
                <div class="text-sm text-green-700 space-y-1">
                    <p><strong>Creado:</strong> {{ $equipo->created_at ? $equipo->created_at->format('d/m/Y H:i') : 'Sin Registro' }}</p>
                    <p><strong>Última edición:</strong> {{ $equipo->updated_at ? $equipo->updated_at->format('d/m/Y H:i') : 'Sin Registro' }}</p>
                </div>
            </div>
        </div>
    </div>

    <form action="{{ route('equipos.update', $equipo->id_equipo) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            {{-- Columna Izquierda - Información del Equipo --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-100">
                    <div class="flex items-center space-x-2">
                        <div class="bg-green-100 p-2 rounded-lg">
                            <i class="fas fa-laptop text-green-600"></i>
                        </div>
                        <h3 class="font-heading font-semibold text-gray-800">Información del Equipo</h3>
                    </div>
                </div>
                <div class="p-6 space-y-6">
                    {{-- Nombre --}}
                    <div>
                        <label for="nombre" class="block text-sm font-medium text-gray-700 mb-2">
                            Nombre <span class="text-red-500">*</span>
                        </label>
                        <input type="text"
                               name="nombre"
                               id="nombre"
                               value="{{ old('nombre', $equipo->nombre) }}"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 @error('nombre') border-red-300 @enderror"
                               required>
                        @error('nombre')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Marca --}}
                    <div>
                        <label for="id_marca" class="block text-sm font-medium text-gray-700 mb-2">
                            Marca <span class="text-red-500">*</span>
                        </label>
                        <select name="id_marca"
                                id="id_marca"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 @error('id_marca') border-red-300 @enderror"
                                required>
                            <option value="">Seleccione una marca</option>
                            @foreach($marcas as $marca)
                                <option value="{{ $marca->id_marca }}" {{ old('id_marca', $equipo->id_marca) == $marca->id_marca ? 'selected' : '' }}>
                                    {{ $marca->nombre }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_marca')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Tipo de Equipo --}}
                    <div>
                        <label for="id_tipo" class="block text-sm font-medium text-gray-700 mb-2">
                            Tipo de Equipo <span class="text-red-500">*</span>
                        </label>
                        <select name="id_tipo"
                                id="id_tipo"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 @error('id_tipo') border-red-300 @enderror"
                                required>
                            <option value="">Seleccione un tipo</option>
                            @foreach($tipos as $tipo)
                                <option value="{{ $tipo->id_tipo }}" {{ old('id_tipo', $equipo->id_tipo) == $tipo->id_tipo ? 'selected' : '' }}>
                                    {{ $tipo->nombre }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_tipo')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Descripción --}}
                    <div>
                        <label for="descripcion" class="block text-sm font-medium text-gray-700 mb-2">
                            Descripción
                        </label>
                        <textarea name="descripcion"
                                  id="descripcion"
                                  rows="3"
                                  class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 @error('descripcion') border-red-300 @enderror"
                                  placeholder="Descripción del equipo (opcional)">{{ old('descripcion', $equipo->descripcion) }}</textarea>
                        @error('descripcion')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Columna Derecha - Cliente y Detalles --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-100">
                    <div class="flex items-center space-x-2">
                        <div class="bg-blue-100 p-2 rounded-lg">
                            <i class="fas fa-building text-blue-600"></i>
                        </div>
                        <h3 class="font-heading font-semibold text-gray-800">Cliente y Detalles</h3>
                    </div>
                </div>
                <div class="p-6 space-y-6">
                    {{-- Modelo --}}
                    <div>
                        <label for="modelo" class="block text-sm font-medium text-gray-700 mb-2">
                            Modelo <span class="text-red-500">*</span>
                        </label>
                        <input type="text"
                               name="modelo"
                               id="modelo"
                               value="{{ old('modelo', $equipo->modelo) }}"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 @error('modelo') border-red-300 @enderror"
                               required>
                        @error('modelo')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Número de Serie --}}
                    <div>
                        <label for="serie" class="block text-sm font-medium text-gray-700 mb-2">
                            Número de Serie <span class="text-red-500">*</span>
                        </label>
                        <input type="text"
                               name="serie"
                               id="serie"
                               value="{{ old('serie', $equipo->serie) }}"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 @error('serie') border-red-300 @enderror"
                               required>
                        @error('serie')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Estado --}}
                    <div>
                        <label for="estado" class="block text-sm font-medium text-gray-700 mb-2">
                            Estado <span class="text-red-500">*</span>
                        </label>
                        <select name="estado"
                                id="estado"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 @error('estado') border-red-300 @enderror"
                                required>
                            <option value="1" {{ old('estado', $equipo->estado) == '1' ? 'selected' : '' }}>Activo</option>
                            <option value="0" {{ old('estado', $equipo->estado) == '0' ? 'selected' : '' }}>Inactivo</option>
                        </select>
                        @error('estado')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Cliente --}}
                    <div>
                        <label for="id_cliente" class="block text-sm font-medium text-gray-700 mb-2">
                            Cliente <span class="text-red-500">*</span>
                        </label>
                        <select name="id_cliente"
                                id="id_cliente"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 @error('id_cliente') border-red-300 @enderror"
                                required>
                            <option value="">Seleccione un cliente</option>
                            @foreach($clientes as $cliente)
                                <option value="{{ $cliente->id_cliente }}" {{ old('id_cliente', $equipo->id_cliente) == $cliente->id_cliente ? 'selected' : '' }}>
                                    {{ $cliente->nombre }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_cliente')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Sucursal --}}
                    <div>
                        <label for="id_sucursal" class="block text-sm font-medium text-gray-700 mb-2">
                            Sucursal <span class="text-red-500">*</span>
                        </label>
                        <select name="id_sucursal"
                                id="id_sucursal"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 @error('id_sucursal') border-red-300 @enderror"
                                required>
                            <option value="">Seleccione una sucursal</option>
                            @foreach($sucursales as $sucursal)
                                <option value="{{ $sucursal->id_sucursal }}" {{ old('id_sucursal', $equipo->id_sucursal) == $sucursal->id_sucursal ? 'selected' : '' }}>
                                    {{ $sucursal->nombre }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_sucursal')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        {{-- Botones de Acción --}}
        <div class="flex flex-col sm:flex-row gap-3 mt-6">
            <button type="submit"
                    class="flex-1 sm:flex-none px-6 py-2.5 bg-gradient-to-r from-green-600 to-green-700 text-white rounded-lg hover:from-green-700 hover:to-green-800 transition-all duration-200 shadow-md">
                <i class="fas fa-save mr-2"></i> Actualizar Equipo
            </button>
            <a href="{{ route('equipos.index') }}"
               class="flex-1 sm:flex-none text-center px-6 py-2.5 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors duration-200">
                <i class="fas fa-times mr-2"></i> Cancelar
            </a>
        </div>
    </form>
</div>
@endsection
