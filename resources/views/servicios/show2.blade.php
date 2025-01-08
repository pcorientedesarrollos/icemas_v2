@extends('layouts.app')

@section('main-content')
    <div class="container">
        <div class="row mb-3">
            <div class="col-12">
                <h1>Detalles del Servicio</h1>
            </div>
        </div>

        <div class="row">
            <!-- Columna Izquierda -->
            <div class="col-md-6">
            <div class="form-group mb-3">
                    <label><strong>Folio:</strong></label>
                    <p>{{ $servicio->folio }}</p>
                </div>
                <div class="form-group mb-3">
                    <label><strong>Cliente:</strong></label>
                    <p>{{ $servicio->cliente->nombre }}</p>
                </div>

                <div class="form-group mb-3">
                    <label><strong>Sucursal:</strong></label>
                    <p>{{ $servicio->sucursal->nombre }}</p>
                </div>

                <div class="form-group mb-3">
                    <label><strong>Equipo:</strong></label>
                    <p>{{ $servicio->equipo->nombre }}</p>
                </div>

                <div class="form-group">
                    <label>Técnico:</label>
                     <p>{{ $servicio->tecnico ? $servicio->tecnico->nombre : 'N/A' }}</p>
                </div>

                <div class="form-group mb-3">
                    <label><strong>Tipo de Servicio:</strong></label>
                    <p>{{ $servicio->tipoServicio ? $servicio->tipoServicio->nombre : 'N/A' }}</p>
                </div>
            </div>

            <!-- Columna Derecha -->
            <div class="col-md-6">
                <div class="form-group mb-3">
                    <label><strong>Fecha de Servicio:</strong></label>
                    <p>{{ $servicio->fecha_servicio }}</p>
                </div>

                <div class="form-group mb-3">
                    <label><strong>Tipo:</strong></label>
                    <p>{{ $servicio->tipo }}</p>
                </div>

                <div class="form-group mb-3">
                    <label><strong>Descripción:</strong></label>
                    <p>{{ $servicio->descripcion }}</p>
                </div>

                <div class="form-group mb-3">
                    <label><strong>Detalle del Trabajo:</strong></label>
                    <p>{{ $servicio->detalle_trabajo }}</p>
                </div>


                <div class="form-group mb-3">
                    <label><strong>Estado:</strong></label>
                    <p>
                        <span class="badge badge-{{ $servicio->estado == 'Completado' ? 'success' : 'danger' }}">
                            {{ $servicio->estado }}
                        </span>
                    </p>
                </div>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-12">
                <a href="{{ route('servicios.edit', $servicio->id_servicio) }}" class="btn btn-warning">
                    <i class="fas fa-edit"></i> Editar
                </a>
                <a href="{{ route('servicios.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Volver
                </a>
            </div>
        </div>
    </div>
@endsection
