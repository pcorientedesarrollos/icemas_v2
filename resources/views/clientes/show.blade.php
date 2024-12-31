@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Detalles del Cliente</h1>
    <div class="card mb-4">
        <div class="card-header">
            {{ $cliente->nombre }}
        </div>
        <div class="card-body">
            <p><strong>ID:</strong> {{ $cliente->id_cliente }}</p>
            <p><strong>Empresa:</strong> {{ $cliente->empresa }}</p>
            <p><strong>Teléfono:</strong> {{ $cliente->telefono }}</p>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3>Sucursales
                <a href="{{ route('clientes.sucursales.create', $cliente->id_cliente) }}" class="btn btn-primary float-right">
                    <i class="fas fa-plus"></i> Nueva Sucursal
                </a>
            </h3>
        </div>
        <div class="card-body">
            @if($cliente->sucursales->count() > 0)
                <table class="table">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Dirección</th>
                            <th>Teléfono</th>
                            <th>Contacto</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($cliente->sucursales as $sucursal)
                            <tr>
                                <td>{{ $sucursal->nombre }}</td>
                                <td>{{ $sucursal->direccion }}</td>
                                <td>{{ $sucursal->telefono }}</td>
                                <td>{{ $sucursal->contacto }}</td>
                                <td>
                                    <div class="btn-group">
                                        <a href="{{ route('sucursales.show', $sucursal->id_sucursal) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('sucursales.edit', $sucursal->id_sucursal) }}" class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="{{ route('sucursales.servicios', $sucursal->id_sucursal) }}" 
                                        class="btn btn-sm btn-success"><i class="fa-solid fa-screwdriver-wrench"></i></a>

                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-muted">Este cliente no tiene sucursales registradas.</p>
            @endif
        </div>
    </div>

    <div class="mt-3">
        <a href="{{ route('clientes.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Volver
        </a>
    </div>
</div>
@endsection
