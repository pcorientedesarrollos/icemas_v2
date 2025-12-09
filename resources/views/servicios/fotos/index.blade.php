@extends('layouts.app')

@section('main-content')

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header Section -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Galería de Fotos</h1>
                <p class="mt-2 text-sm text-gray-600">
                    Servicio: <span class="font-semibold text-indigo-600">{{ $servicio->folio }}</span>
                </p>
                <p class="text-xs text-gray-500 mt-1">
                    <i class="fas fa-info-circle mr-1"></i>
                    Haz clic sobre cualquier imagen para ampliarla
                </p>
            </div>
            <div class="flex items-center space-x-3">
                <a href="{{ route('servicios.index') }}"
                   class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Volver a Servicios
                </a>
                <a href="{{ route('fotos_servicio.create', $servicio->id_servicio) }}"
                   class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-xl hover:from-blue-700 hover:to-blue-800 transition-all shadow-lg">
                    <i class="fas fa-camera mr-2"></i>
                    Subir Foto
                </a>
            </div>
        </div>
    </div>

    <!-- Stats Card -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="flex items-center space-x-4">
                <div class="p-3 bg-indigo-100 rounded-lg">
                    <i class="fas fa-images text-2xl text-indigo-600"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Total de Fotos</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $fotos->count() }}</p>
                </div>
            </div>
            <div class="flex items-center space-x-4">
                <div class="p-3 bg-emerald-100 rounded-lg">
                    <i class="fas fa-clipboard-check text-2xl text-emerald-600"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Estado del Servicio</p>
                    <p class="text-lg font-semibold text-gray-900">{{ $servicio->estado }}</p>
                </div>
            </div>
            <div class="flex items-center space-x-4">
                <div class="p-3 bg-orange-100 rounded-lg">
                    <i class="fas fa-calendar text-2xl text-orange-600"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Fecha de Servicio</p>
                    <p class="text-lg font-semibold text-gray-900">{{ \Carbon\Carbon::parse($servicio->fecha_servicio)->format('d/m/Y') }}</p>
                </div>
            </div>
        </div>
    </div>

    @if($fotos->count() > 0)
        <!-- Photo Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6" x-data="{ selectedPhoto: null }">
            @foreach($fotos as $foto)
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition-shadow group">
                    <!-- Image Container -->
                    <div class="relative aspect-square bg-gray-100 cursor-pointer"
                         @click="selectedPhoto = '{{ asset('storage/' . $foto->imagen) }}'">
                        <img src="{{ asset('storage/' . $foto->imagen) }}"
                             alt="Foto del servicio"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-30 transition-opacity flex items-center justify-center">
                            <i class="fas fa-search-plus text-white text-3xl opacity-0 group-hover:opacity-100 transition-opacity"></i>
                        </div>
                        <!-- Photo ID Badge -->
                        <div class="absolute top-2 left-2">
                            <span class="inline-flex items-center px-2 py-1 rounded-lg text-xs font-semibold bg-white bg-opacity-90 text-gray-700">
                                <i class="fas fa-hashtag mr-1"></i>{{ $foto->id }}
                            </span>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="p-4">
                        <form action="{{ route('fotos_servicio.destroy', $foto->id) }}"
                              method="POST"
                              onsubmit="return confirm('¿Estás seguro de eliminar esta foto?');"
                              class="w-full">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="w-full inline-flex items-center justify-center px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                                <i class="fas fa-trash-alt mr-2"></i>
                                Eliminar
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach

            <!-- Modal for Full Image -->
            <div x-show="selectedPhoto"
                 x-cloak
                 @click="selectedPhoto = null"
                 @keydown.escape.window="selectedPhoto = null"
                 class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-90 p-4"
                 style="display: none;">
                <div class="relative max-w-7xl max-h-screen">
                    <!-- Close Button -->
                    <button @click="selectedPhoto = null"
                            class="absolute -top-12 right-0 text-white hover:text-gray-300 transition-colors">
                        <i class="fas fa-times text-3xl"></i>
                    </button>

                    <!-- Full Size Image -->
                    <img :src="selectedPhoto"
                         alt="Foto ampliada"
                         class="max-w-full max-h-[90vh] object-contain rounded-lg shadow-2xl"
                         @click.stop>

                    <!-- Download Button -->
                    <div class="absolute bottom-4 right-4">
                        <a :href="selectedPhoto"
                           download
                           @click.stop
                           class="inline-flex items-center px-4 py-2 bg-white text-gray-700 rounded-lg hover:bg-gray-100 transition-colors shadow-lg">
                            <i class="fas fa-download mr-2"></i>
                            Descargar
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @else
        <!-- Empty State -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-12 text-center">
            <div class="max-w-md mx-auto">
                <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-camera text-4xl text-gray-400"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">No hay fotos</h3>
                <p class="text-gray-600 mb-6">
                    Este servicio aún no tiene fotos registradas. Comienza subiendo la primera foto.
                </p>
                <a href="{{ route('fotos_servicio.create', $servicio->id_servicio) }}"
                   class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-xl hover:from-blue-700 hover:to-blue-800 transition-all shadow-lg">
                    <i class="fas fa-camera mr-2"></i>
                    Subir Primera Foto
                </a>
            </div>
        </div>
    @endif
</div>

@endsection
