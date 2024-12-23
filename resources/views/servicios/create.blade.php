@extends('layouts.app')

 @section('main-content')

 @extends('adminlte::page')

@section('title', 'Crear Servicio')

@section('content_header')
    <h1>Crear Nuevo Servicio</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('servicios.store') }}" method="POST">
            @csrf

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="id_equipo_sucursal">Equipo Sucursal</label>
                        <select name="id_equipo_sucursal" class="form-control @error('id_equipo_sucursal') is-invalid @enderror">
                            <option value="">Seleccione un equipo</option>
                            @foreach($equipos_sucursal as $equipo)
                                <option value="{{ $equipo->id_equipo_sucursal }}">
                                    {{ $equipo->equipo->nombre }} - {{ $equipo->sucursal->nombre }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_equipo_sucursal')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="id_tecnico">Técnico</label>
                        <select name="id_tecnico" class="form-control @error('id_tecnico') is-invalid @enderror">
                            <option value="">Seleccione un técnico</option>
                            @foreach($tecnicos as $tecnico)
                                <option value="{{ $tecnico->id_tecnico }}">{{ $tecnico->nombre }}</option>
                            @endforeach
                        </select>
                        @error('id_tecnico')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="id_tipo_servicio">Tipo de Servicio</label>
                        <select name="id_tipo_servicio" class="form-control @error('id_tipo_servicio') is-invalid @enderror">
                            <option value="">Seleccione tipo de servicio</option>
                            @foreach($tipos_servicio as $tipo)
                                <option value="{{ $tipo->id_tipo_servicio }}">{{ $tipo->nombre }}</option>
                            @endforeach
                        </select>
                        @error('id_tipo_servicio')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="fecha_servicio">Fecha de Servicio</label>
                        <input type="date" name="fecha_servicio" class="form-control @error('fecha_servicio') is-invalid @enderror">
                        @error('fecha_servicio')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="tipo">Tipo</label>
                        <input type="text" name="tipo" class="form-control @error('tipo') is-invalid @enderror">
                        @error('tipo')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="form-group">
                        <label for="descripcion">Descripción</label>
                        <textarea name="descripcion" class="form-control @error('descripcion') is-invalid @enderror" rows="3"></textarea>
                        @error('descripcion')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="form-group">
                        <label for="detalle_trabajo">Detalle del Trabajo</label>
                        <textarea name="detalle_trabajo" class="form-control @error('detalle_trabajo') is-invalid @enderror" rows="3"></textarea>
                        @error('detalle_trabajo')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="total">Total</label>
                        <input type="number" step="0.01" name="total" class="form-control @error('total') is-invalid @enderror">
                        @error('total')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="estado">Estado</label>
                        <select name="estado" class="form-control @error('estado') is-invalid @enderror">
                            <option value="Activo">Activo</option>
                            <option value="Inactivo">Inactivo</option>
                        </select>
                        @error('estado')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row mt-3">
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">Guardar</button>
                    <a href="{{ route('servicios.index') }}" class="btn btn-secondary">Cancelar</a>
                </div>
            </div>
        </form>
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
