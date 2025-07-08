@extends('layouts.app')
@section('js')
@parent
<script>
$(document).ready(function() {
    // Configuración común para todos los autocomplete
    const autocompleteConfig = {
        minLength: 2,
        delay: 300,
        source: function(request, response) {
            let url = $(this.element).data('url');
            $.get(url, { term: request.term }, response);
        }
    };

    // Autocompletado para ID/Folio
    $('input[name="id_servicio"]').autocomplete({
        ...autocompleteConfig,
        source: "{{ route('servicios.autocomplete.id') }}"
    });

    // Autocompletado para cliente
    $('input[name="cliente"]').autocomplete({
        ...autocompleteConfig,
        source: "{{ route('servicios.autocomplete.cliente') }}"
    });

    // Autocompletado para equipo
    $('input[name="equipo"]').autocomplete({
        ...autocompleteConfig,
        source: "{{ route('servicios.autocomplete.equipo') }}"
    });

    // Autocompletado para serie
    $('input[name="serie"]').autocomplete({
        ...autocompleteConfig,
        source: "{{ route('servicios.autocomplete.serie') }}"
    });

    // Autocompletado para detalle del trabajo
    $('input[name="detalle_trabajo"]').autocomplete({
        ...autocompleteConfig,
        source: "{{ route('servicios.autocomplete.detalle') }}"
    });

    // Inicializar tooltips
    $('[data-toggle="tooltip"]').tooltip();
});
</script>
@endsection

@section('main-content')
@section('content_header')
<h1>Servicios</h1>
@stop
@section('content')

