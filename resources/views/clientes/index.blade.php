@extends('layouts.app')

@section('main-content')
<div class="container">
    <div class="row mb-3">
        <div class="col-md-6">
            <h1>Clientes</h1>
        </div>
        <div class="col-md-6 text-right">
            <a href="{{ route('clientes.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Agregar Cliente
            </a>
        </div>
    </div>

    <!-- Formulario de búsqueda -->
    <div class="card mb-4">
        <div class="card-header bg-light">
            <h3 class="card-title">Búsqueda de clientes</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('clientes.index') }}" method="GET">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" 
                           placeholder="Buscar por nombre, empresa o teléfono" 
                           value="{{ request('search') }}">
                    <div class="input-group-append">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i> Buscar
                        </button>
                        <a href="{{ route('clientes.index') }}" class="btn btn-secondary">
                            <i class="fas fa-sync"></i> Limpiar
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
            </div>
        </div>
        <div class="card-body">
            @php
                $hasSearch = request()->has('search') && !empty(request('search'));
            @endphp
            
            @if(!$hasSearch)
                <div class="alert alert-info text-center">
                    <i class="fas fa-info-circle fa-2x mb-3 d-block"></i>
                    <p class="mb-0">Utilice el buscador para encontrar clientes</p>
                </div>
            @elseif($clientes->isEmpty())
                <div class="alert alert-warning text-center">
                    <i class="fas fa-exclamation-triangle fa-2x mb-3 d-block"></i>
                    <p class="mb-0">No se encontraron resultados para: <strong>"{{ request('search') }}"</strong></p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Empresa</th>
                                <th>Sucursales</th>
                                <th>Teléfono</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($clientes as $cliente)
                                <tr>
                                    <td>{{ $cliente->id_cliente }}</td>
                                    <td>{{ $cliente->nombre }}</td>
                                    <td>{{ $cliente->empresa }}</td>
                                    <td>{{ $cliente->sucursal }}</td>
                                    <td>{{ $cliente->telefono }}</td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ route('clientes.show', $cliente->id_cliente) }}" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('clientes.edit', $cliente->id_cliente) }}" class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                @if($clientes->hasPages())
                <div class="d-flex justify-content-center mt-3">
                    {{ $clientes->links() }}
                </div>
                @endif
            @endif
        </div>
    </div>
</div>
@endsection

@section('css')
<style>
    /* Estilos para corregir paginación */
    .pagination {
        margin-bottom: 0;
    }
    
    .pagination .page-item .page-link {
        padding: 0.25rem 0.5rem !important;
        font-size: 0.8rem !important;
        line-height: 1.2 !important;
        height: auto !important;
        min-height: 0 !important;
    }
    
    /* Específicamente para los botones de avanzar/retroceder */
    .pagination .page-item:first-child .page-link,
    .pagination .page-item:last-child .page-link {
        font-size: 0.8rem !important;
        padding: 0.25rem 0.4rem !important;
        display: flex;
        align-items: center;
        justify-content: center;
        height: 100% !important;
    }
    
    /* Ajustes para móviles */
    @media (max-width: 576px) {
        .pagination .page-item .page-link {
            font-size: 0.75rem !important;
            padding: 0.2rem 0.4rem !important;
        }
    }

    /* Estilos para el autocompletado */
    .ui-autocomplete {
        background-color: white !important;
        border: 1px solid #ddd !important;
        max-height: 200px;
        overflow-y: auto;
        overflow-x: hidden;
        z-index: 1050 !important;
    }

    .ui-menu-item {
        padding: 5px !important;
    }

    .ui-menu-item div {
        padding: 5px;
        border: none !important;
        background: none !important;
        color: #333 !important;
    }

    .ui-menu-item div:hover,
    .ui-menu-item div.ui-state-active {
        background-color: #007bff !important;
        color: white !important;
        border: none !important;
        margin: 0 !important;
    }

    .ui-helper-hidden-accessible {
        display: none;
    }
</style>
@stop

@section('js')
@parent
<script>
$(document).ready(function() {
    $('input[name="search"]').autocomplete({
        source: "{{ route('clientes.autocomplete') }}",
        minLength: 2,
        delay: 300,
        select: function(event, ui) {
            event.preventDefault();
            $(this).val(ui.item.value);
            $('#filtrosForm').submit();
        }
    }).autocomplete("instance")._renderItem = function(ul, item) {
        return $("<li>")
            .append("<div>" + item.label + "</div>")
            .appendTo(ul);
    };
});
</script>
@endsection
