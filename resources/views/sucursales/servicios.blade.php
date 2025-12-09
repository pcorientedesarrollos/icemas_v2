@extends('layouts.app')

@section('main-content')

<h1>Servicios de la Sucursal: {{ $sucursal->nombre }}</h1>
<a href="{{ route('sucursales.index') }}" class="btn btn-secondary">Regresar</a>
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
                <td>{{ $servicio->id }}</td>
                <td>{{ $servicio->folio }}</td>
                <td>{{ $servicio->fecha_servicio }}</td>
                <td>{{ $servicio->tecnico->nombre ?? 'N/A' }}</td>
                <td>{{ $servicio->tipoServicio->nombre ?? 'N/A' }}</td>
                <td>{{ $servicio->descripcion ?? 'N/A'}}</td>
                <td>{{ $servicio->detalle_trabajo ?? 'N/A'}}</td>
                <td>{{ $servicio->estado }}</td>
                <td>
                            <div class="btn-group">
                                <a href="{{ route('servicios.show', $servicio->id_servicio) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('fotos_servicio.index', $servicio->id_servicio) }}" class="btn btn-sm btn-default">
                                    <i class="fas fa-camera"></i> 
                                </a>
                            </div>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

@endsection