<div class="card mb-4">
    <div class="card-header bg-light">
        <h3 class="card-title">Filtros de búsqueda</h3>
        <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-minus"></i>
            </button>
        </div>
    </div>
    <div class="card-body">
        <form action="{{ route('servicios.index') }}" method="GET" id="filtrosForm">
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="id_servicio">ID / Folio</label>
                        <input type="text" name="id_servicio" class="form-control" value="{{ request('id_servicio') }}" placeholder="ID o Folio">
                    </div>
                </div>
                <div class="col-md-6">
        <div class="form-group">
            <label>Rango de fechas</label>
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text"><i class="far fa-calendar-alt"></i></span>
                </div>
                <input type="date" name="fecha_inicio" class="form-control"
                       value="{{ request('fecha_inicio') }}" placeholder="Fecha inicio">
                <div class="input-group-prepend input-group-append">
                    <span class="input-group-text">hasta</span>
                </div>
                <input type="date" name="fecha_fin" class="form-control"
                       value="{{ request('fecha_fin') }}" placeholder="Fecha fin">
            </div>
        </div>
    </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="cliente">Cliente</label>
                        <input type="text" name="cliente" class="form-control" value="{{ request('cliente') }}" placeholder="Nombre del cliente">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="equipo">Equipo</label>
                        <input type="text" name="equipo" class="form-control" value="{{ request('equipo') }}" placeholder="Nombre del equipo">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="serie">No. Serie</label>
                        <input type="text" name="serie" class="form-control" value="{{ request('serie') }}" placeholder="Número de serie">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="detalle_trabajo">Detalle del trabajo</label>
                        <input type="text" name="detalle_trabajo" class="form-control"
                            value="{{ request('detalle_trabajo') }}"
                            placeholder="Buscar en descripción del trabajo">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="estado">Estado</label>
                        <select name="estado" class="form-control">
                            <option value="">Todos</option>
                            <option value="Pendiente" {{ request('estado') == 'Pendiente' ? 'selected' : '' }}>Pendiente</option>
                            <option value="En proceso" {{ request('estado') == 'En proceso' ? 'selected' : '' }}>En proceso</option>
                            <option value="Completado" {{ request('estado') == 'Completado' ? 'selected' : '' }}>Completado</option>
                            <option value="Cancelado" {{ request('estado') == 'Cancelado' ? 'selected' : '' }}>Cancelado</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-12 text-right">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i> Buscar
                    </button>
                    <a href="{{ route('servicios.index') }}" class="btn btn-secondary">
                        <i class="fas fa-sync"></i> Limpiar filtros
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h3 class="card-title">Resultados</h3>
            <a href="{{ route('servicios.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Nuevo Servicio
            </a>
        </div>
    </div>
    <div class="card-body">
        @php
            $hasFilters = request()->hasAny(['id_servicio', 'fecha_inicio', 'fecha_fin', 'cliente', 'equipo', 'serie', 'estado', 'detalle_trabajo']);
        @endphp

        @if(!$hasFilters)
            <div class="alert alert-info text-center">
                <i class="fas fa-info-circle fa-2x mb-3 d-block"></i>
                <p class="mb-0">Utilice los filtros superiores para buscar servicios</p>
            </div>
        @elseif($servicios->isEmpty())
            <div class="alert alert-warning text-center">
                <i class="fas fa-exclamation-triangle fa-2x mb-3 d-block"></i>
                <p class="mb-0">No se encontraron resultados con los filtros aplicados</p>
            </div>
        @else
            <div class="table-responsive">
                <table id="equiposTable" class="table table-striped">
                    <thead>
                    <tr>
                        <th>ID</th>
                        <th>Folio</th>
                        <th>Fecha</th>
                        <th>Cliente</th>
                        <th>Equipo</th>
                        <th>No. Serie</th>
                        <th>Estado</th>
                        <th>Detalle del trabajo</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($servicios as $servicio)
                        <tr>
                            <td>{{ $servicio->id_servicio }}</td>
                            <td>{{ $servicio->folio }}</td>
                            <td>{{ $servicio->fecha_servicio }}</td>
                            <td>{{ $servicio->cliente->nombre ?? 'N/A' }}</td>
                            <td>{{ $servicio->equipo->nombre ?? 'N/A' }}</td>
                            <td>{{ $servicio->equipo->serie ?? 'N/A' }}</td>
                            <td>
                                <span class="badge badge-{{
                                    $servicio->estado == 'Pendiente' ? 'warning' :
                                    ($servicio->estado == 'En proceso' ? 'info' :
                                    ($servicio->estado == 'Completado' ? 'success' :
                                    ($servicio->estado == 'Cancelado' ? 'danger' : 'secondary')))
                                }}">
                                    {{ $servicio->estado }}
                                </span>
                            </td>
                            <td>
                                @if($servicio->detalle_trabajo)
                                    <span class="text-truncate d-inline-block" style="max-width: 150px;"
                                        data-toggle="tooltip" title="{{ $servicio->detalle_trabajo }}">
                                        {{ Str::limit($servicio->detalle_trabajo, 30) }}
                                    </span>
                                @else
                                    <span class="text-muted">Sin detalle</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group">
                                    <a href="{{ route('servicios.show', $servicio->id_servicio) }}" class="btn btn-sm btn-danger">
                                        <i class="fas fa-file-pdf"></i>
                                    </a>
                                    <a href="{{ route('servicios.edit', $servicio->id_servicio) }}" class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="{{ route('fotos_servicio.index', $servicio->id_servicio) }}" class="btn btn-sm btn-default">
                                        <i class="fas fa-camera"></i>
                                    </a>
                                    @if($servicio->firma)
                                        <a href="{{ asset('storage/firmas/' . $servicio->firma) }}" target="_blank" class="btn btn-sm btn-success">
                                            <i class="fas fa-check"></i> Ver Firma
                                        </a>
                                    @else
                                        <a href="{{ route('servicios.firma', $servicio->id_servicio) }}" class="btn btn-sm btn-primary">
                                            <i class="fas fa-signature"></i> Capturar Firma
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            </div>

            @if($servicios->hasPages())
            <div class="d-flex justify-content-center mt-3">
                <nav aria-label="Navegación de páginas">
                    {{ $servicios->appends(request()->except('page'))->links() }}
                </nav>
            </div>
            @endif
        @endif
    </div>
</div>

@php
    $activeFilters = [];
    if(request('fecha_inicio') && request('fecha_fin')) {
        $activeFilters[] = 'Fechas: ' . request('fecha_inicio') . ' - ' . request('fecha_fin');
    } elseif(request('fecha_inicio')) {
        $activeFilters[] = 'Desde: ' . request('fecha_inicio');
    } elseif(request('fecha_fin')) {
        $activeFilters[] = 'Hasta: ' . request('fecha_fin');
    }
@endphp

@if(count($activeFilters) > 0)
<div class="mt-2">
    <span class="badge badge-info p-2 mr-1">
        <i class="fas fa-filter"></i> {{ $activeFilters[0] }}
    </span>
</div>
@endif
@stop

