@extends('layouts.app')

@section('main-content')

<h1>Fotos del Servicio: {{ $servicio->nombre }}</h1>
<h5>*Presione sobre la imagen para ampliarla</h5>

<a href="{{ route('fotos_servicio.create', $servicio->id_servicio) }}" class="btn btn-primary">Subir Foto</a>
<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Imagen</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach($fotos as $foto)
            <tr>
                <td>{{ $foto->id }}</td>
                <td>
                    <img src="{{ Storage::url($foto->imagen) }}" alt="Foto" width="100" data-toggle="modal" data-target="#fotoModal{{ $foto->id }}">
                </td>
                <td>
                    <form action="{{ route('fotos_servicio.destroy', $foto->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Eliminar</button>
                    </form>
                </td>
            </tr>

            <!-- Modal -->
            <div class="modal fade" id="fotoModal{{ $foto->id }}" tabindex="-1" role="dialog" aria-labelledby="fotoModalLabel{{ $foto->id }}" aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="fotoModalLabel{{ $foto->id }}">Foto del Servicio</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <img src="{{ Storage::url($foto->imagen) }}" alt="Foto" class="img-fluid">
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </tbody>
</table>

@endsection