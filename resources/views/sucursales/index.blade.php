@extends('layouts.app')

 @section('main-content')


    <div class="container">
        <h1>Lista de Sucursales</h1>
<!--         <a href="{{ route('sucursales.create') }}" class="btn btn-primary">Agregar Nueva Sucursal</a>
 -->        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Cliente</th>
                    <th>Nombre</th>
                    <th>Dirección</th>
                    <th>Teléfono</th>
                    <th>Contacto</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sucursales as $sucursal)
                    <tr>
                        <td>{{ $sucursal->id_sucursal }}</td>
                        <td>{{ $sucursal->nombre }}</td>
                        <td>{{ $sucursal->nombre }}</td>
                        <td>{{ $sucursal->direccion }}</td>
                        <td>{{ $sucursal->telefono }}</td>
                        <td>{{ $sucursal->contacto }}</td>
                        <td>
                            <a href="{{ route('sucursales.show', $sucursal->id_sucursal) }}" class="btn btn-info">Ver</a>
                            <a href="{{ route('sucursales.edit', $sucursal->id_sucursal) }}" class="btn btn-warning">Editar</a>
                            <a href="{{ route('sucursales.servicios', $sucursal->id_sucursal) }}" class="btn btn-info">Ver Servicios</a>
                            
                            <form action="{{ route('sucursales.destroy', $sucursal->id_sucursal) }}" method="POST" style="display:inline;">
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