@section('css')
<style>
    /* Asegurar que la tabla no se salga del contenedor */
    .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    
    /* Ajustar el ancho máximo de las columnas */
    #equiposTable {
        table-layout: fixed;
        width: 100%;
    }
    
    #equiposTable th,
    #equiposTable td {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        word-wrap: break-word;
    }
    
    /* Anchos específicos para las columnas */
    #equiposTable th:nth-child(1),
    #equiposTable td:nth-child(1) { width: 80px; } /* ID */
    #equiposTable th:nth-child(2),
    #equiposTable td:nth-child(2) { width: 100px; } /* Folio */
    #equiposTable th:nth-child(3),
    #equiposTable td:nth-child(3) { width: 110px; } /* Fecha */
    #equiposTable th:nth-child(4),
    #equiposTable td:nth-child(4) { width: 150px; } /* Cliente */
    #equiposTable th:nth-child(5),
    #equiposTable td:nth-child(5) { width: 120px; } /* Equipo */
    #equiposTable th:nth-child(6),
    #equiposTable td:nth-child(6) { width: 100px; } /* No. Serie */
    #equiposTable th:nth-child(7),
    #equiposTable td:nth-child(7) { width: 100px; } /* Estado */
    #equiposTable th:nth-child(8),
    #equiposTable td:nth-child(8) { width: 200px; } /* Detalle del trabajo */
    #equiposTable th:nth-child(9),
    #equiposTable td:nth-child(9) { width: 200px; } /* Acciones */
    
    /* Permitir que el detalle del trabajo se vea en múltiples líneas si es necesario */
    #equiposTable td:nth-child(8) {
        white-space: normal;
        word-wrap: break-word;
        max-width: 200px;
    }
    
    /* Ajustar botones en la columna de acciones */
    #equiposTable .btn-group {
        display: flex;
        flex-wrap: wrap;
        gap: 2px;
    }
    
    /* Contenedor general de la paginación */
    .pagination {
        margin-bottom: 0;
        display: flex;
        align-items: center;
        flex-wrap: wrap; /* Permite que los elementos salten de línea en pantallas pequeñas */
    }

    /* Estilos para cada elemento de la paginación (números, flechas) */
    .pagination .page-item .page-link {
        padding: 0.3rem 0.6rem !important; /* Ajusta el padding para hacerlos más pequeños */
        font-size: 0.85rem !important; /* Reduce el tamaño de la fuente */
        line-height: 1.2 !important; /* Controla la altura del texto */
        height: auto !important; /* Anula alturas fijas que puedan venir de Bootstrap/AdminLTE */
        min-height: 0 !important; /* Anula alturas mínimas */
        display: flex; /* Para centrar el contenido (texto o icono) */
        align-items: center;
        justify-content: center;
        border-radius: 0.25rem; /* Bordes redondeados estándar de Bootstrap */
        margin: 0 2px; /* Espacio horizontal entre los botones */
        border: 1px solid #dee2e6; /* Borde sutil */
        color: #007bff; /* Color del texto/icono por defecto */
    }

    /* Estilos para el estado activo de la paginación */
    .pagination .page-item.active .page-link {
        background-color: #007bff; /* Color de fondo para el botón activo */
        border-color: #007bff; /* Color del borde para el botón activo */
        color: white !important; /* Color del texto para el botón activo */
    }

    /* Estilos para los botones deshabilitados (ej. "Anterior" en la primera página) */
    .pagination .page-item.disabled .page-link {
        color: #6c757d !important; /* Color del texto para botones deshabilitados */
        pointer-events: none; /* Deshabilita clics */
        background-color: #e9ecef; /* Fondo ligero para botones deshabilitados */
        border-color: #dee2e6;
    }

    /* Ajustes específicos para los iconos de navegación (<, >, <<, >>) */
    /* Asegura que los iconos sean del mismo tamaño que los números */
    .pagination .page-item a.page-link[rel="prev"],
    .pagination .page-item a.page-link[rel="next"],
    .pagination .page-item:first-child .page-link, /* Primer y último botón si son << o >> */
    .pagination .page-item:last-child .page-link {
        font-size: 0.85rem !important; /* Mismo tamaño de fuente que los números */
        /* Asegura que el padding sea uniforme para mantener la altura */
        padding: 0.3rem 0.6rem !important;
    }

    /* Ocultar botones de "Primera página" (<<) y "Última página" (>>) en móviles */
    /* Esto es común para simplificar la navegación en pantallas pequeñas */
    @media (max-width: 767px) {
        .pagination .page-item:first-child,
        .pagination .page-item:last-child {
            display: none; /* Oculta los botones de los extremos */
        }
        /* Ajustar el espaciado si los botones << y >> ya no están */
        .pagination .page-item .page-link {
            margin: 0 1px; /* Reduce el margen en móviles */
        }
    }
</style>
@stop

@section('js')
<script>
    $(document).ready(function() {
        // Inicializar tooltips para mostrar el texto completo al pasar el cursor
        $('[data-toggle="tooltip"]').tooltip();

        // Añadir clase activa al card si hay filtros aplicados
        const hasFilters = {{ $hasFilters ?? 'false' ? 'true' : 'false' }};
        if (hasFilters) {
            $('.card-header').first().addClass('bg-primary text-white');
        }
    });
</script>
@stop

@endsection
