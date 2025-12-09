@extends('layouts.modern')

@section('content')
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        {{-- Header --}}
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-900">Crear Tipo de Equipo</h1>
            <p class="mt-1 text-sm text-gray-600">Completa el formulario para crear un nuevo tipo de equipo</p>
        </div>

        {{-- Form Card --}}
        <div class="bg-white rounded-lg shadow-sm overflow-hidden" x-data="{
                     nombreExists: false,
                     checking: false,
                     errorMessage: '',
                     async checkNombre() {
                         const nombre = $refs.nombreInput.value;
                         if (!nombre) return;

                         this.checking = true;
                         try {
                             const response = await fetch(`/tipos-equipo/check-nombre?nombre=${nombre}`);
                             if (response.ok) {
                                 const data = await response.json();
                                 this.nombreExists = data.exists;
                                 this.errorMessage = data.exists ? 'El nombre del tipo de equipo ya existe.' : '';
                             }
                         } catch (error) {
                             console.error('Error:', error);
                             this.errorMessage = 'Error al verificar el nombre';
                         } finally {
                             this.checking = false;
                         }
                     }
                 }">
            <form action="{{ route('tipos-equipo.store') }}" method="POST" class="p-6 space-y-6">
                @csrf

                {{-- Nombre --}}
                <div>
                    <label for="nombre" class="block text-sm font-medium text-gray-700 mb-2">
                        Nombre <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="nombre" id="nombre" x-ref="nombreInput"
                        @input="$el.value = $el.value.toUpperCase()" @blur="checkNombre()" value="{{ old('nombre') }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        :class="{ 'border-red-500': nombreExists || errorMessage }" required>
                    <p x-show="checking" class="mt-1 text-sm text-gray-500">
                        <i class="fas fa-spinner fa-spin mr-1"></i>Verificando...
                    </p>
                    <p x-show="errorMessage && !checking" x-text="errorMessage" class="mt-1 text-sm text-red-600"></p>
                    @error('nombre')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Descripción --}}
                <div>
                    <label for="descripcion" class="block text-sm font-medium text-gray-700 mb-2">
                        Descripción <span class="text-red-500">*</span>
                    </label>
                    <textarea name="descripcion" id="descripcion" rows="4"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('descripcion') border-red-500 @enderror"
                        required>{{ old('descripcion') }}</textarea>
                    @error('descripcion')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Buttons --}}
                <div class="flex items-center justify-end space-x-3 pt-4 border-t border-gray-200">
                    <a href="{{ route('tipos-equipo.index') }}"
                        class="px-4 py-2 text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors duration-150">
                        <i class="fas fa-times mr-2"></i>Cancelar
                    </a>
                    <button type="submit" :disabled="nombreExists || checking"
                        class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors duration-150 shadow-sm hover:shadow-md disabled:opacity-50 disabled:cursor-not-allowed">
                        <i class="fas fa-save mr-2"></i>Guardar
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection