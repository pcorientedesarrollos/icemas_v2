@extends('layouts.app')

 @section('main-content')


<h1>{{ $tipos_equipo->nombre }}</h1>
<p>Descripción: {{ $tipos_equipo->descripcion }}</p>
<a href="{{ route('tipos-equipo.edit', $tipos_equipo->id_tipo) }}" class="btn btn-warning">Editar</a>
<form action="{{ route('tipos-equipo.destroy', $tipos_equipo->id_tipo) }}" method="POST" style="display:inline;">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-danger">Eliminar</button>
</form>


 @endsection
