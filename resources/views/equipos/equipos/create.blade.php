@extends('layouts.modern')

@section('page-title', 'Nuevo Equipo')
@section('page-subtitle', 'Registrar un nuevo equipo en el sistema')

@section('content')
<div class="max-w-5xl mx-auto">
    <form action="{{ route('equipos.store') }}" method="POST" id="equipoForm">
        @csrf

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
                               value="{{ old('nombre') }}"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 @error('nombre') border-red-300 @enderror"
                               required>
                        @error('nombre')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Marca con botón agregar --}}
                    <div>
                        <label for="id_marca" class="block text-sm font-medium text-gray-700 mb-2">
                            Marca <span class="text-red-500">*</span>
                        </label>
                        <div class="flex gap-2">
                            <select name="id_marca"
                                    id="id_marca"
                                    class="flex-1 px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 @error('id_marca') border-red-300 @enderror"
                                    required>
                                <option value="">Seleccione una marca</option>
                                @foreach($marcas as $marca)
                                    <option value="{{ $marca->id_marca }}" {{ old('id_marca') == $marca->id_marca ? 'selected' : '' }}>
                                        {{ $marca->nombre }}
                                    </option>
                                @endforeach
                            </select>
                            <button type="button"
                                    onclick="document.getElementById('nuevaMarcaModal').classList.remove('hidden')"
                                    class="px-4 py-2.5 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors"
                                    title="Nueva Marca">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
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
                                <option value="{{ $tipo->id_tipo }}" {{ old('id_tipo') == $tipo->id_tipo ? 'selected' : '' }}>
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
                                  placeholder="Descripción del equipo (opcional)">{{ old('descripcion') }}</textarea>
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
                               value="{{ old('modelo') }}"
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
                               value="{{ old('serie') }}"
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
                            <option value="1" {{ old('estado', '1') == '1' ? 'selected' : '' }}>Activo</option>
                            <option value="0" {{ old('estado') == '0' ? 'selected' : '' }}>Inactivo</option>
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
                                <option value="{{ $cliente->id_cliente }}" {{ old('id_cliente') == $cliente->id_cliente ? 'selected' : '' }}>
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
                                <option value="{{ $sucursal->id_sucursal }}" {{ old('id_sucursal') == $sucursal->id_sucursal ? 'selected' : '' }}>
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
                <i class="fas fa-save mr-2"></i> Guardar Equipo
            </button>
            <a href="{{ route('equipos.index') }}"
               class="flex-1 sm:flex-none text-center px-6 py-2.5 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors duration-200">
                <i class="fas fa-times mr-2"></i> Cancelar
            </a>
        </div>
    </form>
</div>

{{-- Modal Nueva Marca --}}
<div id="nuevaMarcaModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-lg bg-white">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900">
                <i class="fas fa-copyright text-green-600 mr-2"></i> Nueva Marca
            </h3>
            <button type="button"
                    onclick="document.getElementById('nuevaMarcaModal').classList.add('hidden')"
                    class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="mb-4">
            <label for="nombreMarca" class="block text-sm font-medium text-gray-700 mb-2">
                Nombre de la Marca <span class="text-red-500">*</span>
            </label>
            <input type="text"
                   id="nombreMarca"
                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                   placeholder="Ingrese el nombre de la marca">
        </div>
        <div class="flex gap-3">
            <button type="button"
                    onclick="document.getElementById('nuevaMarcaModal').classList.add('hidden')"
                    class="flex-1 px-4 py-2.5 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors">
                Cancelar
            </button>
            <button type="button"
                    id="guardarMarca"
                    class="flex-1 px-4 py-2.5 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                <i class="fas fa-save mr-2"></i> Guardar
            </button>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="{{ asset('js/sucursales.js') }}" defer></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const guardarMarcaBtn = document.getElementById('guardarMarca');
    const nombreMarcaInput = document.getElementById('nombreMarca');
    const marcaSelect = document.getElementById('id_marca');
    const modal = document.getElementById('nuevaMarcaModal');

    guardarMarcaBtn.addEventListener('click', async function(e) {
        e.preventDefault();

        const nombre = nombreMarcaInput.value.trim();
        if (!nombre) {
            alert('El nombre de la marca es requerido');
            return;
        }

        try {
            const response = await fetch("{{ route('marcas.store') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ nombre: nombre })
            });

            const data = await response.json();

            if (data.success) {
                // Agregar nueva opción al select
                const option = new Option(data.marca.nombre, data.marca.id_marca, true, true);
                marcaSelect.add(option);

                // Limpiar y cerrar modal
                nombreMarcaInput.value = '';
                modal.classList.add('hidden');

                alert(data.message || 'Marca creada exitosamente');
            } else {
                alert(data.message || 'Error al crear la marca');
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Error al crear la marca');
        }
    });
});
</script>
@endpush
