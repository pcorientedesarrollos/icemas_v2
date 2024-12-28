@extends('layouts.app')

@section('main-content')
    <div class="container">
        <div class="row mb-3">
            <div class="col-12">
                <h1>Técnicos</h1>
                <a href="{{ route('tecnicos.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Agregar Técnico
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
                            <th>Teléfono</th>
                            <th>Email</th>
                            <th>Especialidad</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tecnicos as $tecnico)
                            <tr>
                                <td>{{ $tecnico->id_tecnico }}</td>
                                <td>{{ $tecnico->nombre }}</td>
                                <td>{{ $tecnico->telefono }}</td>
                                <td>{{ $tecnico->email }}</td>
                                <td>{{ $tecnico->especialidad }}</td>
                                <td>
                                    <span class="badge badge-{{ $tecnico->activo ? 'success' : 'danger' }}">
                                        {{ $tecnico->activo ? 'Activo' : 'Inactivo' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <a href="{{ route('tecnicos.show', $tecnico->id_tecnico) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('tecnicos.edit', $tecnico->id_tecnico) }}" class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('tecnicos.destroy', $tecnico->id_tecnico) }}" method="POST" style="display:inline"
                                            onsubmit="return confirm('¿Está seguro de eliminar este técnico?');">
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
