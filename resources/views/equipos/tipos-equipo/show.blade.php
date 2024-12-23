@extends('layouts.app')

 @section('main-content')


<h1>{{ $tipoEquipo->nombre }}</h1>
<p>Descripción: {{ $tipoEquipo->descripcion }}</p>
<a href="{{ route('tipos-equipo.edit', $tipoEquipo->id_tipo) }}" class="btn btn-warning">Editar</a>
<form action="{{ route('tipos-equipo.destroy', $tipoEquipo->id_tipo) }}" method="POST" style="display:inline;">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-danger">Eliminar</button>
</form>

 
 @endsection