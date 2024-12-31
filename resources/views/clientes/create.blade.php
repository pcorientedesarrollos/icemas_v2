@extends('layouts.app')

@section('main-content')
<meta name="csrf-token" content="{{ csrf_token() }}">
<div class="container">
    <h1>Nuevo Cliente</h1>
    <form action="{{ route('clientes.store') }}" method="POST" id="clienteForm">
        @csrf
        <div class="form-group">
            <label for="nombre">Nombre</label>
            <input type="text" name="nombre" id="nombre" class="form-control" required>
            <div id="nombreFeedback" class="invalid-feedback"></div>
        </div>
        <div class="form-group">
            <label for="empresa">Empresa</label>
            <input type="text" name="empresa" id="empresa" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="telefono">Telefono</label>
            <input type="text" name="telefono" id="telefono" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Agregar</button>
        <a href="{{ route('clientes.index') }}" class="btn btn-secondary">Regresar</a>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
    const nombreInput = document.getElementById('nombre');
    const empresaInput = document.getElementById('empresa');
    const telefonoInput = document.getElementById('telefono');
    const nombreFeedback = document.getElementById('nombreFeedback');

    // Convertir a mayúsculas
    nombreInput.addEventListener('input', function() {
        nombreInput.value = nombreInput.value.toUpperCase();
    });

    empresaInput.addEventListener('input', function() {
        empresaInput.value = empresaInput.value.toUpperCase();
    });

    telefonoInput.addEventListener('input', function() {
        telefonoInput.value = telefonoInput.value.toUpperCase();
    });

    // Verificar si el nombre ya existe
    nombreInput.addEventListener('blur', async function() {
        const nombre = nombreInput.value.trim();
        
        if (nombre) {
            console.log('Iniciando verificación para:', nombre);
            try {
                const url = `/clientes/check-nombre?nombre=${encodeURIComponent(nombre)}`;
                console.log('URL de la petición:', url);

                const response = await fetch(url, {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                console.log('Status de la respuesta:', response.status);
                
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }

                const data = await response.json();
                console.log('Datos recibidos:', data);

                if (data.exists) {
                    nombreInput.classList.add('is-invalid');
                    nombreFeedback.textContent = 'El nombre del cliente ya existe.';
                } else {
                    nombreInput.classList.remove('is-invalid');
                    nombreFeedback.textContent = '';
                }
            } catch (error) {
                console.error('Error completo:', error);
                nombreFeedback.textContent = 'Error al verificar el nombre';
                nombreInput.classList.add('is-invalid');
            }
        }
    });
});
</script>

@endsection