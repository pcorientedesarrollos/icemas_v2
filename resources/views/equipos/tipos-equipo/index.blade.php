@extends('layouts.app')

 @section('main-content')

 
<h1>Tipos de Equipo</h1>
<a href="{{ route('tipos-equipo.create') }}" class="btn btn-primary">Crear Tipo de Equipo</a>
<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Descripción</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($tiposEquipo as $tipo)
            <tr>
                <td>{{ $tipo->id_tipo }}</td>
                <td><a href="{{ route('tipos-equipo.show', $tipo->id_tipo) }}">{{ $tipo->nombre }}</a></td>
                <td>{{ $tipo->descripcion }}</td>
                <td>
                    <a href="{{ route('tipos-equipo.edit', $tipo->id_tipo) }}" class="btn btn-warning">Editar</a>
                    <form action="{{ route('tipos-equipo.destroy', $tipo->id_tipo) }}" method="POST" style="display:inline;">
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