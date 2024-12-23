@extends('layouts.app')

 @section('main-content')

 <h1>Editar Equipo</h1>
    <form action="{{ route('equipos.update', $equipo->id_equipo) }}" method="POST">
        @csrf
        @method('PUT')
        <label for="nombre">Nombre:</label>
        <input type="text" name="nombre" id="nombre" value="{{ $equipo->nombre }}">
        <label for="id_marca">Marca:</label>
        <select name="id_marca" id="id_marca">
            @foreach ($marcas as $marca)
                <option value="{{ $marca->id_marca }}" {{ $equipo->id_marca == $marca->id_marca ? 'selected' : '' }}>{{ $marca->nombre }}</option>
            @endforeach
        </select>
        <label for="id_tipo">Tipo:</label>
        <select name="id_tipo" id="id_tipo">
            @foreach ($tipos as $tipo)
                <option value="{{ $tipo->id_tipo }}" {{ $equipo->id_tipo == $tipo->id_tipo ? 'selected' : '' }}>{{ $tipo->nombre }}</option>
            @endforeach
        </select>
        <label for="modelo">Modelo:</label>
        <input type="text" name="modelo" id="modelo" value="{{ $equipo->modelo }}">
        <label for="descripcion">Descripción:</label>
        <textarea name="descripcion" id="descripcion">{{ $equipo->descripcion }}</textarea>
        <button type="submit">Actualizar</button>
    </form>
 
 @endsection