@extends('layouts.app')

 @section('main-content')

 <h1>{{ $equipo->nombre }}</h1>
    <p>Marca: {{ $equipo->marca->nombre }}</p>
    <p>Tipo: {{ $equipo->tipoEquipo->nombre }}</p>
    <p>Modelo: {{ $equipo->modelo }}</p>
    <p>Descripción: {{ $equipo->descripcion }}</p>
    <p>Cliente: {{ $equipo->cliente->nombre }}</p>
    <p>Cliente: {{ $equipo->sucursal ->nombre  }}</p>
    {{-- <a href="{{ route('equipos.edit', $equipo->id_equipo) }}">Editar</a>
    <form action="{{ route('equipos.destroy', $equipo->id_equipo) }}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit">Eliminar</button>
    </form> --}}

 @endsection
