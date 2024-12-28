@extends('layouts.app')

@section('main-content')
    <div class="container">
        <div class="row mb-3">
            <div class="col-12">
                <h1>Tipos de Servicio</h1>
                <a href="{{ route('tipos-servicio.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Nuevo Tipo de Servicio
                </a>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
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
                        @foreach($tiposServicio as $tipo)
                            <tr>
                                <td>{{ $tipo->id_tipo_servicio }}</td>
                                <td>{{ $tipo->nombre }}</td>
                                <td>{{ $tipo->descripcion }}</td>
                                <td>
                                    <div class="btn-group">
                                        <a href="{{ route('tipos-servicio.edit', $tipo->id_tipo_servicio) }}" class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('tipos-servicio.destroy', $tipo->id_tipo_servicio) }}" method="POST"
                                              style="display:inline;" onsubmit="return confirm('¿Está seguro de eliminar este tipo de servicio?');">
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
            </div>
        </div>
    </div>
@endsection
