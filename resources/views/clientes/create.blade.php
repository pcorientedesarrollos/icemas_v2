
@extends('layouts.app')

@section('main-content')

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
        <button type="submit" class="btn btn-primary" id="submitButton">Agregar</button>
        <a href="{{ route('clientes.index') }}" class="btn btn-secondary">Regresar</a>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const nombreInput = document.getElementById('nombre');
    const nombreFeedback = document.getElementById('nombreFeedback');
    const submitButton = document.getElementById('submitButton');

    // Convertir a mayúsculas
    nombreInput.addEventListener('input', function() {
        nombreInput.value = nombreInput.value.toUpperCase();
    });

    // Verificar si el nombre ya existe
    nombreInput.addEventListener('blur', async function() {
        const nombre = nombreInput.value;
        if (nombre) {
            try {
                const response = await fetch(`/clientes/check-nombre?nombre=${nombre}`);
                console.log('Status de la respuesta:', response.status);

                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }

                const data = await response.json();
                console.log('Datos recibidos:', data);

                if (data.exists) {
                    nombreInput.classList.add('is-invalid');
                    nombreFeedback.textContent = 'El nombre del cliente ya existe.';
                    submitButton.disabled = true;
                } else {
                    nombreInput.classList.remove('is-invalid');
                    nombreFeedback.textContent = '';
                    submitButton.disabled = false;
                }
            } catch (error) {
                console.error('Error completo:', error);
                nombreFeedback.textContent = 'Error al verificar el nombre';
                submitButton.disabled = true;
            }
        }
    });
});
</script>

@endsection