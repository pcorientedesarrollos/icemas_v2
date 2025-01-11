@extends('layouts.app')

 @section('main-content')

 <h1>Equipos</h1>
<a href="{{ route('equipos.create') }}" class="btn btn-primary">Agregar Equipo</a>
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
