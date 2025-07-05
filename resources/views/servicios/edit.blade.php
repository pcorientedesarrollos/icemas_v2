@extends('layouts.app')
@section('main-content')
    <div class="container">
        <div class="row mb-3">
            <div class="col-md-6">
                <h1>Editar Servicio</h1>
            </div>
            <div class="col-md-6 text-right">
                <div class="card bg-light">
                    <div class="card-body py-1 px-3">
                        <small class="text-muted">
                            <strong>Modificó:</strong> {{ $servicio->lastModifiedBy->name ?? 'Sin Registro' }}<br>
                            <strong>Última edición:</strong> {{ $servicio->updated_at ? $servicio->updated_at->format('d/m/Y') : 'Sin Registro' }}
                        </small>
                    </div>
                </div>
            </div>
        </div>       
        
            <form action="{{ route('servicios.update', $servicio->id_servicio) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row">
                <!-- Columna Izquierda -->
                <div class="col-md-6">
                <div class="form-group mb-3">
                        <label for="folio">Folio</label>
                        <input type="text" name="folio" id="folio" class="form-control @error('tipo') is-invalid @enderror"
                            value="{{ old('folio', $servicio->folio) }}">
                        @error('tipo')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group mb-3">
                        <label for="id_cliente">Cliente</label>
                        <select name="id_cliente" id="id_cliente" class="form-control @error('id_cliente') is-invalid @enderror">
                            <option value="">Seleccione un cliente</option>
                            @foreach($clientes as $cliente)
                                <option value="{{ $cliente->id_cliente }}" {{ old('id_cliente', $servicio->id_cliente) == $cliente->id_cliente ? 'selected' : '' }}>
                                    {{ $cliente->nombre }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_cliente')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="id_sucursal">Sucursal</label>
                        <select name="id_sucursal" id="id_sucursal" class="form-control @error('id_sucursal') is-invalid @enderror">
                            <option value="">Seleccione una sucursal</option>
                            @foreach($sucursales as $sucursal)
                                <option value="{{ $sucursal->id_sucursal }}" {{ old('id_sucursal', $servicio->id_sucursal) == $sucursal->id_sucursal ? 'selected' : '' }}>
                                    {{ $sucursal->nombre }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_sucursal')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="id_equipo">Equipo</label>
                        <select name="id_equipo" id="id_equipo" class="form-control @error('id_equipo') is-invalid @enderror">
                            <option value="">Seleccione un equipo</option>
                            @foreach($equipos as $equipo)
                                <option value="{{ $equipo->id_equipo }}" {{ old('id_equipo', $servicio->id_equipo) == $equipo->id_equipo ? 'selected' : '' }}>
                                    {{ $equipo->nombre }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_equipo')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group mb-3">
                        <label for="id_tecnico">Técnico</label>
                        <select name="id_tecnico" class="form-control @error('id_tecnico') is-invalid @enderror">
                            <option value="">Seleccione un técnico</option>
                            @foreach($tecnicos as $tecnico)
                                <option value="{{ $tecnico->id_tecnico }}" {{ old('id_tecnico', $servicio->id_tecnico) == $tecnico->id_tecnico ? 'selected' : '' }}>
                                    {{ $tecnico->nombre }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_tecnico')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="id_tipo_servicio">Tipo de Servicio</label>
                        <select name="id_tipo_servicio" class="form-control @error('id_tipo_servicio') is-invalid @enderror">
                            <option value="">Seleccione tipo de servicio</option>
                            @foreach($tipos_servicio as $tipo)
                                <option value="{{ $tipo->id_tipo_servicio }}" {{ old('id_tipo_servicio', $servicio->id_tipo_servicio) == $tipo->id_tipo_servicio ? 'selected' : '' }}>
                                    {{ $tipo->nombre }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_tipo_servicio')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- Columna Derecha -->
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label for="fecha_servicio">Fecha de Servicio</label>
                        <input type="date" name="fecha_servicio" class="form-control @error('fecha_servicio') is-invalid @enderror"
                            value="{{ old('fecha_servicio', $servicio->fecha_servicio) }}">
                        @error('fecha_servicio')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                   {{--  <div class="form-group mb-3">
                        <label for="tipo">Reporte</label>
                        <input type="text" name="tipo" id="tipo" class="form-control @error('tipo') is-invalid @enderror"
                            value="{{ old('tipo', $servicio->tipo) }}">
                        @error('tipo')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div> --}}

                    <div class="form-group mb-3">
                        <label for="descripcion">Reporte de Usuario</label>
                        <textarea name="descripcion" id="descripcion" class="form-control @error('descripcion') is-invalid @enderror"
                            rows="3">{{ old('descripcion', $servicio->descripcion) }}</textarea>
                        @error('descripcion')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="detalle_trabajo">Detalle del Trabajo</label>
                        <textarea name="detalle_trabajo" id="detalle_trabajo" class="form-control @error('detalle_trabajo') is-invalid @enderror"
                            rows="3">{{ old('detalle_trabajo', $servicio->detalle_trabajo) }}</textarea>
                        @error('detalle_trabajo')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>



                    <div class="form-group mb-3">
                        <label for="estado">Estado</label>
                        <select name="estado" id="estado" class="form-control @error('estado') is-invalid @enderror">
{{--                             <option value="Pendiente" {{ old('estado', default: $servicio->estado) == 'Pendiente' ? 'selected' : '' }}>Pendiente</option>
 --}}                            <option value="En Proceso" {{ old('estado', $servicio->estado) == 'En proceso' ? 'selected' : '' }}>En Proceso</option>
                            <option value="Completado" {{ old('estado', $servicio->estado) == 'Completado' ? 'selected' : '' }}>Completado</option>
                            <option value="Cancelado" {{ old('estado', $servicio->estado) == 'Cancelado' ? 'selected' : '' }}>Cancelado</option>
                        </select>
                        @error('estado')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>


            <div class="row mt-3">
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Actualizar
                    </button>
                    <a href="{{ route('servicios.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancelar
                    </a>
                </div>
            </div>
        </form>
    </div>
@endsection
