@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Sucursal</h1>
    <form action="{{ route('sucursales.update', $sucursal->id_sucursal) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="nombre">Nombre</label>
            <input type="text" class="form-control" id="nombre" name="nombre" value="{{ $sucursal->nombre }}" required>
        </div>

        <div class="form-group">
            <label for="direccion">Direccion</label>
            <input type="text" class="form-control" id="direccion" name="direccion" value="{{ $sucursal->direccion }}" required>
        </div>

        <div class="form-group">
            <label for="telefono">Telefono</label>
            <input type="text" class="form-control" id="telefono" name="telefono" value="{{ $sucursal->telefono }}" required>
        </div>

        <div class="form-group">
            <label for="id_cliente">Cliente</label>
            <select class="form-control" id="id_cliente" name="id_cliente" required>
                @foreach($clientes as $cliente)
                    <option value="{{ $cliente->id_cliente }}" {{ $sucursal->id_cliente == $cliente->id_cliente ? 'selected' : '' }}>
                        {{ $cliente->nombre }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('sucursales.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection