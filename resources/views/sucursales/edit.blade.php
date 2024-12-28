@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Editar Sucursal</h1>
    <form action="{{ route('sucursales.update', $sucursale->id_sucursal) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="nombre">Nombre</label>
            <input type="text" class="form-control" id="nombre" name="nombre" value="{{ $sucursale->nombre }}" required>
        </div>

        <div class="form-group">
            <label for="direccion">Direccion</label>
            <input type="text" class="form-control" id="direccion" name="direccion" value="{{ $sucursale->direccion }}" required>
        </div>

        <div class="form-group">
            <label for="telefono">Telefono</label>
            <input type="text" class="form-control" id="telefono" name="telefono" value="{{ $sucursale->telefono }}" required>
        </div>

        <div class="form-group">
            <label for="id_cliente">Cliente</label>
            <select class="form-control" id="id_cliente" name="id_cliente" required>
                @foreach($clientes as $cliente)
                    <option value="{{ $cliente->id_cliente }}" {{ $sucursale->id_cliente == $cliente->id_cliente ? 'selected' : '' }}>
                        {{ $cliente->nombre }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="{{ route('clientes.show', $sucursale->id_cliente) }}" class="btn btn-secondary">
        <i class="fas fa-times"></i> Cancelar
</a>
    </form>
</div>
@endsection
