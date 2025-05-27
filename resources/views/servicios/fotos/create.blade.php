@extends('layouts.app')

@section('main-content')
<div class="container">
    <h1>Subir Foto para el Servicio: {{ $servicio->nombre }}</h1>

    <form action="{{ route('fotos_servicio.store', $servicio->id_servicio) }}" method="POST" enctype="multipart/form-data" id="photoForm">
        @csrf
        <div class="form-group">
            <label for="imagen">Imagen:</label>
            <input type="file" name="imagen" id="imagen" class="form-control">
            <input type="hidden" name="imagen_base64" id="imagen_base64">
            @error('imagen')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>
        <button type="submit" class="btn btn-primary">Subir</button>
    </form> 
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const inputFile = document.getElementById('imagen');
    const formPhoto = document.getElementById('photoForm');
    const inputHidden = document.getElementById('imagen_base64');

    inputFile.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file && file.type.match('image.*')) {
            const reader = new FileReader();

            reader.onload = function(e) {
                // Guardar la imagen en base64 en el input hidden
                inputHidden.value = e.target.result;
            }

            reader.readAsDataURL(file);
        }
    });

    formPhoto.addEventListener('submit', function(e) {
        e.preventDefault();

        // Crear FormData con la imagen
        const formData = new FormData(this);

        // Si tenemos una imagen en base64, la agregamos
        if (inputHidden.value) {
            formData.append('imagen_base64', inputHidden.value);
        }

        // Enviar formulario via AJAX
        fetch(formPhoto.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Éxito',
                    text: 'Foto subida correctamente'
                }).then(() => {
                    window.location.reload();
                });
            } else {
                throw new Error(data.message || 'Error al subir la foto');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: error.message || 'Error al subir la foto'
            });
        });
    });
});
</script>
@endpush
@endsection
