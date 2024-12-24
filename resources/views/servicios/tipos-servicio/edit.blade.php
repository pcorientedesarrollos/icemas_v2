@extends('layouts.app')

 @section('main-content')


<h1>Editar Tipo de Servicio</h1>
<form action="{{ route('tipos-servicio.update', $tipoServicio->id_tipo) }}" method="POST">
    @csrf
    @method('PUT')
    <label for="nombre">Nombre:</label>
    <input type="text" name="nombre" id="nombre" class="form-control" value="{{ $tipoServicio->nombre }}">
    <label for="descripcion">Descripción:</label>
    <textarea name="descripcion" id="descripcion" class="form-control">{{ $tipoServicio->descripcion }}</textarea>
    <button type="submit" class="btn btn-primary">Actualizar</button>
</form>

 
 @endsection