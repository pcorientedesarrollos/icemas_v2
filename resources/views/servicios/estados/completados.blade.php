
@extends('layouts.app')

@section('main-content')
<div class="container">
    <div class="row mb-3">
        <div class="col-md-6">
            <h1>Servicios Completados</h1>
        </div>
        <div class="col-md-6">
            <form action="{{ route('servicios.completados') }}" method="GET" class="form-inline float-right">
                <div class="input-group w-100">
                    <input type="text" name="search" class="form-control" 
                           placeholder="Buscar por folio, cliente, equipo o No. serie" 
                           value="{{ request('search') }}">
                    <div class="input-group-append">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i> Buscar
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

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
                        <a href="{{ route('servicios.show', $servicio->id_servicio) }}" class="btn btn-sm btn-danger">
                            <i class="fas fa-file-pdf"></i>
                        </a>
                       <!--  <a href="{{ route('servicios.pdf', $servicio->id_servicio) }}" class="btn btn-sm btn-danger">
                            <i class="fas fa-file-pdf"></i>
                        </a> -->
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if($servicios->isEmpty())
    <div class="alert alert-info">
        No se encontraron servicios completados{{ request('search') ? ' para la búsqueda: '.request('search') : '' }}.
    </div>
    @endif
</div>

@if(method_exists($servicios, 'links'))
<div class="d-flex justify-content-center mt-3">
    {{ $servicios->appends(['search' => request('search')])->links() }}
</div>
@endif

@endsection
