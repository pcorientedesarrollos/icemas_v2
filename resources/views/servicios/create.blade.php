
@extends('layouts.app')

@section('main-content')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('servicios.store') }}" method="POST">
            @csrf

            <div class="row">
                <div class="col-md-8">
                <div class="form-group">
                        <label for="folio">Folio:</label>
                        <input type="text" name="folio" class="form-control @error('folio') is-invalid @enderror">
                        @error('folio')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="id_cliente">Cliente</label>
                        <select name="id_cliente" id="id_cliente" class="form-control @error('id_cliente') is-invalid @enderror">
                            <option value="">Seleccione un cliente</option>
                            @foreach($clientes as $cliente)
                                <option value="{{ $cliente->id_cliente }}">{{ $cliente->nombre }}</option>

                            @endforeach
                        </select>
                        @error('id_cliente')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="id_sucursal" class="col-form-label"><strong>Sucursal</strong></label>
                        <select name="id_sucursal" id="id_sucursal" class="form-control">

                        </select>
                    </div>
                    <div class="form-group">
                        <label for="id_equipo" class="col-form-label"><strong>Equipo</strong></label>
                        <div class="input-group">
                            <select name="id_equipo" id="id_equipo" class="form-control @error('id_equipo') is-invalid @enderror">
                                <option value="">Seleccione un equipo</option>
                            </select>
                            <div class="input-group-append">
                                <button type="button" class="btn btn-success" data-toggle="modal" data-target="#modalEquipo">
                                    <i class="fas fa-plus"></i> Nuevo
                                </button>
                            </div>
                        </div>
                        @error('id_equipo')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="id_tecnico">Técnico</label>
                        <select name="id_tecnico" class="form-control @error('id_tecnico') is-invalid @enderror">
                            <option value="">Seleccione un técnico</option>
                            @foreach($tecnicos as $tecnico)
                                <option value="{{ $tecnico->id_tecnico }}">{{ $tecnico->nombre }}</option>
                            @endforeach
                        </select>
                        @error('id_tecnico')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="id_tipo_servicio">Tipo de Servicio</label>
                        <select name="id_tipo_servicio" class="form-control @error('id_tipo_servicio') is-invalid @enderror">
                            <option value="">Seleccione tipo de servicio</option>
                            @foreach($tipos_servicio as $tipo)
                                <option value="{{ $tipo->id_tipo_servicio }}">{{ $tipo->nombre }}</option>
                            @endforeach
                        </select>
                        @error('id_tipo_servicio')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                     <label for="fecha_servicio">Fecha de Servicio</label>
                         <input type="date" name="fecha_servicio" class="form-control @error('fecha_servicio') is-invalid @enderror" value="{{ date('Y-m-d') }}">
                             @error('fecha_servicio')
                              <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                    </div>

                    <input type="hidden" name="tipo" value="null">

                    <div class="form-group">
                        <label for="descripcion">Descripción</label>
                        <textarea name="descripcion" class="form-control @error('descripcion') is-invalid @enderror" rows="3"></textarea>
                        @error('descripcion')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="detalle_trabajo">Detalle del Trabajo</label>
                        <textarea name="detalle_trabajo" class="form-control @error('detalle_trabajo') is-invalid @enderror" rows="3"></textarea>
                        @error('detalle_trabajo')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="estado">Estado</label>
                        <select name="estado" class="form-control @error('estado') is-invalid @enderror">
                            <option value="En Proceso">En Proceso</option>
                            <option value="Completado">Completado</option>
                            <option value="Cancelado">Cancelado</option>
                        </select>
                        @error('estado')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row mt-3">
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">Guardar</button>
                    <a href="{{ route('servicios.index') }}" class="btn btn-secondary">Cancelar</a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal para crear equipo -->

