@extends('layouts.app')

 @section('main-content')


@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('servicios.store') }}" method="POST">
            @csrf

            <div class="row">
                <div class="col-md-8">
                <div class="form-group">
                        <label for="folio">Folio:</label>
                        <input type="text" name="folio" class="form-control @error('folio') is-invalid @enderror">
                        @error('folio')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="id_cliente">Cliente</label>
                        <select name="id_cliente" id="id_cliente" class="form-control @error('id_cliente') is-invalid @enderror">
                            <option value="">Seleccione un cliente</option>
                            @foreach($clientes as $cliente)
                                <option value="{{ $cliente->id_cliente }}">{{ $cliente->nombre }}</option>

                            @endforeach
                        </select>
                        @error('id_cliente')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="id_sucursal" class="col-form-label"><strong>Sucursal</strong></label>
                        <select name="id_sucursal" id="id_sucursal" class="form-control">

                        </select>
                    </div>
                    <div class="form-group">

                        <label for="id_equipo" class="col-form-label"><strong>Equipo</strong></label>
                        <select name="id_equipo" id="id_equipo" class="form-control">

                        </select>
                    </div>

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

                    <div class="form-group">
                     <label for="fecha_servicio">Fecha de Servicio</label>
                         <input type="date" name="fecha_servicio" class="form-control @error('fecha_servicio') is-invalid @enderror" value="{{ date('Y-m-d') }}">
                             @error('fecha_servicio')
                              <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                    </div>

                   {{--  <div class="form-group">
                        <label for="tipo">Reporte</label>
                        <input type="text" name="tipo" class="form-control @error('tipo') is-invalid @enderror">
                        @error('tipo')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div> --}}
                    <input type="hidden" name="tipo" value="null">


                    <div class="form-group">
                        <label for="descripcion">Descripción</label>
                        <textarea name="descripcion" class="form-control @error('descripcion') is-invalid @enderror" rows="3"></textarea>
                        @error('descripcion')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="detalle_trabajo">Detalle del Trabajo</label>
                        <textarea name="detalle_trabajo" class="form-control @error('detalle_trabajo') is-invalid @enderror" rows="3"></textarea>
                        @error('detalle_trabajo')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>


                    <div class="form-group">
                        <label for="estado">Estado</label>
                        <select name="estado" class="form-control @error('estado') is-invalid @enderror">
{{--                             <option value="Pendiente">Pendiente</option>
 --}}                            <option value="En Proceso">En Proceso</option>
                            <option value="Completado">Completado</option>
                            <option value="Cancelado">Cancelado</option>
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

<script src="{{ asset('js/sucursales.js') }}" defer></script>

@stop


 @endsection
