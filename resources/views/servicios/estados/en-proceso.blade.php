@extends('layouts.app')

@section('main-content')
<div class="container">
    <h1>Servicios en Proceso</h1>
    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Folio</th>
                    <th>Fecha</th>
                    <th>Cliente</th>
                    <th>Equipo</th>
                    <th>No. Serie</th>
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
                        <td>{{ $servicio->cliente->nombre ?? 'N/A' }}</td>
                        <td>{{ $servicio->equipo->nombre ?? 'N/A' }}</td>
                        <td>{{ $servicio->equipo->serie ?? 'N/A' }}</td>
                        <td>
                            <span class="badge badge-{{ $servicio->estado == 'Completado' ? 'success' : 'danger' }}">
                                {{ $servicio->estado }}
                            </span>
                        </td>
                    <td>
                        <a href="{{ route('servicios.show', $servicio->id_servicio) }}" class="btn btn-sm btn-info">
                            <i class="fas fa-eye"></i>
                        </a>
                         <a href="{{ route('servicios.edit', $servicio->id_servicio) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
