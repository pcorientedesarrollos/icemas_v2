@extends('layouts.app')
@section('js')
@parent
<script>
$(document).ready(function() {
    // Configuración común para todos los autocomplete
    const autocompleteConfig = {
        minLength: 2,
        delay: 300
    };

    // Autocompletado para nombre
    $('input[name="nombre"]').autocomplete({
        ...autocompleteConfig,
        source: "{{ route('equipos.autocomplete.nombre') }}"
    });

    // Autocompletado para marca
    $('input[name="marca"]').autocomplete({
        ...autocompleteConfig,
        source: "{{ route('equipos.autocomplete.marca') }}"
    });

    // Autocompletado para tipo
    $('input[name="tipo"]').autocomplete({
        ...autocompleteConfig,
        source: "{{ route('equipos.autocomplete.tipo') }}"
    });

    // Autocompletado para cliente
    $('input[name="cliente"]').autocomplete({
        ...autocompleteConfig,
        source: "{{ route('equipos.autocomplete.cliente') }}"
    });

    // Autocompletado para serie
    $('input[name="serie"]').autocomplete({
        ...autocompleteConfig,
        source: "{{ route('equipos.autocomplete.serie') }}"
    });
});
</script>
@endsection
@section('main-content')
<div class="container">
    <h1>Equipos</h1>
    <a href="{{ route('equipos.create') }}" class="btn btn-primary mb-3">
        <i class="fas fa-plus"></i> Agregar Equipo
    </a>

    <!-- Formulario de búsqueda -->
    <div class="card mb-4">
        <div class="card-header">
            <h3 class="card-title">Búsqueda de Equipos</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('equipos.index') }}" method="GET">
                <div class="row">
                    <div class="col-md-2">
                        <div class="form-group">
                            <label for="nombre">Nombre</label>
                            <input type="text" name="nombre" class="form-control" value="{{ request('nombre') }}">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label for="marca">Marca</label>
                            <input type="text" name="marca" class="form-control" value="{{ request('marca') }}">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label for="tipo">Tipo</label>
                            <input type="text" name="tipo" class="form-control" value="{{ request('tipo') }}">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label for="cliente">Cliente</label>
                            <input type="text" name="cliente" class="form-control" value="{{ request('cliente') }}">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label for="serie">No. Serie</label>
                            <input type="text" name="serie" class="form-control" value="{{ request('serie') }}">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label for="estado">Estado</label>
                            <select name="estado" class="form-control">
                                <option value="">Todos</option>
                                <option value="1" {{ request('estado') === '1' ? 'selected' : '' }}>Activo</option>
                                <option value="0" {{ request('estado') === '0' ? 'selected' : '' }}>Inactivo</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-12 mt-3">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i> Buscar
                        </button>
                        <a href="{{ route('equipos.index') }}" class="btn btn-secondary">
                            <i class="fas fa-sync"></i> Limpiar
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Resultados de la búsqueda -->
    @if(request()->hasAny(['nombre', 'marca', 'tipo', 'cliente', 'serie', 'estado']))
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Resultados de la búsqueda</h3>
            </div>
            <div class="card-body">
                @if($equipos->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>F. ALTA</th>
                                    <th>Cliente</th>
                                    <th>Sucursal</th>
                                    <th>Tipo</th>
                                    <th>Marca</th>
                                    <th>Nombre</th>
                                    <th>No. Serie</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($equipos as $equipo)
                                    <tr>
                                        <td>{{ $loop->count - $loop->iteration + 1 }}</td>
                                        <td>{{ $equipo->created_at ? date('Y-m-d', strtotime($equipo->created_at)): "S/F" }}</td>
                                        <td>{{ $equipo->cliente->nombre }}</td>
                                        <td>{{ $equipo->sucursal->nombre }}</td>
                                        <td>{{ $equipo->tipoEquipo->nombre }}</td>
                                        <td>{{ $equipo->marca->nombre }}</td>
                                        <td><a href="{{ route('equipos.show', $equipo->id_equipo) }}">{{ $equipo->nombre }}</a></td>
                                        <td>{{ $equipo->serie }}</td>
                                        <td>
                                            <span class="badge badge-{{ $equipo->estado ? 'success' : 'danger' }}">
                                                {{ $equipo->estado ? 'Activo' : 'Inactivo' }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group">
                                                <a href="{{ route('equipos.show', $equipo->id_equipo) }}" class="btn btn-sm btn-info">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('equipos.edit', $equipo->id_equipo) }}" class="btn btn-sm btn-warning">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="{{ route('equipos.servicios', $equipo->id_equipo) }}" class="btn btn-sm btn-success">
                                                    <i class="fa-solid fa-screwdriver-wrench"></i>
                                                </a>
                                                <a href="{{ route('equipos.servicios.create', $equipo->id_equipo) }}" class="btn btn-sm btn-secondary">
                                                    <i class="fa-solid fa-business-time"></i>
                                                </a>
                                                <form action="{{ route('equipos.destroy', $equipo->id_equipo) }}" method="POST" style="display:inline;"
                                                    onsubmit="return confirm('¿Está seguro de que desea eliminar este equipo?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-sm btn-danger">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        {{ $equipos->links() }}
                    </div>
                @else
                    <div class="alert alert-info">
                        No se encontraron equipos con los criterios de búsqueda especificados.
                    </div>
                @endif
            </div>
        </div>
    @else
        <div class="alert alert-info">
            Use los filtros de búsqueda para encontrar equipos específicos.
        </div>
    @endif
</div>
@endsection
