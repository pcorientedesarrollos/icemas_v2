@extends('layouts.app')

@section('main-content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Servicios del Equipo: {{ $equipo->nombre }}</h1>
    <div>
        <a href="{{ route('equipos.servicios.pdf', $equipo->id_equipo) }}" class="btn btn-danger" target="_blank">
            <i class="fas fa-file-pdf"></i> Generar Reporte
        </a>
        <a href="{{ route('equipos.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Regresar
        </a>
    </div>
</div>
<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Folio</th>
            <th>Fecha de Servicio</th>
            <th>Técnico</th>
            <th>Tipo de Servicio</th>
            <th>Descripción</th>
            <th>Detalle del Trabajo</th>
            <th>Estado</th>
            <th>Acciones</th>

        </tr>
    </thead>
    <tbody>
        @foreach($servicios as $servicio)
            <tr>
                <td>{{ $servicio->id_servicio }}</td>
                <td>{{ $servicio->folio }}</td>
                <td>{{ $servicio->fecha_servicio }}</td>
                <td>{{ $servicio->tecnico->nombre ?? 'N/A' }}</td>
                <td>{{ $servicio->tipoServicio->nombre }}</td>
                <td>{{ $servicio->descripcion }}</td>
                <td>{{ $servicio->detalle_trabajo }}</td>
                <td>{{ $servicio->estado }}</td>
                <td>
                            <div class="btn-group">
                                <a href="{{ route('servicios.show', $servicio->id_servicio) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('fotos_servicio.index', $servicio->id_servicio) }}" class="btn btn-sm btn-default">
                                    <i class="fas fa-camera"></i> 
                                </a>
                                <!-- <a href="{{ route('servicios.edit', $servicio->id_servicio) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a> -->
                                {{-- <form action="{{ route('servicios.destroy', $servicio->id_servicio) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"
                                            onclick="return confirm('¿Está seguro de eliminar este servicio?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form> --}}
                            </div>
                        </td>
            </tr>
        @endforeach
    </tbody>
</table>

@endsection