<div class="modal fade" id="modalEquipo" tabindex="-1" role="dialog" aria-labelledby="modalEquipoLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalEquipoLabel">
                    <i class="fas fa-plus-circle"></i> Crear Nuevo Equipo
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="formEquipo">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="equipo_nombre">Nombre del Equipo <span class="text-danger">*</span></label>
                                <input type="text" id="equipo_nombre" name="nombre" class="form-control" required>
                                <div class="invalid-feedback" id="error_nombre"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="equipo_id_marca">Marca <span class="text-danger">*</span></label>
                                <select id="equipo_id_marca" name="id_marca" class="form-control" required>
                                    <option value="">Seleccione una marca</option>
                                    @foreach($marcas as $marca)
                                        <option value="{{ $marca->id_marca }}">{{ $marca->nombre }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback" id="error_id_marca"></div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="equipo_id_tipo">Tipo de Equipo <span class="text-danger">*</span></label>
                                <select id="equipo_id_tipo" name="id_tipo" class="form-control" required>
                                    <option value="">Seleccione un tipo</option>
                                    @foreach($tipos_equipo as $tipo)
                                        <option value="{{ $tipo->id_tipo }}">{{ $tipo->nombre }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback" id="error_id_tipo"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="equipo_modelo">Modelo <span class="text-danger">*</span></label>
                                <input type="text" id="equipo_modelo" name="modelo" class="form-control" required>
                                <div class="invalid-feedback" id="error_modelo"></div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="equipo_serie">Número de Serie</label>
                                <input type="text" id="equipo_serie" name="serie" class="form-control">
                                <div class="invalid-feedback" id="error_serie"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="equipo_estado">Estado <span class="text-danger">*</span></label>
                                <select id="equipo_estado" name="estado" class="form-control" required>
                                    <option value="">Seleccione un estado</option>
                                    <option value="1">Activo</option>
                                    <option value="0">Inactivo</option>
                                </select>
                                <div class="invalid-feedback" id="error_estado"></div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="equipo_id_cliente">Cliente <span class="text-danger">*</span></label>
                                <select id="equipo_id_cliente" name="id_cliente" class="form-control" required>
                                    <option value="">Seleccione un cliente</option>
                                    @foreach($clientes as $cliente)
                                        <option value="{{ $cliente->id_cliente }}">{{ $cliente->nombre }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback" id="error_id_cliente"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="equipo_id_sucursal">Sucursal <span class="text-danger">*</span></label>
                                <select name="id_sucursal" id="equipo_id_sucursal" class="form-control" required>
                                    <option value="">Seleccione primero un cliente</option>
                                </select>
                                <div class="invalid-feedback" id="error_id_sucursal"></div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="equipo_descripcion">Descripción</label>
                        <textarea id="equipo_descripcion" name="descripcion" class="form-control" rows="3"></textarea>
                        <div class="invalid-feedback" id="error_descripcion"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fas fa-times"></i> Cancelar
                    </button>
                    <button type="submit" class="btn btn-success" id="btnGuardarEquipo">
                        <i class="fas fa-save"></i> Guardar Equipo
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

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
    $('#modalEquipo').on('show.bs.modal', function() {
        var clienteSeleccionado = $('#id_cliente').val();
        var sucursalSeleccionada = $('#id_sucursal').val();
        
        console.log('Abriendo modal con cliente:', clienteSeleccionado, 'y sucursal:', sucursalSeleccionada); // Debug
        
        if (clienteSeleccionado) {
            $('#equipo_id_cliente').val(clienteSeleccionado);
            cargarSucursalesModal(clienteSeleccionado, sucursalSeleccionada);
        }
        
        // Establecer estado activo por defecto
        $('#equipo_estado').val('1');
    });

    // Limpiar formulario del modal al cerrarlo
    $('#modalEquipo').on('hidden.bs.modal', function() {
        $('#formEquipo')[0].reset();
        $('#formEquipo .is-invalid').removeClass('is-invalid');
        $('#formEquipo .invalid-feedback').text('');
        $('#equipo_id_sucursal').empty().append('<option value="">Seleccione una sucursal</option>');
    });

    // Envío del formulario de equipo
    $('#formEquipo').submit(function(e) {
        e.preventDefault();
        
        var formData = $(this).serialize();
        var btnGuardar = $('#btnGuardarEquipo');
        
        console.log('Enviando datos del equipo:', formData); // Debug
        
        // Deshabilitar botón y mostrar loading
        btnGuardar.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Guardando...');
        
        // Limpiar errores previos
        $('#formEquipo .is-invalid').removeClass('is-invalid');
        $('#formEquipo .invalid-feedback').text('');
        
        $.ajax({
            url: "{{ route('equipos.store-ajax') }}",
            type: 'POST',
            data: formData,
            success: function(response) {
                console.log('Respuesta del servidor:', response); // Debug
                
                if (response.success) {
                    // Cerrar modal
                    $('#modalEquipo').modal('hide');
                    
                    // Mostrar mensaje de éxito
                    if (typeof toastr !== 'undefined') {
                        toastr.success('Equipo creado exitosamente');
                    } else {
                        alert('Equipo creado exitosamente');
                    }
                    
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
                    if (typeof toastr !== 'undefined') {
                        toastr.error('Error al crear el equipo');
                    } else {
                        alert('Error al crear el equipo');
                    }
                }
            },
            error: function(xhr) {
                console.error('Error en la petición:', xhr.responseText); // Debug
                
                if (xhr.status === 422) {
                    // Errores de validación
                    var errors = xhr.responseJSON.errors;
                    $.each(errors, function(key, messages) {
                        $('#equipo_' + key).addClass('is-invalid');
                        $('#error_' + key).text(messages[0]);
                    });
                } else {
                    if (typeof toastr !== 'undefined') {
                        toastr.error('Error al crear el equipo. Intente nuevamente.');
                    } else {
                        alert('Error al crear el equipo. Intente nuevamente.');
                    }
                }
            },
            complete: function() {
                // Rehabilitar botón
                btnGuardar.prop('disabled', false).html('<i class="fas fa-save"></i> Guardar Equipo');
            }
        });
    });
});
</script>
@endpush

@endsection