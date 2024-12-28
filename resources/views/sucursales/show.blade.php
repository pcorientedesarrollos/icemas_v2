@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Detalles de la Sucursal</h1>
    <div class="card">
        <div class="card-header">
            {{ $sucursal->nombre }}
        </div>
        <div class="card-body">
            <p><strong>ID:</strong> {{ $sucursal->id_sucursal }}</p>
            <p><strong>Cliente:</strong> {{ $sucursal->nombre }}</p>
            <p><strong>Dirección:</strong> {{ $sucursal->direccion }}</p>
            <p><strong>Teléfono:</strong> {{ $sucursal->telefono }}</p>
            <p><strong>Contacto:</strong> {{ $sucursal->contacto }}</p>
        </div>
        <div class="card-footer">
<!--             <a href="{{ route('sucursales.edit', $sucursal->id_sucursal) }}" class="btn btn-primary">Editar</a>
 -->            <form action="{{ route('sucursales.destroy', $sucursal->id_sucursal) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Eliminar</button>
            </form>
            <a href="{{ route('clientes.show', $sucursal->id_cliente) }}" class="btn btn-secondary">Volver</a>
        </div>
    </div>
</div>
@endsection
