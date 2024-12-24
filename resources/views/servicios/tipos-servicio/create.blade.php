@extends('layouts.app')

 @section('main-content')


<h1>Crear Tipo de Servicio</h1>
<form action="{{ route('tipos-servicio.store') }}" method="POST">
    @csrf
    <label for="nombre">Nombre:</label>
    <input type="text" name="nombre" id="nombre" class="form-control">
    <label for="descripcion">Descripción:</label>
    <textarea name="descripcion" id="descripcion" class="form-control"></textarea>
    <button type="submit" class="btn btn-primary">Guardar</button>
</form>
 
 @endsection