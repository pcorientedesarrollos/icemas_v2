@extends('layouts.app')

 @section('main-content')

 <h1>Crear Equipo</h1>
    <form action="{{ route('equipos.store') }}" method="POST">
        @csrf
        <label for="nombre">Nombre:</label>
        <input type="text" name="nombre" id="nombre">
        <label for="id_marca">Marca:</label>
        <select name="id_marca" id="id_marca">
            @foreach ($marcas as $marca)
                <option value="{{ $marca->id_marca }}">{{ $marca->nombre }}</option>
            @endforeach
        </select>
        <label for="id_tipo">Tipo:</label>
        <select name="id_tipo" id="id_tipo">
            @foreach ($tipos as $tipo)
                <option value="{{ $tipo->id_tipo }}">{{ $tipo->nombre }}</option>
            @endforeach
        </select>
        <label for="modelo">Modelo:</label>
        <input type="text" name="modelo" id="modelo">
        <label for="descripcion">Descripción:</label>
        <textarea name="descripcion" id="descripcion"></textarea>
        <button type="submit">Guardar</button>
    </form>
 @endsection