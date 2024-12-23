@extends('layouts.app')

@section('content')

    <div class="container">
        <h1>Agregar Sucursal</h1>
        <form action="{{ route('sucursales.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="id_cliente">Cliente ID</label>
                <input type="hidden" name="id_cliente" id="id_cliente" class="form-control" value="{{ $clienteId }}" readonly>
            </div>
            <div class="form-group">
                <label for="nombre">Nombre</label>
                <input type="text" name="nombre" id="nombre" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="direccion">Direccion</label>
                <input type="text" name="direccion" id="direccion" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="telefono">Telefono</label>
                <input type="text" name="telefono" id="telefono" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="nombre">Nombre del Contacto</label>
                <input type="text" name="contacto" id="contacto" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">Guardar</button>
        </form>
        <a href="{{ route('clientes.index') }}" class="btn btn-secondary">Back to List</a>

    </div>


 @endsection