@extends('layouts.app')

 @section('main-content')

 <h1>Equipos</h1>
<a href="{{ route('equipos.create') }}" class="btn btn-primary">Crear Equipo</a>
<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Marca</th>
            <th>Tipo</th>
            <th>Modelo</th>
            <th>Descripción</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($equipos as $equipo)
            <tr>
                <td>{{ $equipo->id_equipo }}</td>
                <td><a href="{{ route('equipos.show', $equipo->id_equipo) }}">{{ $equipo->nombre }}</a></td>
                <td>{{ $equipo->marca->nombre }}</td>
                <td>{{ $equipo->tipoEquipo->nombre }}</td>
                <td>{{ $equipo->modelo }}</td>
                <td>{{ $equipo->descripcion }}</td>
                <td>
                    <a href="{{ route('equipos.edit', $equipo->id_equipo) }}" class="btn btn-warning">Editar</a>
                    <form action="{{ route('equipos.destroy', $equipo->id_equipo) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Eliminar</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

 @endsection