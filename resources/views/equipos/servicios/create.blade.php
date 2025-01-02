@extends('layouts.app')

@section('main-content')
<div class="container">
    <h1>Crear Servicio para Equipo: {{ $equipo->nombre }}</h1>

    <form action="{{ route('servicios.store') }}" method="POST">
        @csrf
        <input type="hidden" name="id_equipo" value="{{ $equipo->id_equipo }}">
        <input type="hidden" name="id_cliente" value="{{ $equipo->cliente->id_cliente }}">
        <input type="hidden" name="id_sucursal" value="{{ $equipo->sucursal->id_sucursal }}">

        <div class="row">
            <div class="col-md-6">
                <div class="form-group mb-3">
                    <label>Cliente:</label>
                    <input type="text" class="form-control" value="{{ $equipo->cliente->nombre }}" disabled>
                </div>

                <div class="form-group mb-3">
                    <label>Sucursal:</label>
                    <input type="text" class="form-control" value="{{ $equipo->sucursal->nombre }}" disabled>
                </div>
                <div class="form-group">
                    <label for="fecha_servicio">Folio:</label>
                    <input type="number" name="folio" class="form-control @error('folio') is-invalid @enderror">
                    @error('folio')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group mb-3">
                    <label for="id_tipo_servicio">Tipo de Servicio:</label>
                    <select name="id_tipo_servicio" class="form-control @error('id_tipo_servicio') is-invalid @enderror" required>
                        <option value="">Seleccione tipo de servicio</option>
                        @foreach($tiposServicio as $tipo)
                            <option value="{{ $tipo->id_tipo_servicio }}">{{ $tipo->nombre }}</option>
                        @endforeach
                    </select>
                    @error('id_tipo_servicio')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label for="tipo">Reporte:</label>
                    <input type="text" name="tipo" class="form-control @error('tipo') is-invalid @enderror" required>
                    @error('tipo')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group mb-3">
                    <label for="id_tecnico">Técnico:</label>
                    <select name="id_tecnico" class="form-control @error('id_tecnico') is-invalid @enderror" required>
                        <option value="">Seleccione técnico</option>
                        @foreach($tecnicos as $tecnico)
                            <option value="{{ $tecnico->id_tecnico }}">{{ $tecnico->nombre }}</option>
                        @endforeach
                    </select>
                    @error('id_tecnico')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label for="fecha_servicio">Fecha de Servicio:</label>
                    <input type="date" name="fecha_servicio" class="form-control @error('fecha_servicio') is-invalid @enderror" required>
                    @error('fecha_servicio')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label for="estado">Estado:</label>
                    <select name="estado" class="form-control @error('estado') is-invalid @enderror" required>
                        <option value="">Seleccione estado</option>
                        <option value="Pendiente">Pendiente</option>
                        <option value="En Proceso">En Proceso</option>
                        <option value="Completado">Completado</option>
                        <option value="Cancelado">Cancelado</option>
                    </select>
                    @error('estado')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

        <div class="form-group mb-3">
            <label for="descripcion">Descripción:</label>
            <textarea name="descripcion" class="form-control @error('descripcion') is-invalid @enderror" required></textarea>
            @error('descripcion')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="detalle_trabajo">Detalle del Trabajo:</label>
            <textarea name="detalle_trabajo" class="form-control @error('detalle_trabajo') is-invalid @enderror"></textarea>
            @error('detalle_trabajo')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Guardar Servicio</button>
        <a href="{{ route('equipos.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection
