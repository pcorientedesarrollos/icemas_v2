@extends('layouts.app')

@section('main-content')
<div class="container">
    <h1>Subir Foto para el Servicio: {{ $servicio->nombre }}</h1>

    <form id="photoForm" action="{{ route('fotos_servicio.store', $servicio->id_servicio) }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
            <label for="imagen">Imagen:</label>
            {{-- <input type="file" name="imagen" id="imagen" class="form-control" accept="image/*" capture="environment"> --}}
            <input type="file"
           name="imagen"
           id="imagen"
           class="form-control"
           >
            @error('imagen')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror

        </div>
        <button type="submit" class="btn btn-primary">Subir</button>
    </form>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    $('#photoForm').on('submit', function(e) {
        e.preventDefault();

        let formData = new FormData(this);

        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Éxito',
                        text: response.message,
                        showConfirmButton: false,
                        timer: 1500
                    }).then(function() {
                        window.location.href = response.redirect;
                    });
                }
            },
            error: function(xhr) {
                console.error('Error:', xhr);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: xhr.responseJSON?.message || 'Error al subir la foto'
                });
            }
        });
    });
});
</script>
@endpush
@endsection
