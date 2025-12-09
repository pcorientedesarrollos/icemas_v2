@extends('layouts.app')

@section('main-content')

<div class="container">
    <h1>Lista de Equipos En Sucursal</h1>
    <a href="{{ route('equipos-sucursales.create') }}" class="btn btn-success">Agregar Equipo Sucursal</a>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Equipo</th>
                <th>Sucursal</th>
                <th>Número de Serie</th>
                <th>Fecha de Instalación</th>
                <th>Estado</th>
                <th>Notas</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($equiposSucursales as $equipoSucursal)
                <tr>
                    <td>{{ $equipoSucursal->id }}</td>
                    <td>{{ $equipoSucursal->equipo->nombre }}</td>
                    <td>{{ $equipoSucursal->sucursal->nombre }}</td>
                    <td>{{ $equipoSucursal->numero_serie }}</td>
                    <td>{{ $equipoSucursal->fecha_instalacion }}</td>
                    <td>{{ $equipoSucursal->estado }}</td>
                    <td>{{ $equipoSucursal->notas }}</td>
                    <td>
                        <a href="{{ route('equipo-sucursal.show', $equipoSucursal->id) }}" class="btn btn-info">Ver</a>
                        <a href="{{ route('equipo-sucursal.edit', $equipoSucursal->id) }}" class="btn btn-warning">Editar</a>
                        <form action="{{ route('equipo-sucursal.destroy', $equipoSucursal->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection
