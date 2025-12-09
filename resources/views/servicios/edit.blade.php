@extends('layouts.modern')

@section('page-title', 'Editar Servicio')
@section('page-subtitle', 'Modificar información del servicio técnico')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-6">
    {{-- Información de última modificación --}}
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
        <div class="flex items-start space-x-3">
            <div class="bg-blue-100 p-2 rounded-lg">
                <i class="fas fa-info-circle text-blue-600"></i>
            </div>
            <div class="flex-1">
                <h4 class="text-sm font-semibold text-blue-900 mb-1">Información de Modificación</h4>
                <div class="text-sm text-blue-700 space-y-1">
                    <p><strong>Modificó:</strong> {{ $servicio->lastModifiedBy->name ?? 'Sin Registro' }}</p>
                    <p><strong>Última edición:</strong> {{ $servicio->updated_at ? $servicio->updated_at->format('d/m/Y H:i') : 'Sin Registro' }}</p>
                    <p><strong>Creado:</strong> {{ $servicio->created_at ? $servicio->created_at->format('d/m/Y H:i') : 'Sin Registro' }}</p>
                </div>
            </div>
        </div>
    </div>

    <form action="{{ route('servicios.update', $servicio->id_servicio) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        {{-- Sección: Identificación --}}
        <div class="bg-white rounded-lg shadow border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200 bg-orange-50">
                <div class="flex items-center space-x-2">
                    <i class="fas fa-id-card text-orange-600"></i>
                    <h3 class="font-semibold text-gray-800">Identificación</h3>
                </div>
            </div>
            <div class="p-8">
                <div class="flex gap-6 items-start justify-between">
                    <div class="w-32">
                        <label for="folio" class="block text-sm font-medium text-gray-700 mb-2">
                            Folio
                        </label>
                        <input type="text"
                               name="folio"
                               id="folio"
                               value="{{ old('folio', $servicio->folio) }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-orange-500 focus:border-orange-500 @error('folio') border-red-300 @enderror"
                               placeholder="354">
                        @error('folio')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="w-64 mr-8">
                        <label for="fecha_servicio" class="block text-sm font-medium text-gray-700 mb-2">
                            Fecha de Servicio
                        </label>
                        <input type="date"
                               name="fecha_servicio"
                               id="fecha_servicio"
                               value="{{ old('fecha_servicio', $servicio->fecha_servicio) }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-orange-500 focus:border-orange-500 @error('fecha_servicio') border-red-300 @enderror">
                        @error('fecha_servicio')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        {{-- Sección: Cliente y Ubicación --}}
        <div class="bg-white rounded-lg shadow border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200 bg-blue-50">
                <div class="flex items-center space-x-2">
                    <i class="fas fa-user text-blue-600"></i>
                    <h3 class="font-semibold text-gray-800">Cliente y Ubicación</h3>
                </div>
            </div>
            <div class="p-8">
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label for="id_cliente" class="block text-sm font-medium text-gray-700 mb-2">
                            Cliente <span class="text-red-500">*</span>
                        </label>
                        <select name="id_cliente"
                                id="id_cliente"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-orange-500 focus:border-orange-500 @error('id_cliente') border-red-300 @enderror">
                            <option value="">Seleccione un cliente</option>
                            @foreach($clientes as $cliente)
                                <option value="{{ $cliente->id_cliente }}" {{ old('id_cliente', $servicio->id_cliente) == $cliente->id_cliente ? 'selected' : '' }}>
                                    {{ $cliente->nombre }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_cliente')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="id_sucursal" class="block text-sm font-medium text-gray-700 mb-2">
                            Sucursal
                        </label>
                        <select name="id_sucursal"
                                id="id_sucursal"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-orange-500 focus:border-orange-500 @error('id_sucursal') border-red-300 @enderror">
                            <option value="">Seleccione una sucursal</option>
                            @foreach($sucursales as $sucursal)
                                <option value="{{ $sucursal->id_sucursal }}" {{ old('id_sucursal', $servicio->id_sucursal) == $sucursal->id_sucursal ? 'selected' : '' }}>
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

        {{-- Sección: Equipo y Asignación --}}
        <div class="bg-white rounded-lg shadow border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200 bg-green-50">
                <div class="flex items-center space-x-2">
                    <i class="fas fa-laptop text-green-600"></i>
                    <h3 class="font-semibold text-gray-800">Equipo y Asignación</h3>
                </div>
            </div>
            <div class="p-8">
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label for="id_equipo" class="block text-sm font-medium text-gray-700 mb-2">
                            Equipo <span class="text-red-500">*</span>
                        </label>
                        <select name="id_equipo"
                                id="id_equipo"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-orange-500 focus:border-orange-500 @error('id_equipo') border-red-300 @enderror">
                            <option value="">Seleccione un equipo</option>
                            @foreach($equipos as $equipo)
                                <option value="{{ $equipo->id_equipo }}" {{ old('id_equipo', $servicio->id_equipo) == $equipo->id_equipo ? 'selected' : '' }}>
                                    {{ $equipo->nombre }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_equipo')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="id_tecnico" class="block text-sm font-medium text-gray-700 mb-2">
                            Técnico <span class="text-red-500">*</span>
                        </label>
                        <select name="id_tecnico"
                                id="id_tecnico"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-orange-500 focus:border-orange-500 @error('id_tecnico') border-red-300 @enderror">
                            <option value="">Seleccione un técnico</option>
                            @foreach($tecnicos as $tecnico)
                                <option value="{{ $tecnico->id_tecnico }}" {{ old('id_tecnico', $servicio->id_tecnico) == $tecnico->id_tecnico ? 'selected' : '' }}>
                                    {{ $tecnico->nombre }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_tecnico')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        {{-- Sección: Detalles del Servicio --}}
        <div class="bg-white rounded-lg shadow border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200 bg-purple-50">
                <div class="flex items-center space-x-2">
                    <i class="fas fa-clipboard-list text-purple-600"></i>
                    <h3 class="font-semibold text-gray-800">Detalles del Servicio</h3>
                </div>
            </div>
            <div class="p-8">
                <div class="grid grid-cols-2 gap-6 mb-6">
                    <div>
                        <label for="id_tipo_servicio" class="block text-sm font-medium text-gray-700 mb-2">
                            Tipo de Servicio <span class="text-red-500">*</span>
                        </label>
                        <select name="id_tipo_servicio"
                                id="id_tipo_servicio"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-orange-500 focus:border-orange-500 @error('id_tipo_servicio') border-red-300 @enderror">
                            <option value="">Seleccione tipo de servicio</option>
                            @foreach($tipos_servicio as $tipo)
                                <option value="{{ $tipo->id_tipo_servicio }}" {{ old('id_tipo_servicio', $servicio->id_tipo_servicio) == $tipo->id_tipo_servicio ? 'selected' : '' }}>
                                    {{ $tipo->nombre }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_tipo_servicio')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="estado" class="block text-sm font-medium text-gray-700 mb-2">
                            Estado
                        </label>
                        <select name="estado"
                                id="estado"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-orange-500 focus:border-orange-500 @error('estado') border-red-300 @enderror">
                            <option value="En Proceso" {{ old('estado', $servicio->estado) == 'En Proceso' ? 'selected' : '' }}>En Proceso</option>
                            <option value="Completado" {{ old('estado', $servicio->estado) == 'Completado' ? 'selected' : '' }}>Completado</option>
                            <option value="Cancelado" {{ old('estado', $servicio->estado) == 'Cancelado' ? 'selected' : '' }}>Cancelado</option>
                        </select>
                        @error('estado')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mb-6">
                    <label for="descripcion" class="block text-sm font-medium text-gray-700 mb-2">
                        Reporte de Usuario / Descripción
                    </label>
                    <textarea name="descripcion"
                              id="descripcion"
                              rows="3"
                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-orange-500 focus:border-orange-500 resize-none @error('descripcion') border-red-300 @enderror"
                              placeholder="Describa el problema o motivo del servicio">{{ old('descripcion', $servicio->descripcion) }}</textarea>
                    @error('descripcion')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="detalle_trabajo" class="block text-sm font-medium text-gray-700 mb-2">
                        Detalle del Trabajo
                    </label>
                    <textarea name="detalle_trabajo"
                              id="detalle_trabajo"
                              rows="3"
                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-orange-500 focus:border-orange-500 resize-none @error('detalle_trabajo') border-red-300 @enderror"
                              placeholder="Detalle de las actividades realizadas">{{ old('detalle_trabajo', $servicio->detalle_trabajo) }}</textarea>
                    @error('detalle_trabajo')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Botones de Acción --}}
        <div class="flex justify-end gap-3">
            <a href="{{ route('servicios.index') }}"
               class="inline-flex items-center px-5 py-2.5 bg-gray-100 border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-200 transition-colors">
                <i class="fas fa-times mr-2"></i>
                <span>Cancelar</span>
            </a>
            <button type="submit"
                    class="inline-flex items-center px-5 py-2.5 bg-orange-500 text-white text-sm font-medium rounded-lg hover:bg-orange-600 transition-colors shadow-sm">
                <i class="fas fa-save mr-2"></i>
                <span>Actualizar Servicio</span>
            </button>
        </div>
    </form>
</div>
@endsection