@extends('layouts.app')

@section('main-content')
    <div class="container">
        <div class="row mb-3">
            <div class="col-12">
                <h1>Detalles del Técnico</h1>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Nombre:</strong> {{ $tecnico->nombre }}</p>
                        <p><strong>Teléfono:</strong> {{ $tecnico->telefono }}</p>
                        <p><strong>Email:</strong> {{ $tecnico->email }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Especialidad:</strong> {{ $tecnico->especialidad }}</p>
                        <p><strong>Estado:</strong>
                            <span class="badge badge-{{ $tecnico->activo ? 'success' : 'danger' }}">
                                {{ $tecnico->activo ? 'Activo' : 'Inactivo' }}
                            </span>
                        </p>
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-12">
                        <h4>Servicios Realizados</h4>
                        @if($tecnico->servicios->count() > 0)
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Fecha</th>
                                        <th>Cliente</th>
                                        <th>Tipo</th>
                                        <th>Estado</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($tecnico->servicios as $servicio)
                                        <tr>
                                            <td>{{ $servicio->fecha_servicio }}</td>
                                            <td>{{ $servicio->cliente->nombre }}</td>
                                            <td>{{ $servicio->tipo }}</td>
                                            <td>
                                                <span class="badge badge-{{ $servicio->estado == 'Completado' ? 'success' : 'warning' }}">
                                                    {{ $servicio->estado }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <p class="text-muted">No hay servicios registrados para este técnico.</p>
                        @endif
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-12">
                        <a href="{{ route('tecnicos.edit', $tecnico->id_tecnico) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Editar
                        </a>
                        <a href="{{ route('tecnicos.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Volver
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
