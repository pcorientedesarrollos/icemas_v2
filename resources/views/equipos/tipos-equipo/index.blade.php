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

                    <div class="btn-group">
{{--                         <a href="{{ route('tipos-equipo.show', $tipo->id_tipo) }}" class="btn btn-sm btn-info">
                            <i class="fas fa-eye"></i>
                        </a>
 --}}                        <a href="{{ route('tipos-equipo.edit', $tipo->id_tipo) }}" class="btn btn-sm btn-warning">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('tipos-equipo.destroy', $tipo->id_tipo) }}" method="POST" style="display:inline;"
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
