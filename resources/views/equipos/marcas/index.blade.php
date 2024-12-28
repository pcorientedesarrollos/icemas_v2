@extends('layouts.app')

@section('main-content')
    <div class="container">
        <div class="row mb-3">
            <div class="col-12">
                <h1>Marcas</h1>
                <a href="{{ route('marcas.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Agregar Marca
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
                        @foreach($marcas as $marca)
                            <tr>
                                <td>{{ $marca->id_marca }}</td>
                                <td>{{ $marca->nombre }}</td>
                                <td>{{ $marca->descripcion }}</td>
                                <td>
                                    <div class="btn-group">
                                        <a href="{{ route('marcas.edit', $marca->id_marca) }}" class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('marcas.destroy', $marca->id_marca) }}" method="POST" style="display:inline;"
                                            onsubmit="return confirm('¿Está seguro de eliminar esta marca?');">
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
