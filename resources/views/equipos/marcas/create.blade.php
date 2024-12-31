
@extends('layouts.app')

@section('main-content')

<div class="container">
    <h1>Agregar Marca</h1>
    <div class="card">
        <div class="card-body">
            <form action="{{ route('marcas.store') }}" method="POST" id="marcaForm">
                @csrf

                <div class="form-group mb-3">
                    <label for="nombre">Nombre</label>
                    <input type="text" name="nombre" id="nombre"
                           class="form-control @error('nombre') is-invalid @enderror"
                           value="{{ old('nombre') }}" required>
                    <div id="nombreFeedback" class="invalid-feedback"></div>
                    @error('nombre')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label for="descripcion">Descripción</label>
                    <textarea name="descripcion" id="descripcion"
                              class="form-control @error('descripcion') is-invalid @enderror"
                              required>{{ old('descripcion') }}</textarea>
                    @error('descripcion')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary" id="submitButton">Agregar</button>
                <a href="{{ route('marcas.index') }}" class="btn btn-secondary">Regresar</a>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const nombreInput = document.getElementById('nombre');
    const nombreFeedback = document.getElementById('nombreFeedback');
    const submitButton = document.getElementById('submitButton');

    // Verificar si el nombre ya existe
    nombreInput.addEventListener('blur', function() {
        const nombre = nombreInput.value;
        if (nombre) {
            fetch(`/marcas/check-nombre?nombre=${nombre}`)
                .then(response => response.json())
                .then(data => {
                    if (data.exists) {
                        nombreInput.classList.add('is-invalid');
                        nombreFeedback.textContent = 'El nombre de la marca ya existe.';
                        submitButton.disabled = true;
                    } else {
                        nombreInput.classList.remove('is-invalid');
                        nombreFeedback.textContent = '';
                        submitButton.disabled = false;
                    }
                });
        }
    });
});
</script>

@endsection