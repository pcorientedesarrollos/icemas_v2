@extends('layouts.app')

@section('main-content')
<div class="container">
    <h1>Servicios Completados</h1>
    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Folio</th>
                    <th>Cliente</th>
                    <th>Sucursal</th>
                    <th>Fecha</th>
                    <th>Técnico</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($servicios as $servicio)
                <tr>
                    <td>{{ $servicio->folio }}</td>
                    <td>{{ $servicio->cliente->nombre }}</td>
                    <td>{{ $servicio->sucursal->nombre }}</td>
                    <td>{{ $servicio->fecha_servicio }}</td>
                    <td>{{ $servicio->tecnico ? $servicio->tecnico->nombre : 'N/A' }}</td>
                    <td>
                        <a href="{{ route('servicios.show', $servicio->id_servicio) }}" class="btn btn-sm btn-info">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('servicios.pdf', $servicio->id_servicio) }}"
                            class="btn btn-sm btn-danger">
                            <i class="fas fa-file-pdf"></i>
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
