
@extends('layouts.app')

@section('main-content')

<h1>Detalle del Equipo</h1>
<div class="form-group">
    <label>Nombre:</label>
    <p>{{ $equipo->nombre }}</p>
</div>
<div class="form-group">
    <label>Modelo:</label>
    <p>{{ $equipo->modelo }}</p>
</div>
<div class="form-group">
    <label>Descripción:</label>
    <p>{{ $equipo->descripcion }}</p>
</div>
<div class="form-group">
    <label>Marca:</label>
    <p>{{ $equipo->marca->nombre }}</p>
</div>
<div class="form-group">
    <label>Tipo:</label>
    <p>{{ $equipo->tipoEquipo->nombre }}</p>
</div>
<div class="form-group">
    <label>Cliente:</label>
    <p>{{ $equipo->cliente->nombre }}</p>
</div>
<div class="form-group">
    <label>Sucursal:</label>
    <p>{{ $equipo->sucursal->nombre }}</p>
</div>
<div class="form-group">
    <label>Estado:</label>
    <p>{{ $equipo->estado }}</p>
</div>
<div class="form-group">
    <label>Número de Serie:</label>
    <p>{{ $equipo->serie }}</p>
</div>
<a href="{{ route('equipos.edit', $equipo->id_equipo) }}" class="btn btn-warning">Editar</a>
<form action="{{ route('equipos.destroy', $equipo->id_equipo) }}" method="POST" style="display:inline;">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-danger">Eliminar</button>
</form>

@endsection