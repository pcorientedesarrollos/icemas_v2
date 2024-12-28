@extends('layouts.app')

 @section('main-content')


@section('content_header')
<h1>Servicios</h1>
@stop

@section('content')
<div class="card">
    <div class="card-header">
        <a href="{{ route('servicios.create') }}" class="btn btn-primary float-right">
            <i class="fas fa-plus"></i> Nuevo Servicio
        </a>
    </div>
    <div class="card-body">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Equipo</th>
                    <th>Técnico</th>
                    <th>Tipo Servicio</th>
                    <th>Fecha</th>
                    <th>Tipo</th>
                    <th>Descripción</th>
                    <th>Total</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($servicios as $servicio)
                    <tr>
                        <td>{{ $servicio->id_servicio }}</td>
                        <td>{{ $servicio->equipo->nombre ?? 'N/A' }}</td>
                        <td>{{ $servicio->tecnico->nombre ?? 'N/A' }}</td>
                        <td>{{ $servicio->tipoServicio->nombre ?? 'N/A' }}</td>
                        <td>{{ $servicio->fecha_servicio }}</td>
                        <td>{{ $servicio->tipo }}</td>
                        <td>{{ $servicio->descripcion }}</td>
                        <td>${{ number_format($servicio->total, 2) }}</td>
                        <td>
                            <span class="badge badge-{{ $servicio->estado == 'Completado' ? 'success' : 'danger' }}">
                                {{ $servicio->estado }}
                            </span>
                        </td>
                        <td>
                            <div class="btn-group">
                                <a href="{{ route('servicios.show', $servicio->id_servicio) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('servicios.edit', $servicio->id_servicio) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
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
    </div>
</div>
@stop

@section('css')
<link rel="stylesheet" href="/css/admin_custom.css">
@stop

@section('js')
<script>
    console.log('Hi!');
</script>
@stop

 @endsection
