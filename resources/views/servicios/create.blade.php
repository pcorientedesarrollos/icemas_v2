@extends('layouts.modern')

@section('page-title', 'Nuevo Servicio')
@section('page-subtitle', 'Registrar un nuevo servicio técnico')

@section('content')
<div class="max-w-5xl mx-auto">
    <form action="{{ route('servicios.store') }}" method="POST" class="space-y-6">
        @csrf

        {{-- Sección: Identificación --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-100">
                <div class="flex items-center space-x-2">
                    <div class="bg-orange-100 p-2 rounded-lg">
                        <i class="fas fa-id-card text-orange-600"></i>
                    </div>
                    <h3 class="font-heading font-semibold text-gray-800">Identificación</h3>
                </div>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="folio" class="block text-sm font-medium text-gray-700 mb-2">
                            Folio
                        </label>
                        <input type="text"
                               name="folio"
                               id="folio"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 @error('folio') border-red-300 @enderror"
                               placeholder="Número de folio">
                        @error('folio')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="fecha_servicio" class="block text-sm font-medium text-gray-700 mb-2">
                            Fecha de Servicio
                        </label>
                        <input type="date"
                               name="fecha_servicio"
                               id="fecha_servicio"
                               value="{{ date('Y-m-d') }}"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 @error('fecha_servicio') border-red-300 @enderror">
                        @error('fecha_servicio')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        {{-- Sección: Cliente y Ubicación --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-100">
                <div class="flex items-center space-x-2">
                    <div class="bg-blue-100 p-2 rounded-lg">
                        <i class="fas fa-user text-blue-600"></i>
                    </div>
                    <h3 class="font-heading font-semibold text-gray-800">Cliente y Ubicación</h3>
                </div>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="id_cliente" class="block text-sm font-medium text-gray-700 mb-2">
                            Cliente <span class="text-red-500">*</span>
                        </label>
                        <select name="id_cliente"
                                id="id_cliente"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 @error('id_cliente') border-red-300 @enderror">
                            <option value="">Seleccione un cliente</option>
                            @foreach($clientes as $cliente)
                                <option value="{{ $cliente->id_cliente }}">{{ $cliente->nombre }}</option>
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
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                            <option value="">Seleccione primero un cliente</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        {{-- Sección: Equipo y Técnico --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-100">
                <div class="flex items-center space-x-2">
                    <div class="bg-green-100 p-2 rounded-lg">
                        <i class="fas fa-laptop text-green-600"></i>
                    </div>
                    <h3 class="font-heading font-semibold text-gray-800">Equipo y Asignación</h3>
                </div>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="id_equipo" class="block text-sm font-medium text-gray-700 mb-2">
                            Equipo <span class="text-red-500">*</span>
                        </label>
                        <div class="flex gap-2">
                            <select name="id_equipo"
                                    id="id_equipo"
                                    class="flex-1 px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 @error('id_equipo') border-red-300 @enderror">
                                <option value="">Seleccione un equipo</option>
                            </select>
                            <button type="button"
                                    onclick="openModal('modalEquipo')"
                                    class="px-4 py-2.5 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors shadow-sm">
                                <i class="fas fa-plus"></i> Nuevo
                            </button>
                        </div>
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
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 @error('id_tecnico') border-red-300 @enderror">
                            <option value="">Seleccione un técnico</option>
                            @foreach($tecnicos as $tecnico)
                                <option value="{{ $tecnico->id_tecnico }}">{{ $tecnico->nombre }}</option>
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
        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-100">
                <div class="flex items-center space-x-2">
                    <div class="bg-purple-100 p-2 rounded-lg">
                        <i class="fas fa-clipboard-list text-purple-600"></i>
                    </div>
                    <h3 class="font-heading font-semibold text-gray-800">Detalles del Servicio</h3>
                </div>
            </div>
            <div class="p-6 space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="id_tipo_servicio" class="block text-sm font-medium text-gray-700 mb-2">
                            Tipo de Servicio <span class="text-red-500">*</span>
                        </label>
                        <select name="id_tipo_servicio"
                                id="id_tipo_servicio"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 @error('id_tipo_servicio') border-red-300 @enderror">
                            <option value="">Seleccione tipo de servicio</option>
                            @foreach($tipos_servicio as $tipo)
                                <option value="{{ $tipo->id_tipo_servicio }}">{{ $tipo->nombre }}</option>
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
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 @error('estado') border-red-300 @enderror">
                            <option value="En Proceso">En Proceso</option>
                            <option value="Completado">Completado</option>
                            <option value="Cancelado">Cancelado</option>
                        </select>
                        @error('estado')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="descripcion" class="block text-sm font-medium text-gray-700 mb-2">
                        Descripción
                    </label>
                    <textarea name="descripcion"
                              id="descripcion"
                              rows="3"
                              class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 @error('descripcion') border-red-300 @enderror"
                              placeholder="Describa el problema o motivo del servicio"></textarea>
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
                              class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 @error('detalle_trabajo') border-red-300 @enderror"
                              placeholder="Detalle de las actividades realizadas"></textarea>
                    @error('detalle_trabajo')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <input type="hidden" name="tipo" value="null">
            </div>
        </div>

        {{-- Botones de Acción --}}
        <div class="flex flex-col sm:flex-row gap-3 justify-end">
            <a href="{{ route('servicios.index') }}"
               class="px-6 py-2.5 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors text-center">
                <i class="fas fa-arrow-left mr-2"></i> Cancelar
            </a>
            <button type="submit"
                    class="px-6 py-2.5 bg-gradient-to-r from-orange-500 to-orange-600 text-white rounded-lg hover:from-orange-600 hover:to-orange-700 transition-colors shadow-md">
                <i class="fas fa-save mr-2"></i> Guardar Servicio
            </button>
        </div>
    </form>
</div>

{{-- Modal para crear equipo --}}
<div x-data="{ open: false }"
     @open-modal.window="if ($event.detail === 'modalEquipo') open = true"
     @close-modal.window="if ($event.detail === 'modalEquipo') open = false"
     x-show="open"
     x-cloak
     class="fixed inset-0 z-50 overflow-y-auto"
     style="display: none;">
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
        {{-- Overlay --}}
        <div x-show="open"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="open = false"
             class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75"></div>

        {{-- Modal --}}
        <div x-show="open"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             class="inline-block w-full max-w-4xl overflow-hidden text-left align-bottom transition-all transform bg-white rounded-lg shadow-xl sm:my-8 sm:align-middle">

            <form id="formEquipo">
                @csrf
                {{-- Header --}}
                <div class="px-6 py-4 bg-gradient-to-r from-green-500 to-green-600">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-heading font-semibold text-white">
                            <i class="fas fa-plus-circle mr-2"></i> Crear Nuevo Equipo
                        </h3>
                        <button type="button"
                                @click="open = false"
                                class="text-white hover:text-gray-200 transition-colors">
                            <i class="fas fa-times text-xl"></i>
                        </button>
                    </div>
                </div>

                {{-- Body --}}
                <div class="p-6 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="equipo_nombre" class="block text-sm font-medium text-gray-700 mb-2">
                                Nombre del Equipo <span class="text-red-500">*</span>
                            </label>
                            <input type="text"
                                   id="equipo_nombre"
                                   name="nombre"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                                   required>
                            <div class="mt-1 text-sm text-red-600" id="error_nombre"></div>
                        </div>
                        <div>
                            <label for="equipo_id_marca" class="block text-sm font-medium text-gray-700 mb-2">
                                Marca <span class="text-red-500">*</span>
                            </label>
                            <select id="equipo_id_marca"
                                    name="id_marca"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                                    required>
                                <option value="">Seleccione una marca</option>
                                @foreach($marcas as $marca)
                                    <option value="{{ $marca->id_marca }}">{{ $marca->nombre }}</option>
                                @endforeach
                            </select>
                            <div class="mt-1 text-sm text-red-600" id="error_id_marca"></div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="equipo_id_tipo" class="block text-sm font-medium text-gray-700 mb-2">
                                Tipo de Equipo <span class="text-red-500">*</span>
                            </label>
                            <select id="equipo_id_tipo"
                                    name="id_tipo"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                                    required>
                                <option value="">Seleccione un tipo</option>
                                @foreach($tipos_equipo as $tipo)
                                    <option value="{{ $tipo->id_tipo }}">{{ $tipo->nombre }}</option>
                                @endforeach
                            </select>
                            <div class="mt-1 text-sm text-red-600" id="error_id_tipo"></div>
                        </div>
                        <div>
                            <label for="equipo_modelo" class="block text-sm font-medium text-gray-700 mb-2">
                                Modelo <span class="text-red-500">*</span>
                            </label>
                            <input type="text"
                                   id="equipo_modelo"
                                   name="modelo"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                                   required>
                            <div class="mt-1 text-sm text-red-600" id="error_modelo"></div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="equipo_serie" class="block text-sm font-medium text-gray-700 mb-2">
                                Número de Serie
                            </label>
                            <input type="text"
                                   id="equipo_serie"
                                   name="serie"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                            <div class="mt-1 text-sm text-red-600" id="error_serie"></div>
                        </div>
                        <div>
                            <label for="equipo_estado" class="block text-sm font-medium text-gray-700 mb-2">
                                Estado <span class="text-red-500">*</span>
                            </label>
                            <select id="equipo_estado"
                                    name="estado"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                                    required>
                                <option value="">Seleccione un estado</option>
                                <option value="1">Activo</option>
                                <option value="0">Inactivo</option>
                            </select>
                            <div class="mt-1 text-sm text-red-600" id="error_estado"></div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="equipo_id_cliente" class="block text-sm font-medium text-gray-700 mb-2">
                                Cliente <span class="text-red-500">*</span>
                            </label>
                            <select id="equipo_id_cliente"
                                    name="id_cliente"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                                    required>
                                <option value="">Seleccione un cliente</option>
                                @foreach($clientes as $cliente)
                                    <option value="{{ $cliente->id_cliente }}">{{ $cliente->nombre }}</option>
                                @endforeach
                            </select>
                            <div class="mt-1 text-sm text-red-600" id="error_id_cliente"></div>
                        </div>
                        <div>
                            <label for="equipo_id_sucursal" class="block text-sm font-medium text-gray-700 mb-2">
                                Sucursal <span class="text-red-500">*</span>
                            </label>
                            <select name="id_sucursal"
                                    id="equipo_id_sucursal"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                                    required>
                                <option value="">Seleccione primero un cliente</option>
                            </select>
                            <div class="mt-1 text-sm text-red-600" id="error_id_sucursal"></div>
                        </div>
                    </div>

                    <div>
                        <label for="equipo_descripcion" class="block text-sm font-medium text-gray-700 mb-2">
                            Descripción
                        </label>
                        <textarea id="equipo_descripcion"
                                  name="descripcion"
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                                  rows="3"></textarea>
                        <div class="mt-1 text-sm text-red-600" id="error_descripcion"></div>
                    </div>
                </div>

                {{-- Footer --}}
                <div class="px-6 py-4 bg-gray-50 flex gap-3 justify-end">
                    <button type="button"
                            @click="open = false"
                            class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors">
                        <i class="fas fa-times mr-2"></i> Cancelar
                    </button>
                    <button type="submit"
                            id="btnGuardarEquipo"
                            class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                        <i class="fas fa-save mr-2"></i> Guardar Equipo
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('styles')
<style>
    [x-cloak] { display: none !important; }
</style>
@endpush

@push('scripts')
<script src="{{ asset('js/sucursales.js') }}" defer></script>

<script>
$(document).ready(function() {
    // Función para cargar sucursales por cliente usando la relación del modelo
    function cargarSucursales(idCliente, sucursalSeleccionada = null) {
        console.log('Cargando sucursales para cliente:', idCliente); // Debug

        if (idCliente) {
            // Mostrar loading
            $('#id_sucursal').html('<option value="">Cargando sucursales...</option>');

            $.ajax({
                url: "{{ route('sucursales.por-cliente', '') }}/" + idCliente,
                type: 'GET',
                success: function(data) {
                    console.log('Sucursales recibidas:', data); // Debug

                    $('#id_sucursal').empty().append('<option value="">Seleccione una sucursal</option>');

                    if (data.length === 0) {
                        $('#id_sucursal').append('<option value="">No hay sucursales disponibles</option>');
                    } else {
                        $.each(data, function(key, sucursal) {
                            $('#id_sucursal').append('<option value="' + sucursal.id_sucursal + '">' + sucursal.nombre + '</option>');
                        });
                    }

                    if (sucursalSeleccionada) {
                        $('#id_sucursal').val(sucursalSeleccionada);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error al cargar sucursales:', error);
                    console.error('Respuesta del servidor:', xhr.responseText); // Debug
                    $('#id_sucursal').empty().append('<option value="">Error al cargar sucursales</option>');
                }
            });
        } else {
            $('#id_sucursal').empty().append('<option value="">Seleccione primero un cliente</option>');
            $('#id_equipo').empty().append('<option value="">Seleccione primero una sucursal</option>');
        }
    }

    // Función para cargar equipos por sucursal
    function cargarEquipos(idSucursal, equipoSeleccionado = null) {
        console.log('Cargando equipos para sucursal:', idSucursal); // Debug

        if (idSucursal) {
            // Mostrar loading
            $('#id_equipo').html('<option value="">Cargando equipos...</option>');

            $.ajax({
                url: "{{ route('equipos.por-sucursal', '') }}/" + idSucursal,
                type: 'GET',
                success: function(data) {
                    console.log('Equipos recibidos:', data); // Debug

                    $('#id_equipo').empty().append('<option value="">Seleccione un equipo</option>');

                    if (data.length === 0) {
                        $('#id_equipo').append('<option value="">No hay equipos disponibles</option>');
                    } else {
                        $.each(data, function(key, equipo) {
                            var nombreCompleto = equipo.nombre;
                            if (equipo.marca && equipo.marca.nombre) {
                                nombreCompleto += ' - ' + equipo.marca.nombre;
                            }
                            if (equipo.modelo) {
                                nombreCompleto += ' ' + equipo.modelo;
                            }
                            if (equipo.serie) {
                                nombreCompleto += ' (Serie: ' + equipo.serie + ')';
                            }

                            $('#id_equipo').append('<option value="' + equipo.id_equipo + '">' + nombreCompleto + '</option>');
                        });
                    }

                    if (equipoSeleccionado) {
                        $('#id_equipo').val(equipoSeleccionado);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error al cargar equipos:', error);
                    console.error('Respuesta del servidor:', xhr.responseText); // Debug
                    $('#id_equipo').empty().append('<option value="">Error al cargar equipos</option>');
                }
            });
        } else {
            $('#id_equipo').empty().append('<option value="">Seleccione primero una sucursal</option>');
        }
    }

    // Evento: Cargar sucursales cuando cambie el cliente
    $('#id_cliente').change(function() {
        var idCliente = $(this).val();
        console.log('Cliente seleccionado:', idCliente); // Debug
        cargarSucursales(idCliente);
        // Limpiar equipos cuando cambie el cliente
        $('#id_equipo').empty().append('<option value="">Seleccione primero una sucursal</option>');
    });

    // Evento: Cargar equipos cuando cambie la sucursal
    $('#id_sucursal').change(function() {
        var idSucursal = $(this).val();
        console.log('Sucursal seleccionada:', idSucursal); // Debug
        cargarEquipos(idSucursal);
    });

    // Función para cargar sucursales en el modal del equipo
    function cargarSucursalesModal(idCliente, sucursalSeleccionada = null) {
        console.log('Cargando sucursales en modal para cliente:', idCliente); // Debug

        if (idCliente) {
            $('#equipo_id_sucursal').html('<option value="">Cargando sucursales...</option>');

            $.ajax({
                url: "{{ route('sucursales.por-cliente', '') }}/" + idCliente,
                type: 'GET',
                success: function(data) {
                    console.log('Sucursales para modal recibidas:', data); // Debug

                    $('#equipo_id_sucursal').empty().append('<option value="">Seleccione una sucursal</option>');

                    if (data.length === 0) {
                        $('#equipo_id_sucursal').append('<option value="">No hay sucursales disponibles</option>');
                    } else {
                        $.each(data, function(key, sucursal) {
                            $('#equipo_id_sucursal').append('<option value="' + sucursal.id_sucursal + '">' + sucursal.nombre + '</option>');
                        });
                    }

                    if (sucursalSeleccionada) {
                        $('#equipo_id_sucursal').val(sucursalSeleccionada);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error al cargar sucursales en modal:', error);
                    $('#equipo_id_sucursal').empty().append('<option value="">Error al cargar sucursales</option>');
                }
            });
        } else {
            $('#equipo_id_sucursal').empty().append('<option value="">Seleccione primero un cliente</option>');
        }
    }

    // Cargar sucursales en el modal cuando cambie el cliente
    $('#equipo_id_cliente').change(function() {
        var idCliente = $(this).val();
        console.log('Cliente seleccionado en modal:', idCliente); // Debug
        cargarSucursalesModal(idCliente);
    });

    // Sincronizar datos en el modal con los ya seleccionados
    window.addEventListener('open-modal', function(e) {
        if (e.detail === 'modalEquipo') {
            var clienteSeleccionado = $('#id_cliente').val();
            var sucursalSeleccionada = $('#id_sucursal').val();

            console.log('Abriendo modal con cliente:', clienteSeleccionado, 'y sucursal:', sucursalSeleccionada); // Debug

            if (clienteSeleccionado) {
                $('#equipo_id_cliente').val(clienteSeleccionado);
                cargarSucursalesModal(clienteSeleccionado, sucursalSeleccionada);
            }

            // Establecer estado activo por defecto
            $('#equipo_estado').val('1');
        }
    });

    // Limpiar formulario del modal al cerrarlo
    window.addEventListener('close-modal', function(e) {
        if (e.detail === 'modalEquipo') {
            $('#formEquipo')[0].reset();
            $('#formEquipo .border-red-300').removeClass('border-red-300');
            $('#formEquipo .text-red-600').text('');
            $('#equipo_id_sucursal').empty().append('<option value="">Seleccione una sucursal</option>');
        }
    });

    // Envío del formulario de equipo
    $('#formEquipo').submit(function(e) {
        e.preventDefault();

        var formData = $(this).serialize();
        var btnGuardar = $('#btnGuardarEquipo');

        console.log('Enviando datos del equipo:', formData); // Debug

        // Deshabilitar botón y mostrar loading
        btnGuardar.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-2"></i> Guardando...');

        // Limpiar errores previos
        $('#formEquipo .border-red-300').removeClass('border-red-300');
        $('#formEquipo .text-red-600').text('');

        $.ajax({
            url: "{{ route('equipos.store-ajax') }}",
            type: 'POST',
            data: formData,
            success: function(response) {
                console.log('Respuesta del servidor:', response); // Debug

                if (response.success) {
                    // Cerrar modal
                    closeModal('modalEquipo');

                    // Mostrar mensaje de éxito con SweetAlert2
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 3000,
                        timerProgressBar: true,
                        icon: 'success',
                        title: 'Equipo creado exitosamente'
                    });

                    // Recargar equipos y seleccionar el nuevo
                    var idSucursal = $('#id_sucursal').val();
                    if (idSucursal) {
                        cargarEquipos(idSucursal, response.equipo.id_equipo);
                    } else {
                        // Si no hay sucursal seleccionada, agregar directamente
                        var nombreCompleto = response.equipo.nombre;
                        if (response.equipo.marca && response.equipo.marca.nombre) {
                            nombreCompleto += ' - ' + response.equipo.marca.nombre;
                        }
                        if (response.equipo.modelo) {
                            nombreCompleto += ' ' + response.equipo.modelo;
                        }
                        if (response.equipo.serie) {
                            nombreCompleto += ' (Serie: ' + response.equipo.serie + ')';
                        }

                        $('#id_equipo').append('<option value="' + response.equipo.id_equipo + '" selected>' + nombreCompleto + '</option>');
                    }
                } else {
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 3000,
                        timerProgressBar: true,
                        icon: 'error',
                        title: 'Error al crear el equipo'
                    });
                }
            },
            error: function(xhr) {
                console.error('Error en la petición:', xhr.responseText); // Debug

                if (xhr.status === 422) {
                    // Errores de validación
                    var errors = xhr.responseJSON.errors;
                    $.each(errors, function(key, messages) {
                        $('#equipo_' + key).addClass('border-red-300');
                        $('#error_' + key).text(messages[0]);
                    });
                } else {
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 3000,
                        timerProgressBar: true,
                        icon: 'error',
                        title: 'Error al crear el equipo. Intente nuevamente.'
                    });
                }
            },
            complete: function() {
                // Rehabilitar botón
                btnGuardar.prop('disabled', false).html('<i class="fas fa-save mr-2"></i> Guardar Equipo');
            }
        });
    });
});
</script>
@endpush

@endsection
