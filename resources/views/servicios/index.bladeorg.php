@extends('layouts.app')

 @section('main-content')


@section('content_header')
<h1>Servicios</h1>
@stop

@section('content')
 <!-- Formulario de búsqueda -->
 <div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('servicios.index') }}" method="GET">
            <div class="row">
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="fo@extends('layouts.app')

 @section('main-content')


@section('content_header')
<h1>Servicios</h1>
@stop

@section('content')

<  <!-- Formulario de búsqueda -->
    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('servicios.index') }}" method="GET">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="search">Buscar</label>
                            <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="Buscar en todos los campos">
                        </div>
                    </div>
                    <div class="col-md-6 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary mr-2">
                            <i class="fas fa-search"></i>
                        </button>
                        <a href="{{ route('servicios.index') }}" class="btn btn-secondary">
                            <i class="fas fa-sync"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

<div class="card">
    <div class="card-header">
        <a href="{{ route('servicios.create') }}" class="btn btn-primary float-right">
            <i class="fas fa-plus"></i> Nuevo Servicio
        </a>
    </div>
    <div class="card-body">
        <table  id="equiposTable" class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Folio</th>
                    <th>Fecha</th>
                    <th>Cliente</th>
                    <th>Equipo</th>
                    <th>No. Serie</th>
                    {{-- <th>Tipo</th>
                    <th>Reporte de Usuario</th> --}}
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
                        {{-- <td>{{ $servicio->tipo }}</td>
                        <td>{{ $servicio->descripcion }}</td> --}}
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
                                <a href="{{ route('fotos_servicio.index', $servicio->id_servicio) }}" class="btn btn-sm btn-default">
                                    <i class="fas fa-camera"></i>
                                </a>
                                <a href="{{ route('servicios.pdf', $servicio->id_servicio) }}"
                                    class="btn btn-sm btn-danger">
                                    <i class="fas fa-file-pdf"></i>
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


        <div class="card-footer">
            <nav aria-label="Page navigation">
                <ul class="pagination justify-content-center mb-0">
                    {{-- Previous Page Link --}}
                    @if ($servicios->onFirstPage())
                        <li class="page-item disabled">
                            <span class="page-link">&laquo;</span>
                        </li>
                    @else
                        <li class="page-item">
                            <a class="page-link" href="{{ $servicios->previousPageUrl() }}">&laquo;</a>
                        </li>
                    @endif

                    {{-- Pagination Elements --}}
                    @foreach ($servicios->getUrlRange(1, $servicios->lastPage()) as $page => $url)
                        <li class="page-item {{ $page == $servicios->currentPage() ? 'active' : '' }}">
                            <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                        </li>
                    @endforeach

                    {{-- Next Page Link --}}
                    @if ($servicios->hasMorePages())
                        <li class="page-item">
                            <a class="page-link" href="{{ $servicios->nextPageUrl() }}">&raquo;</a>
                        </li>
                    @else
                        <li class="page-item disabled">
                            <span class="page-link">&raquo;</span>
                        </li>
                    @endif
                </ul>
            </nav>
        </div>
    </div>
</div>
@stop
@push('scripts')
<script>
$(document).ready(function() {
    $('#equiposTable').DataTable({
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.11.5/i18n/Spanish.json"
        }
    });
});
</script>
@endpush
@section('css')
<link rel="stylesheet" href="/css/admin_custom.css">
@stop

@section('js')
<script>
    console.log('Hi!');
</script>
@stop

 @endsection
lio">Folio</label>
                        <input type="text" name="folio" class="form-control" value="{{ request('folio') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="equipo">Equipo</label>
                        <input type="text" name="equipo" class="form-control" value="{{ request('equipo') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="tecnico">Técnico</label>
                        <input type="text" name="tecnico" class="form-control" value="{{ request('tecnico') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="estado">Estado</label>
                        <select name="estado" class="form-control">
                            <option value="">Todos</option>
                            <option value="Pendiente" {{ request('estado') == 'Pendiente' ? 'selected' : '' }}>Pendiente</option>
                            <option value="En Proceso" {{ request('estado') == 'En Proceso' ? 'selected' : '' }}>En Proceso</option>
                            <option value="Completado" {{ request('estado') == 'Completado' ? 'selected' : '' }}>Completado</option>
                            <option value="Cancelado" {{ request('estado') == 'Cancelado' ? 'selected' : '' }}>Cancelado</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-md-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i>
                    </button>
                    <a href="{{ route('servicios.index') }}" class="btn btn-secondary">
                        <i class="fas fa-sync"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>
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
                    <th>Folio</th>
                    <th width='10%'>Fecha</th>
                    <th>Tipo Servicio</th>
                    <th>Equipo</th>
                    <th>Reporte de Usuario</th>
                    <th>Técnico</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($servicios as $servicio)
                    <tr>
                        <td>{{ $loop->count - $loop->iteration + 1 }}</td>
                        <td>{{ $servicio->folio }}</td>
                        <td>{{ $servicio->fecha_servicio }}</td>
                        <td>{{ $servicio->tipoServicio->nombre ?? 'N/A' }}</td>
                        <td>{{ $servicio->equipo->nombre ?? 'N/A' }}</td>
                        <td>{{ $servicio->descripcion }}</td>
                        <td>{{ $servicio->tecnico->nombre ?? 'N/A' }}</td>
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
                                <a href="{{ route('fotos_servicio.index', $servicio->id_servicio) }}" class="btn btn-sm btn-default">
                                    <i class="fas fa-camera"></i>
                                </a>
                                <a href="{{ route('servicios.pdf', $servicio->id_servicio) }}"
                                    class="btn btn-sm btn-danger">
                                    <i class="fas fa-file-pdf"></i>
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


        <div class="card-footer">
            <nav aria-label="Page navigation">
                <ul class="pagination justify-content-center mb-0">
                    {{-- Previous Page Link --}}
                    @if ($servicios->onFirstPage())
                        <li class="page-item disabled">
                            <span class="page-link">&laquo;</span>
                        </li>
                    @else
                        <li class="page-item">
                            <a class="page-link" href="{{ $servicios->previousPageUrl() }}">&laquo;</a>
                        </li>
                    @endif

                    {{-- Pagination Elements --}}
                    @foreach ($servicios->getUrlRange(1, $servicios->lastPage()) as $page => $url)
                        <li class="page-item {{ $page == $servicios->currentPage() ? 'active' : '' }}">
                            <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                        </li>
                    @endforeach

                    {{-- Next Page Link --}}
                    @if ($servicios->hasMorePages())
                        <li class="page-item">
                            <a class="page-link" href="{{ $servicios->nextPageUrl() }}">&raquo;</a>
                        </li>
                    @else
                        <li class="page-item disabled">
                            <span class="page-link">&raquo;</span>
                        </li>
                    @endif
                </ul>
            </nav>
        </div>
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
