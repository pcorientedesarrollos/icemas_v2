@extends('layouts.app')

 @section('main-content')


<h1>Tipos de Servicio</h1>
<a href="{{ route('tipos-servicio.create') }}" class="btn btn-primary">Crear Tipo de Servicio</a>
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
        @foreach ($tiposServicio as $tipo)
            <tr>
                <td>{{ $tipo->id_tipo }}</td>
                <td><a href="{{ route('tipos-servicio.show', $tipo->id_tipo_servicio) }}">{{ $tipo->nombre }}</a></td>
                <td>{{ $tipo->descripcion }}</td>
                <td>
                    <a href="{{ route('tipos-servicio.edit', $tipo->id_tipo_servicio) }}" class="btn btn-warning">Editar</a>
                    <form action="{{ route('tipos-servicio.destroy', $tipo->id_tipo_servicio) }}" method="POST" style="display:inline;">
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