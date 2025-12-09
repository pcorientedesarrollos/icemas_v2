@extends('layouts.modern')

@section('page-title', 'Clientes')
@section('page-subtitle', 'Gestión de clientes y empresas')

@section('content')
<div class="space-y-6">
    {{-- Filtros --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100">
        <form action="{{ route('clientes.index') }}" method="GET" class="p-4">
            <div class="flex items-center gap-3">
                {{-- Búsqueda --}}
                <input type="text" name="search" id="search" value="{{ request('search') }}"
                       placeholder="Buscar por nombre, empresa o teléfono"
                       class="w-96 px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                       autocomplete="off">

                {{-- Botón Limpiar --}}
                <a href="{{ route('clientes.index') }}"
                   class="px-3 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200"
                   title="Limpiar filtros">
                    <i class="fas fa-sync-alt"></i>
                </a>
            </div>
        </form>
    </div>

    {{-- Resultados --}}
    <div class="bg-white rounded-lg shadow-sm">
        <div class="px-6 py-4 border-b border-gray-200 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h3 class="text-lg font-semibold text-gray-800">
                    Clientes
                    @if(isset($clientes) && $clientes->total() > 0)
                        <span class="text-sm font-normal text-gray-500">({{ $clientes->total() }} clientes)</span>
                    @endif
                </h3>
            </div>
            <a href="{{ route('clientes.create') }}"
               class="flex items-center px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors duration-200">
                <i class="fas fa-plus mr-2"></i> Agregar Cliente
            </a>
        </div>

        <div class="p-6">
            @php
                $hasSearch = request()->has('search') && !empty(request('search'));
            @endphp

            @if(!$hasSearch)
                <div class="text-center py-12">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-100 text-blue-600 rounded-full mb-4">
                        <i class="fas fa-info-circle text-2xl"></i>
                    </div>
                    <p class="text-gray-600">Utilice el buscador para encontrar clientes</p>
                </div>
            @elseif($clientes->isEmpty())
                <div class="text-center py-12">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-yellow-100 text-yellow-600 rounded-full mb-4">
                        <i class="fas fa-exclamation-triangle text-2xl"></i>
                    </div>
                    <p class="text-gray-600">No se encontraron resultados para: <strong>"{{ request('search') }}"</strong></p>
                </div>
            @else
                {{-- Tabla Desktop --}}
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-gray-200">
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nombre</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Empresa</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Sucursal</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Teléfono</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($clientes as $cliente)
                                <tr class="hover:bg-gray-50 transition-colors duration-150" x-data="{
                                    showModal: false,
                                    showForm: false,
                                    menuOpen: false,
                                    editingSucursal: null,
                                    editForm: {}
                                }">
                                    <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $cliente->id_cliente }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-900 font-medium">{{ $cliente->nombre }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-600">{{ $cliente->empresa }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-600">
                                        <button @click="showModal = true"
                                                class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700 hover:bg-blue-200 transition-colors cursor-pointer">
                                            <i class="fas fa-building mr-1.5"></i>
                                            {{ $cliente->sucursales->count() }} {{ $cliente->sucursales->count() == 1 ? 'sucursal' : 'sucursales' }}
                                        </button>

                                        {{-- Modal de Sucursales --}}
                                        <div x-show="showModal"
                                             x-cloak
                                             @click.away="showModal = false"
                                             class="fixed inset-0 z-50 overflow-y-auto"
                                             style="display: none;">
                                            <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
                                                <div class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75"></div>

                                                <div class="inline-block overflow-hidden text-left align-bottom transition-all transform bg-white rounded-lg shadow-xl sm:my-8 sm:align-middle sm:max-w-3xl sm:w-full">
                                                    <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4">
                                                        <div class="flex items-center justify-between">
                                                            <h3 class="text-lg font-semibold text-white">
                                                                <i class="fas fa-building mr-2"></i>
                                                                Sucursales de {{ $cliente->nombre }}
                                                            </h3>
                                                            <div class="flex items-center space-x-3">
                                                                <button @click="showForm = !showForm"
                                                                        class="px-4 py-2 bg-white text-blue-600 rounded-lg hover:bg-gray-100 transition-colors text-sm font-medium">
                                                                    <i class="fas fa-plus mr-2"></i> Nueva Sucursal
                                                                </button>
                                                                <button @click="showModal = false" class="text-white hover:text-gray-200">
                                                                    <i class="fas fa-times text-xl"></i>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="p-6">
                                                        {{-- Formulario Nueva Sucursal --}}
                                                        <div x-show="showForm" x-cloak class="mb-6 bg-white rounded-lg p-8 border border-gray-200 shadow-sm max-w-md mx-auto">
                                                            <form @submit.prevent="submitSucursal($event, {{ $cliente->id_cliente }})" class="space-y-5">
                                                                @csrf
                                                                <input type="hidden" name="id_cliente" value="{{ $cliente->id_cliente }}">

                                                                <div>
                                                                    <label class="block text-sm font-medium text-gray-900 mb-1.5">
                                                                        Nombre de la Sucursal <span class="text-red-500">*</span>
                                                                    </label>
                                                                    <input type="text" name="nombre" required
                                                                           class="w-full px-3 py-2.5 text-sm border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                                                                           placeholder="Ingrese el nombre">
                                                                </div>

                                                                <div>
                                                                    <label class="block text-sm font-medium text-gray-900 mb-1.5">Dirección</label>
                                                                    <input type="text" name="direccion"
                                                                           class="w-full px-3 py-2.5 text-sm border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                                                                           placeholder="Dirección completa">
                                                                </div>

                                                                <div>
                                                                    <label class="block text-sm font-medium text-gray-900 mb-1.5">Teléfono</label>
                                                                    <input type="text" name="telefono"
                                                                           class="w-full px-3 py-2.5 text-sm border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                                                                           placeholder="Ej: 951-123-4567">
                                                                </div>

                                                                <div>
                                                                    <label class="block text-sm font-medium text-gray-900 mb-1.5">Contacto</label>
                                                                    <input type="text" name="contacto"
                                                                           class="w-full px-3 py-2.5 text-sm border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                                                                           placeholder="Nombre del contacto">
                                                                </div>

                                                                <div class="pt-4">
                                                                    <button type="submit"
                                                                            class="w-full px-6 py-3 bg-green-600 text-white text-sm font-medium rounded-md hover:bg-green-700 transition-colors">
                                                                        Guardar
                                                                    </button>
                                                                </div>
                                                            </form>
                                                        </div>

                                                        @if($cliente->sucursales->count() > 0)
                                                            <div class="overflow-x-auto">
                                                                <table class="min-w-full divide-y divide-gray-200" id="table-sucursales-{{ $cliente->id_cliente }}">
                                                                    <thead class="bg-gray-50">
                                                                        <tr>
                                                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nombre</th>
                                                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Dirección</th>
                                                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Teléfono</th>
                                                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Contacto</th>
                                                                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Acciones</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody class="bg-white divide-y divide-gray-200" id="tbody-sucursales-{{ $cliente->id_cliente }}">
                                                                        @foreach($cliente->sucursales as $sucursal)
                                                                            <tr class="hover:bg-gray-50" x-data="{ menuOpen: false, isEditing: false, form: { nombre: '{{ $sucursal->nombre }}', direccion: '{{ $sucursal->direccion }}', telefono: '{{ $sucursal->telefono }}', contacto: '{{ $sucursal->contacto }}' } }">
                                                                                {{-- Vista Normal --}}
                                                                                <td class="px-6 py-4 text-sm font-medium text-gray-900" x-show="!isEditing">{{ $sucursal->nombre }}</td>
                                                                                <td class="px-6 py-4 text-sm text-gray-700" x-show="!isEditing">{{ $sucursal->direccion }}</td>
                                                                                <td class="px-6 py-4 text-sm text-gray-700" x-show="!isEditing">{{ $sucursal->telefono }}</td>
                                                                                <td class="px-6 py-4 text-sm text-gray-700" x-show="!isEditing">{{ $sucursal->contacto }}</td>
                                                                                <td class="px-6 py-4 text-center relative" x-show="!isEditing">
                                                                                    <div class="relative inline-block text-left">
                                                                                        <button @click="menuOpen = !menuOpen"
                                                                                                @click.away="menuOpen = false"
                                                                                                class="inline-flex items-center justify-center w-8 h-8 text-gray-400 hover:text-gray-600 focus:outline-none focus:ring-0 border-0 bg-transparent rounded-lg hover:bg-gray-100 transition-colors">
                                                                                            <i class="fas fa-ellipsis-v"></i>
                                                                                        </button>

                                                                                        <div x-show="menuOpen"
                                                                                             x-cloak
                                                                                             class="absolute right-0 mt-2 w-48 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 z-50">
                                                                                            <div class="py-1">
                                                                                                <button @click="isEditing = true; menuOpen = false"
                                                                                                        type="button"
                                                                                                        class="w-full flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 no-underline">
                                                                                                    <i class="fas fa-edit w-5 text-yellow-600"></i>
                                                                                                    <span class="ml-3">Editar</span>
                                                                                                </button>
                                                                                                <a href="{{ route('equipos.index') }}?sucursal={{ $sucursal->id_sucursal }}"
                                                                                                   class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 no-underline">
                                                                                                    <i class="fas fa-laptop w-5 text-purple-600"></i>
                                                                                                    <span class="ml-3">Equipos</span>
                                                                                                </a>
                                                                                                <a href="{{ route('sucursales.servicios', $sucursal->id_sucursal) }}"
                                                                                                   class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 no-underline">
                                                                                                    <i class="fas fa-tools w-5 text-green-600"></i>
                                                                                                    <span class="ml-3">Servicios</span>
                                                                                                </a>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </td>

                                                                                {{-- Modo Edición --}}
                                                                                <td colspan="5" class="px-6 py-4" x-show="isEditing" x-cloak>
                                                                                    <form @submit.prevent="updateSucursal($event, {{ $sucursal->id_sucursal }})" class="grid grid-cols-5 gap-3">
                                                                                        <input type="text" x-model="form.nombre" required class="px-3 py-2 text-sm border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500" placeholder="Nombre">
                                                                                        <input type="text" x-model="form.direccion" class="px-3 py-2 text-sm border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500" placeholder="Dirección">
                                                                                        <input type="text" x-model="form.telefono" class="px-3 py-2 text-sm border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500" placeholder="Teléfono">
                                                                                        <input type="text" x-model="form.contacto" class="px-3 py-2 text-sm border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500" placeholder="Contacto">
                                                                                        <div class="flex gap-2 justify-center">
                                                                                            <button type="submit" class="px-3 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition-colors" title="Guardar">
                                                                                                <i class="fas fa-check"></i>
                                                                                            </button>
                                                                                            <button type="button" @click="isEditing = false" class="px-3 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 transition-colors" title="Cancelar">
                                                                                                <i class="fas fa-times"></i>
                                                                                            </button>
                                                                                        </div>
                                                                                    </form>
                                                                                </td>
                                                                            </tr>
                                                                        @endforeach
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        @else
                                                            <div class="text-center py-12" id="empty-state-{{ $cliente->id_cliente }}">
                                                                <div class="inline-flex items-center justify-center w-16 h-16 bg-gray-100 rounded-full mb-4">
                                                                    <i class="fas fa-map-marker-alt text-gray-400 text-2xl"></i>
                                                                </div>
                                                                <p class="text-gray-500">Este cliente no tiene sucursales registradas.</p>
                                                            </div>
                                                            <div class="overflow-x-auto" id="table-container-{{ $cliente->id_cliente }}" style="display: none;">
                                                                <table class="min-w-full divide-y divide-gray-200" id="table-sucursales-{{ $cliente->id_cliente }}">
                                                                    <thead class="bg-gray-50">
                                                                        <tr>
                                                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nombre</th>
                                                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Dirección</th>
                                                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Teléfono</th>
                                                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Contacto</th>
                                                                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Acciones</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody class="bg-white divide-y divide-gray-200" id="tbody-sucursales-{{ $cliente->id_cliente }}">
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    <div class="px-6 py-4 bg-gray-50 flex justify-end">
                                                        <button @click="showModal = false"
                                                                class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors">
                                                            Cerrar
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-600">
                                        <i class="fas fa-phone text-gray-400 mr-1"></i>
                                        {{ $cliente->telefono }}
                                    </td>
                                    <td class="px-4 py-3 text-center relative">
                                        <div class="relative inline-block text-left">
                                            <button @click="menuOpen = !menuOpen"
                                                    @click.away="menuOpen = false"
                                                    class="inline-flex items-center justify-center w-8 h-8 text-gray-400 hover:text-gray-600 focus:outline-none focus:ring-0 border-0 bg-transparent rounded-lg hover:bg-gray-100 transition-colors">
                                                <i class="fas fa-ellipsis-v"></i>
                                            </button>

                                            <div x-show="menuOpen"
                                                 x-cloak
                                                 class="absolute right-0 mt-2 w-48 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 z-50">
                                                <div class="py-1">
                                                    <a href="{{ route('clientes.show', $cliente) }}"
                                                       class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 no-underline">
                                                        <i class="fas fa-eye w-5 text-blue-600"></i>
                                                        <span class="ml-3">Ver detalles</span>
                                                    </a>
                                                    <a href="{{ route('clientes.edit', $cliente) }}"
                                                       class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 no-underline">
                                                        <i class="fas fa-edit w-5 text-yellow-600"></i>
                                                        <span class="ml-3">Editar</span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Cards Mobile --}}
                <div class="md:hidden space-y-4">
                    @foreach($clientes as $cliente)
                        <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow duration-200">
                            <div class="flex justify-between items-start mb-3">
                                <div>
                                    <p class="text-sm text-gray-500">Cliente #{{ $cliente->id_cliente }}</p>
                                    <p class="font-semibold text-gray-900 text-lg">{{ $cliente->nombre }}</p>
                                </div>
                            </div>

                            <div class="space-y-2 text-sm mb-4">
                                <div class="flex items-center">
                                    <i class="fas fa-building text-gray-400 w-5"></i>
                                    <span class="text-gray-600">{{ $cliente->empresa }}</span>
                                </div>
                                <div class="flex items-center">
                                    <i class="fas fa-map-marker-alt text-gray-400 w-5"></i>
                                    <span class="text-gray-600">{{ $cliente->sucursal }}</span>
                                </div>
                                <div class="flex items-center">
                                    <i class="fas fa-phone text-gray-400 w-5"></i>
                                    <span class="text-gray-600">{{ $cliente->telefono }}</span>
                                </div>
                            </div>

                            <div class="flex gap-2 pt-3 border-t border-gray-200">
                                <a href="{{ route('clientes.show', $cliente) }}"
                                   class="flex-1 text-center px-3 py-2 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200 transition-colors text-sm">
                                    <i class="fas fa-eye"></i> Ver
                                </a>
                                <a href="{{ route('clientes.edit', $cliente) }}"
                                   class="flex-1 text-center px-3 py-2 bg-yellow-100 text-yellow-700 rounded-lg hover:bg-yellow-200 transition-colors text-sm">
                                    <i class="fas fa-edit"></i> Editar
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Paginación --}}
                @if($clientes->hasPages())
                    <div class="mt-6 flex justify-center">
                        {{ $clientes->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>
</div>

@push('styles')
<style>
    [x-cloak] { display: none !important; }
</style>
@endpush

@push('scripts')
<script>
function submitSucursal(event, clienteId) {
    const form = event.target;
    const formData = new FormData(form);

    fetch('{{ route('sucursales.store') }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const sucursal = data.sucursal;
            const tbody = document.getElementById('tbody-sucursales-' + clienteId);

            // Si no existe tbody (cliente sin sucursales), mostrar la tabla
            if (!tbody) {
                const emptyState = document.getElementById('empty-state-' + clienteId);
                const tableContainer = document.getElementById('table-container-' + clienteId);
                if (emptyState && tableContainer) {
                    emptyState.style.display = 'none';
                    tableContainer.style.display = 'block';
                }
            }

            // Obtener tbody nuevamente después de mostrar tabla
            const finalTbody = document.getElementById('tbody-sucursales-' + clienteId);

            if (finalTbody) {
                // Crear la nueva fila
                const newRow = document.createElement('tr');
                newRow.className = 'hover:bg-gray-50';
                newRow.innerHTML = `
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">${sucursal.nombre || ''}</td>
                    <td class="px-6 py-4 text-sm text-gray-700">${sucursal.direccion || ''}</td>
                    <td class="px-6 py-4 text-sm text-gray-700">${sucursal.telefono || ''}</td>
                    <td class="px-6 py-4 text-sm text-gray-700">${sucursal.contacto || ''}</td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex items-center justify-center space-x-2">
                            <a href="/sucursales/${sucursal.id_sucursal}"
                               class="inline-flex items-center px-3 py-1.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors"
                               title="Ver detalles">
                                <i class="fas fa-eye text-xs"></i>
                            </a>
                            <a href="/sucursales/${sucursal.id_sucursal}/edit"
                               class="inline-flex items-center px-3 py-1.5 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition-colors"
                               title="Editar">
                                <i class="fas fa-edit text-xs"></i>
                            </a>
                            <a href="/sucursales/${sucursal.id_sucursal}/servicios"
                               class="inline-flex items-center px-3 py-1.5 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors"
                               title="Servicios">
                                <i class="fas fa-tools text-xs"></i>
                            </a>
                        </div>
                    </td>
                `;

                // Agregar la fila al tbody
                finalTbody.appendChild(newRow);

                // Limpiar el formulario
                form.reset();
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
    });
}

function updateSucursal(event, sucursalId) {
    const form = event.target;
    const formData = new FormData(form);

    // Obtener los datos del formulario Alpine.js
    const data = {
        nombre: form.querySelector('[x-model="form.nombre"]').value,
        direccion: form.querySelector('[x-model="form.direccion"]').value,
        telefono: form.querySelector('[x-model="form.telefono"]').value,
        contacto: form.querySelector('[x-model="form.contacto"]').value,
        _method: 'PUT'
    };

    fetch(`/sucursales/${sucursalId}`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Recargar la página para actualizar la tabla
            location.reload();
        }
    })
    .catch(error => {
        console.error('Error:', error);
    });
}
</script>
@endpush
@endsection
