@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Cliente Details</h1>
    <div class="card">
        <div class="card-header">
            {{ $cliente->nombre }}
        </div>
        <div class="card-body">
            <p><strong>ID:</strong> {{ $cliente->id_cliente }}</p>
            <p><strong>Empresa:</strong> {{ $cliente->empresa }}</p>
            <p><strong>Teléfono:</strong> {{ $cliente->telefono }}</p>
        </div>
    </div>
    <a href="{{ route('clientes.sucursales', $cliente->id_cliente) }}" class="btn btn-primary">Sucursales</a>
    <a href="{{ route('clientes.sucursales.create', $cliente->id_cliente) }}" class="btn btn-success">Crear Sucursal</a>

</div>
@endsection
 