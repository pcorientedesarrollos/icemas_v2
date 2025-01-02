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
                    <th>Folio</th>
                    <th>Equipo</th>
                    <th>Técnico</th>
                    <th>Tipo Servicio</th>
                    <th>Fecha</th>
                    <th>Tipo</th>
                    <th>Reporte de Usuario</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($servicios as $servicio)
                    <tr>
                        <td>{{ $servicio->id_servicio }}</td>
                        <td>{{ $servicio->folio }}</td>
                        <td>{{ $servicio->equipo->nombre ?? 'N/A' }}</td>
                        <td>{{ $servicio->tecnico->nombre ?? 'N/A' }}</td>
                        <td>{{ $servicio->tipoServicio->nombre ?? 'N/A' }}</td>
                        <td>{{ $servicio->fecha_servicio }}</td>
                        <td>{{ $servicio->tipo }}</td>
                        <td>{{ $servicio->descripcion }}</td>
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
