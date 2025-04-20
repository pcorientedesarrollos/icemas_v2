@extends('layouts.app')

@section('main-content')
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <div class="container">
        <div class="row mb-3">
            <div class="col-12">
                <h1>Técnicos</h1>
                <a href="{{ route('tecnicos.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Agregar Técnico
                </a>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Teléfono</th>
                            <th>Email</th>
                            <th>Especialidad</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tecnicos as $tecnico)
                            <tr>
                                <td>{{ $tecnico->id_tecnico }}</td>
                                <td>{{ $tecnico->nombre }}</td>
                                <td>{{ $tecnico->telefono }}</td>
                                <td>{{ $tecnico->email }}</td>
                                <td>{{ $tecnico->especialidad }}</td>
                                <td>
                                    <span class="badge badge-{{ $tecnico->activo ? 'success' : 'danger' }}">
                                        {{ $tecnico->activo ? 'Activo' : 'Inactivo' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <a href="{{ route('tecnicos.show', $tecnico->id_tecnico) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('tecnicos.edit', $tecnico->id_tecnico) }}" class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('tecnicos.destroy', $tecnico->id_tecnico) }}" method="POST" style="display:inline"
                                            onsubmit="return confirm('¿Está seguro de eliminar este técnico?');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                        @if($tecnico->firma)
                                            <button type="button" class="btn btn-sm btn-success" data-toggle="modal" data-target="#firmaModal{{ $tecnico->id_tecnico }}">
                                                <i class="fas fa-signature"></i>
                                            </button>
                                            <!-- Modal para mostrar la firma -->
                                            <div class="modal fade" id="firmaModal{{ $tecnico->id_tecnico }}" tabindex="-1" role="dialog" aria-labelledby="firmaModalLabel" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="firmaModalLabel">Firma de {{ $tecnico->nombre }}</h5>
                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body text-center p-0">
                                                            <div class="firma-container">
                                                                <img src="{{ asset('storage/firmas_tecnicos/' . $tecnico->firma) }}" 
                                                                    alt="Firma del técnico" 
                                                                    class="firma-imagen">
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                                                            <a href="{{ route('tecnicos.firma', $tecnico->id_tecnico) }}" class="btn btn-primary">
                                                                Actualizar Firma
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @else
                                            <a href="{{ route('tecnicos.firma', $tecnico->id_tecnico) }}" class="btn btn-sm btn-primary">
                                                <i class="fas fa-signature"></i>
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <style>
    /* Estilos para el modal y la firma */
    .firma-container {
        width: 100%;
        max-height: 60vh;
        overflow: hidden;
        background: #fff;
        padding: 1rem;
    }

    .firma-imagen {
        max-width: 100%;
        height: auto;
        border: 1px solid #dee2e6;
        border-radius: 4px;
    }

    /* Estilos para dispositivos móviles */
    @media (max-width: 768px) {
        .modal-dialog {
            margin: 0.5rem;
            max-width: calc(100% - 1rem);
        }

        .firma-container {
            max-height: 50vh;
            padding: 0.5rem;
        }

        .modal-footer {
            flex-direction: column;
        }

        .modal-footer .btn {
            width: 100%;
            margin: 0.25rem 0;
        }
    }

    /* Prevenir zoom en iOS */
    @media screen and (-webkit-min-device-pixel-ratio:0) { 
        select,
        textarea,
        input,
        .modal-dialog {
            font-size: 16px;
        }
    }
</style>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Prevenir zoom en iOS al tocar dos veces
    document.addEventListener('touchstart', function(event) {
        if (event.touches.length > 1) {
            event.preventDefault();
        }
    }, { passive: false });

    // Deshabilitar el zoom al tocar elementos
    document.addEventListener('gesturestart', function(event) {
        event.preventDefault();
    });
});
</script>
@endsection
