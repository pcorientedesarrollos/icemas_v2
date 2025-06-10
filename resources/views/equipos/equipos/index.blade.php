@extends('layouts.app')

 @section('main-content')

 <h1>Equipos</h1>
<a href="{{ route('equipos.create') }}" class="btn btn-primary">Agregar Equipo</a>
@extends('layouts.app')

@section('main-content')
<div class="container">
    <h1>Equipos</h1>
    <a href="{{ route('equipos.create') }}" class="btn btn-primary mb-3">Agregar Equipo</a>

    <!-- Formulario de búsqueda -->
    <div class="card mb-4">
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
                                <option value="Activo" {{ request('estado') == 'Activo' ? 'selected' : '' }}>Activo</option>
                                <option value="Inactivo" {{ request('estado') == 'Inactivo' ? 'selected' : '' }}>Inactivo</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary mr-2">
                            <i class="fas fa-search"></i>
                        </button>
                        <a href="{{ route('equipos.index') }}" class="btn btn-secondary">
                            <i class="fas fa-sync"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabla existente -->
    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Marca</th>
                <th>No. Serie</th>
                <th>Tipo</th>
                <th>Modelo</th>
                <th>Descripción</th>
                <th>Cliente</th>
                <th>Sucursal</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($equipos as $equipo)
            <tr>
                <td>{{ $equipo->id_equipo }}</td>
                <td>{{ $equipo->nombre }}</td>
                <td>{{ $equipo->marca->nombre }}</td>
                <td>{{ $equipo->serie }}</td>
                <td>{{ $equipo->tipoEquipo->nombre }}</td>
                <td>{{ $equipo->modelo }}</td>
                <td>{{ $equipo->descripcion }}</td>
                <td>{{ $equipo->cliente->nombre }}</td>
                <td>{{ $equipo->sucursal->nombre }}</td>
                <td>{{ $equipo->estado }}</td>
                <td>
                    <div class="btn-group">
                        <a href="{{ route('equipos.show', $equipo->id_equipo) }}" class="btn btn-sm btn-info">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('equipos.edit', $equipo->id_equipo) }}" class="btn btn-sm btn-warning">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="{{ route('equipos.servicios', $equipo->id_equipo) }}" class="btn btn-sm btn-success">
                            <i class="fas fa-list"></i>
                        </a>
                        <a href="{{ route('equipos.servicios.create', $equipo->id_equipo) }}" class="btn btn-sm btn-secondary">
                            <i class="fas fa-wrench"></i>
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
@endsection
<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th width='10%'>F. ALTA</th>
            <th>Cliente</th>
            <th>Sucursal</th>
            <th>Tipo</th>
            <th>Marca</th>
            {{-- <th>Modelo</th> --}}
            <th>Nombre</th>
            <th>Descripción</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($equipos as $equipo)
            <tr>
                <td>{{ $loop->count - $loop->iteration + 1 }}</td>
                <td>{{ $equipo->created_at ? date('Y-m-d', strtotime($equipo->created_at)): "S/F" }}</td>
                <td>{{ $equipo->cliente->nombre  }}</td>
                <td>{{ $equipo->sucursal->nombre   }}</td>
                <td>{{ $equipo->tipoEquipo->nombre }}</td>
                <td>{{ $equipo->marca->nombre }}</td>
                {{-- <td>{{ $equipo->modelo }}</td> --}}
                <td><a href="{{ route('equipos.show', $equipo->id_equipo) }}">{{ $equipo->nombre }}</a></td>
                <td>{{ $equipo->descripcion }}</td>
                <td>
                    <span class="badge badge-{{ $equipo->estado ? 'success' : 'danger' }}">
                        {{ $equipo->estado ? 'Activo' : 'Inactivo' }}
                    </span>
                </td>
                <td>
                    <div class="btn-group">
                        <a href="{{ route('equipos.show', $equipo->id_equipo) }}"
                        class="btn btn-sm btn-info">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('equipos.edit', $equipo->id_equipo) }}"
                        class="btn btn-sm btn-warning">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="{{ route('equipos.servicios', $equipo->id_equipo) }}"
                        class="btn btn-sm btn-success"><i class="fa-solid fa-screwdriver-wrench"></i></a>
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

 @endsection
