@extends('layouts.app')

 @section('main-content')


<h1>{{ $tipoServicio->nombre }}</h1>
<p>Descripción: {{ $tipoServicio->descripcion }}</p>
<a href="{{ route('tipos-servicio.edit', $tipoServicio->id_tipo) }}" class="btn btn-warning">Editar</a>
<form action="{{ route('tipos-servicio.destroy', $tipoServicio->id_tipo) }}" method="POST" style="display:inline;">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-danger">Eliminar</button>
</form>

 
 @endsection