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
                            <span class="badge badge-{{
                                $servicio->estado == 'Pendiente' ? 'warning' :
                                ($servicio->estado == 'En proceso' ? 'info' :
                                ($servicio->estado == 'Completado' ? 'success' :
                                ($servicio->estado == 'Cancelado' ? 'danger' : 'secondary')))
                            }}">
                                {{ $servicio->estado }}
                            </span>
                        </td>
                        <td>
                            <div class="btn-group">
                                <a href="{{ route('servicios.show', $servicio->id_servicio) }}" class="btn btn-sm btn-danger">
                                    <i class="fas fa-file-pdf"></i>
                                </a>
                                <a href="{{ route('servicios.edit', $servicio->id_servicio) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="{{ route('fotos_servicio.index', $servicio->id_servicio) }}" class="btn btn-sm btn-default">
                                    <i class="fas fa-camera"></i>
                                </a>
                               <!--  <a href="{{ route('servicios.pdf', $servicio->id_servicio) }}"
                                    class="btn btn-sm btn-danger">
                                    <i class="fas fa-file-pdf"></i>
                                </a> -->
                                @if($servicio->firma)
                                    <a href="{{ asset('storage/firmas/' . $servicio->firma) }}" target="_blank" class="btn btn-sm btn-success">
                                        <i class="fas fa-check"></i> Ver Firma
                                    </a>
                                @else
                                    <a href="{{ route('servicios.firma', $servicio->id_servicio) }}" class="btn btn-sm btn-primary">
                                        <i class="fas fa-signature"></i> Capturar Firma
                                    </a>
                                @endif
                                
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


@section('js')
<script>
    console.log('Hi!');
</script>
@stop

 @endsection