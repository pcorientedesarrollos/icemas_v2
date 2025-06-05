@extends('layouts.app')

@section('main-content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Generar Reporte de Servicios por Cliente</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('reportes.servicios-por-cliente') }}" method="GET" class="mb-4">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="cliente_id">Seleccione un Cliente:</label>
                                    <select name="cliente_id" id="cliente_id" class="form-control" required>
                                        <option value="">Seleccione...</option>
                                        @foreach($clientes as $cliente)
                                            <option value="{{ $cliente->id_cliente }}">
                                                {{ $cliente->nombre }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-file-pdf"></i> Generar Reporte
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
