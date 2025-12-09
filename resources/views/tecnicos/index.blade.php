@extends('layouts.modern')

@section('page-title', 'Técnicos')
@section('page-subtitle', 'Gestión de técnicos y especialistas')

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div class="bg-white rounded-lg shadow-sm p-6 flex justify-between items-center">
        <div>
            <h3 class="text-2xl font-bold text-gray-800">Técnicos</h3>
            <p class="text-gray-600 mt-1">{{ $tecnicos->count() }} técnicos registrados</p>
        </div>
        <a href="{{ route('tecnicos.create') }}"
           class="flex items-center px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors duration-200">
            <i class="fas fa-plus mr-2"></i> Agregar Técnico
        </a>
    </div>

    {{-- Lista de Técnicos --}}
    <div class="bg-white rounded-lg shadow-sm">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800">Lista de Técnicos</h3>
        </div>

        <div class="p-6">
            @if($tecnicos->isEmpty())
                <div class="text-center py-12">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-gray-100 text-gray-400 rounded-full mb-4">
                        <i class="fas fa-user-cog text-2xl"></i>
                    </div>
                    <p class="text-gray-600">No hay técnicos registrados</p>
                    <a href="{{ route('tecnicos.create') }}"
                       class="inline-flex items-center mt-4 px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors">
                        <i class="fas fa-plus mr-2"></i> Agregar Primer Técnico
                    </a>
                </div>
            @else
                {{-- Tabla Desktop --}}
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-gray-200">
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nombre</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Teléfono</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Especialidad</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($tecnicos as $tecnico)
                                <tr class="hover:bg-gray-50 transition-colors duration-150"
                                    x-data="{ showFirma: false }">
                                    <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $tecnico->id_tecnico }}</td>
                                    <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $tecnico->nombre }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-600">
                                        <i class="fas fa-phone text-gray-400 mr-1"></i>
                                        {{ $tecnico->telefono }}
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-600">
                                        <i class="fas fa-envelope text-gray-400 mr-1"></i>
                                        {{ $tecnico->email }}
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-600">{{ $tecnico->especialidad }}</td>
                                    <td class="px-4 py-3">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $tecnico->activo ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                            {{ $tecnico->activo ? 'Activo' : 'Inactivo' }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center space-x-2">
                                            <a href="{{ route('tecnicos.show', $tecnico) }}"
                                               class="text-blue-600 hover:text-blue-800 transition-colors"
                                               title="Ver detalles">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('tecnicos.edit', $tecnico) }}"
                                               class="text-yellow-600 hover:text-yellow-800 transition-colors"
                                               title="Editar">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            @if($tecnico->firma)
                                                <button @click="showFirma = true"
                                                        class="text-green-600 hover:text-green-800 transition-colors"
                                                        title="Ver firma">
                                                    <i class="fas fa-signature"></i>
                                                </button>
                                            @else
                                                <a href="{{ route('tecnicos.firma', $tecnico) }}"
                                                   class="text-primary-600 hover:text-primary-800 transition-colors"
                                                   title="Capturar firma">
                                                    <i class="fas fa-signature"></i>
                                                </a>
                                            @endif
                                            <form action="{{ route('tecnicos.destroy', $tecnico) }}"
                                                  method="POST"
                                                  class="inline"
                                                  onsubmit="return confirm('¿Está seguro de eliminar este técnico?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="text-red-600 hover:text-red-800 transition-colors"
                                                        title="Eliminar">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>

                                    {{-- Modal Firma (Alpine.js) --}}
                                    @if($tecnico->firma)
                                        <td>
                                            <div x-show="showFirma"
                                                 x-cloak
                                                 @click.away="showFirma = false"
                                                 class="fixed inset-0 z-50 overflow-y-auto"
                                                 style="display: none;">
                                                <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
                                                    <div class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75"
                                                         @click="showFirma = false"></div>

                                                    <div class="inline-block overflow-hidden text-left align-bottom transition-all transform bg-white rounded-lg shadow-xl sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                                                        <div class="px-6 py-4 bg-gradient-to-r from-primary-600 to-primary-700">
                                                            <h3 class="text-lg font-semibold text-white">
                                                                Firma de {{ $tecnico->nombre }}
                                                            </h3>
                                                        </div>
                                                        <div class="p-6">
                                                            <img src="{{ asset('storage/firmas_tecnicos/' . $tecnico->firma) }}"
                                                                 alt="Firma del técnico"
                                                                 class="w-full h-auto border border-gray-200 rounded-lg">
                                                        </div>
                                                        <div class="px-6 py-4 bg-gray-50 flex gap-3">
                                                            <button @click="showFirma = false"
                                                                    class="flex-1 px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors">
                                                                Cerrar
                                                            </button>
                                                            <a href="{{ route('tecnicos.firma', $tecnico) }}"
                                                               class="flex-1 text-center px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors">
                                                                Actualizar Firma
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    @endif
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Cards Mobile --}}
                <div class="md:hidden space-y-4" x-data="{ openModals: {} }">
                    @foreach($tecnicos as $tecnico)
                        <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow duration-200">
                            <div class="flex justify-between items-start mb-3">
                                <div>
                                    <p class="text-sm text-gray-500">Técnico #{{ $tecnico->id_tecnico }}</p>
                                    <p class="font-semibold text-gray-900 text-lg">{{ $tecnico->nombre }}</p>
                                </div>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $tecnico->activo ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $tecnico->activo ? 'Activo' : 'Inactivo' }}
                                </span>
                            </div>

                            <div class="space-y-2 text-sm mb-4">
                                <div class="flex items-center">
                                    <i class="fas fa-phone text-gray-400 w-5"></i>
                                    <span class="text-gray-600">{{ $tecnico->telefono }}</span>
                                </div>
                                <div class="flex items-center">
                                    <i class="fas fa-envelope text-gray-400 w-5"></i>
                                    <span class="text-gray-600">{{ $tecnico->email }}</span>
                                </div>
                                <div class="flex items-center">
                                    <i class="fas fa-tools text-gray-400 w-5"></i>
                                    <span class="text-gray-600">{{ $tecnico->especialidad }}</span>
                                </div>
                            </div>

                            <div class="flex flex-wrap gap-2 pt-3 border-t border-gray-200">
                                <a href="{{ route('tecnicos.show', $tecnico) }}"
                                   class="flex-1 text-center px-3 py-2 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200 transition-colors text-sm">
                                    <i class="fas fa-eye"></i> Ver
                                </a>
                                <a href="{{ route('tecnicos.edit', $tecnico) }}"
                                   class="flex-1 text-center px-3 py-2 bg-yellow-100 text-yellow-700 rounded-lg hover:bg-yellow-200 transition-colors text-sm">
                                    <i class="fas fa-edit"></i> Editar
                                </a>
                                @if($tecnico->firma)
                                    <button @click="openModals[{{ $tecnico->id_tecnico }}] = true"
                                            class="flex-1 px-3 py-2 bg-green-100 text-green-700 rounded-lg hover:bg-green-200 transition-colors text-sm">
                                        <i class="fas fa-signature"></i> Firma
                                    </button>
                                @else
                                    <a href="{{ route('tecnicos.firma', $tecnico) }}"
                                       class="flex-1 text-center px-3 py-2 bg-primary-100 text-primary-700 rounded-lg hover:bg-primary-200 transition-colors text-sm">
                                        <i class="fas fa-signature"></i> Firmar
                                    </a>
                                @endif
                            </div>
                        </div>

                        {{-- Modal Firma Mobile --}}
                        @if($tecnico->firma)
                            <div x-show="openModals[{{ $tecnico->id_tecnico }}]"
                                 x-cloak
                                 @click.away="openModals[{{ $tecnico->id_tecnico }}] = false"
                                 class="fixed inset-0 z-50 overflow-y-auto"
                                 style="display: none;">
                                <div class="flex items-center justify-center min-h-screen px-4">
                                    <div class="fixed inset-0 bg-gray-500 bg-opacity-75"
                                         @click="openModals[{{ $tecnico->id_tecnico }}] = false"></div>

                                    <div class="relative bg-white rounded-lg shadow-xl max-w-lg w-full">
                                        <div class="px-6 py-4 bg-gradient-to-r from-primary-600 to-primary-700">
                                            <h3 class="text-lg font-semibold text-white">Firma de {{ $tecnico->nombre }}</h3>
                                        </div>
                                        <div class="p-6">
                                            <img src="{{ asset('storage/firmas_tecnicos/' . $tecnico->firma) }}"
                                                 alt="Firma"
                                                 class="w-full h-auto border border-gray-200 rounded-lg">
                                        </div>
                                        <div class="px-6 py-4 bg-gray-50 flex gap-3">
                                            <button @click="openModals[{{ $tecnico->id_tecnico }}] = false"
                                                    class="flex-1 px-4 py-2 bg-gray-200 text-gray-700 rounded-lg">
                                                Cerrar
                                            </button>
                                            <a href="{{ route('tecnicos.firma', $tecnico) }}"
                                               class="flex-1 text-center px-4 py-2 bg-primary-600 text-white rounded-lg">
                                                Actualizar
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>

@push('styles')
<style>
    [x-cloak] { display: none !important; }
</style>
@endpush
@endsection
