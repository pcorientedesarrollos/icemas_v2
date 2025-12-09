@extends('layouts.modern')

@section('page-title', 'Nuevo Cliente')
@section('page-subtitle', 'Registrar un nuevo cliente en el sistema')

@section('content')
<div class="max-w-3xl mx-auto">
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
        <form action="{{ route('clientes.store') }}"
              method="POST"
              id="clienteForm"
              class="p-6"
              x-data="{
                  nombre: '',
                  nombreExists: false,
                  checking: false,
                  errorMessage: '',
                  async checkNombre() {
                      if (!this.nombre) return;

                      this.checking = true;
                      this.errorMessage = '';

                      try {
                          const response = await fetch(`/clientes/check-nombre?nombre=${this.nombre}`);

                          if (!response.ok) {
                              throw new Error('Error al verificar el nombre');
                          }

                          const data = await response.json();

                          if (data.exists) {
                              this.nombreExists = true;
                              this.errorMessage = 'El nombre del cliente ya existe.';
                          } else {
                              this.nombreExists = false;
                              this.errorMessage = '';
                          }
                      } catch (error) {
                          console.error('Error:', error);
                          this.errorMessage = 'Error al verificar el nombre';
                      } finally {
                          this.checking = false;
                      }
                  }
              }">
            @csrf

            <div class="space-y-6">
                {{-- Nombre --}}
                <div>
                    <label for="nombre" class="block text-sm font-medium text-gray-700 mb-1">
                        Nombre <span class="text-red-500">*</span>
                    </label>
                    <input type="text"
                           name="nombre"
                           id="nombre"
                           x-model="nombre"
                           @input="nombre = nombre.toUpperCase()"
                           @blur="checkNombre()"
                           :class="nombreExists ? 'border-red-300 focus:border-red-500 focus:ring-red-500' : 'border-gray-300 focus:border-blue-500 focus:ring-blue-500'"
                           class="w-full px-4 py-2.5 border rounded-lg focus:ring-2 transition-colors"
                           required>

                    {{-- Indicador de carga --}}
                    <div x-show="checking" class="mt-2 text-sm text-gray-500">
                        <i class="fas fa-spinner fa-spin mr-1"></i> Verificando...
                    </div>

                    {{-- Mensaje de error --}}
                    <div x-show="nombreExists && errorMessage"
                         x-text="errorMessage"
                         class="mt-2 text-sm text-red-600">
                    </div>

                    @error('nombre')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Empresa --}}
                <div>
                    <label for="empresa" class="block text-sm font-medium text-gray-700 mb-1">
                        Empresa <span class="text-red-500">*</span>
                    </label>
                    <input type="text"
                           name="empresa"
                           id="empresa"
                           value="{{ old('empresa') }}"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                           required>
                    @error('empresa')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Teléfono --}}
                <div>
                    <label for="telefono" class="block text-sm font-medium text-gray-700 mb-1">
                        Teléfono
                    </label>
                    <input type="text"
                           name="telefono"
                           id="telefono"
                           value="{{ old('telefono') }}"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                           placeholder="Opcional">
                    @error('telefono')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Sucursal --}}
                <div>
                    <label for="sucursal" class="block text-sm font-medium text-gray-700 mb-1">
                        Sucursal
                    </label>
                    <input type="text"
                           name="sucursal"
                           id="sucursal"
                           value="{{ old('sucursal') }}"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                           placeholder="Opcional">
                    @error('sucursal')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Botones --}}
            <div class="flex flex-col sm:flex-row gap-3 mt-8 pt-6 border-t border-gray-200">
                <button type="submit"
                        :disabled="nombreExists"
                        :class="nombreExists ? 'bg-gray-400 cursor-not-allowed' : 'bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800'"
                        class="flex-1 sm:flex-none px-6 py-2.5 text-white rounded-lg transition-all duration-200 shadow-md">
                    <i class="fas fa-save mr-2"></i> Guardar Cliente
                </button>
                <a href="{{ route('clientes.index') }}"
                   class="flex-1 sm:flex-none text-center px-6 py-2.5 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors duration-200">
                    <i class="fas fa-arrow-left mr-2"></i> Cancelar
                </a>
            </div>
        </form>
    </div>

    {{-- Información adicional --}}
    <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
        <div class="flex items-start space-x-3">
            <div class="bg-blue-500 text-white p-2 rounded-lg">
                <i class="fas fa-info-circle"></i>
            </div>
            <div class="flex-1">
                <h4 class="font-semibold text-blue-900 mb-1">Nota importante</h4>
                <p class="text-sm text-blue-800">
                    Los campos marcados con <span class="text-red-500">*</span> son obligatorios.
                    El nombre del cliente se convertirá automáticamente a mayúsculas y se verificará que no exista en el sistema.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
