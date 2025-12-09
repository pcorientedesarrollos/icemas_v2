@extends('layouts.modern')

@section('page-title', 'Editar Técnico')
@section('page-subtitle', 'Modificar información del técnico')

@section('content')
<div class="max-w-4xl mx-auto">
    {{-- Información de última modificación --}}
    <div class="bg-purple-50 border border-purple-200 rounded-lg p-4 mb-6">
        <div class="flex items-start space-x-3">
            <div class="bg-purple-100 p-2 rounded-lg">
                <i class="fas fa-info-circle text-purple-600"></i>
            </div>
            <div class="flex-1">
                <h4 class="text-sm font-semibold text-purple-900 mb-1">Información de Modificación</h4>
                <div class="text-sm text-purple-700 space-y-1">
                    <p><strong>Creado:</strong> {{ $tecnico->created_at ? $tecnico->created_at->format('d/m/Y H:i') : 'Sin Registro' }}</p>
                    <p><strong>Última edición:</strong> {{ $tecnico->updated_at ? $tecnico->updated_at->format('d/m/Y H:i') : 'Sin Registro' }}</p>
                </div>
            </div>
        </div>
    </div>

    <form action="{{ route('tecnicos.update', $tecnico->id_tecnico) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            {{-- Columna Izquierda - Información Personal --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-100">
                    <div class="flex items-center space-x-2">
                        <div class="bg-purple-100 p-2 rounded-lg">
                            <i class="fas fa-user text-purple-600"></i>
                        </div>
                        <h3 class="font-heading font-semibold text-gray-800">Información Personal</h3>
                    </div>
                </div>
                <div class="p-6 space-y-6">
                    {{-- Nombre --}}
                    <div>
                        <label for="nombre" class="block text-sm font-medium text-gray-700 mb-2">
                            Nombre Completo <span class="text-red-500">*</span>
                        </label>
                        <input type="text"
                               name="nombre"
                               id="nombre"
                               value="{{ old('nombre', $tecnico->nombre) }}"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 @error('nombre') border-red-300 @enderror"
                               required>
                        @error('nombre')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Teléfono --}}
                    <div>
                        <label for="telefono" class="block text-sm font-medium text-gray-700 mb-2">
                            Teléfono <span class="text-red-500">*</span>
                        </label>
                        <input type="text"
                               name="telefono"
                               id="telefono"
                               value="{{ old('telefono', $tecnico->telefono) }}"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 @error('telefono') border-red-300 @enderror"
                               required>
                        @error('telefono')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                            Correo Electrónico <span class="text-red-500">*</span>
                        </label>
                        <input type="email"
                               name="email"
                               id="email"
                               value="{{ old('email', $tecnico->email) }}"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 @error('email') border-red-300 @enderror"
                               required>
                        @error('email')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Columna Derecha - Detalles Profesionales --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-100">
                    <div class="flex items-center space-x-2">
                        <div class="bg-blue-100 p-2 rounded-lg">
                            <i class="fas fa-tools text-blue-600"></i>
                        </div>
                        <h3 class="font-heading font-semibold text-gray-800">Detalles Profesionales</h3>
                    </div>
                </div>
                <div class="p-6 space-y-6">
                    {{-- Especialidad --}}
                    <div>
                        <label for="especialidad" class="block text-sm font-medium text-gray-700 mb-2">
                            Especialidad <span class="text-red-500">*</span>
                        </label>
                        <input type="text"
                               name="especialidad"
                               id="especialidad"
                               value="{{ old('especialidad', $tecnico->especialidad) }}"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 @error('especialidad') border-red-300 @enderror"
                               required>
                        @error('especialidad')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Estado --}}
                    <div>
                        <label for="activo" class="block text-sm font-medium text-gray-700 mb-2">
                            Estado <span class="text-red-500">*</span>
                        </label>
                        <select name="activo"
                                id="activo"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 @error('activo') border-red-300 @enderror"
                                required>
                            <option value="1" {{ old('activo', $tecnico->activo) == 1 ? 'selected' : '' }}>Activo</option>
                            <option value="0" {{ old('activo', $tecnico->activo) == 0 ? 'selected' : '' }}>Inactivo</option>
                        </select>
                        @error('activo')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Firma --}}
                    @if($tecnico->firma)
                        <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                            <div class="flex items-center justify-between mb-2">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-signature text-green-600"></i>
                                    <span class="text-sm font-medium text-green-900">Firma Registrada</span>
                                </div>
                                <a href="{{ route('tecnicos.firma', $tecnico) }}"
                                   class="text-sm text-green-700 hover:text-green-800 underline">
                                    Ver/Actualizar
                                </a>
                            </div>
                            <img src="{{ asset('storage/firmas_tecnicos/' . $tecnico->firma) }}"
                                 alt="Firma"
                                 class="w-full h-auto border border-green-300 rounded-lg bg-white p-2">
                        </div>
                    @else
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                            <div class="flex items-start space-x-3">
                                <div class="bg-blue-100 p-2 rounded-lg">
                                    <i class="fas fa-signature text-blue-600"></i>
                                </div>
                                <div class="flex-1">
                                    <h4 class="text-sm font-semibold text-blue-900 mb-1">Firma Pendiente</h4>
                                    <p class="text-sm text-blue-700 mb-2">
                                        Este técnico aún no tiene firma registrada.
                                    </p>
                                    <a href="{{ route('tecnicos.firma', $tecnico) }}"
                                       class="inline-flex items-center px-3 py-1.5 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700 transition-colors">
                                        <i class="fas fa-signature mr-2"></i> Capturar Firma
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Botones de Acción --}}
        <div class="flex flex-col sm:flex-row gap-3 mt-6">
            <button type="submit"
                    class="flex-1 sm:flex-none px-6 py-2.5 bg-gradient-to-r from-purple-600 to-purple-700 text-white rounded-lg hover:from-purple-700 hover:to-purple-800 transition-all duration-200 shadow-md">
                <i class="fas fa-save mr-2"></i> Actualizar Técnico
            </button>
            <a href="{{ route('tecnicos.index') }}"
               class="flex-1 sm:flex-none text-center px-6 py-2.5 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors duration-200">
                <i class="fas fa-times mr-2"></i> Cancelar
            </a>
        </div>
    </form>
</div>
@endsection