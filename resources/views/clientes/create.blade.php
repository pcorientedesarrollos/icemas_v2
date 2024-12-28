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
            <button type="submit" class="btn btn-primary">Agregar</button>
        </form>
        <a href="{{ route('clientes.index') }}" class="btn btn-secondary">Regresar</a>
    </div>

    @push('scripts')
<script>
$(document).ready(function() {
    let timeoutId;
    $('#nombre').keyup(function() {
        clearTimeout(timeoutId);
        const nombre = $(this).val();

        timeoutId = setTimeout(function() {
            if (nombre.length > 2) {
                $.ajax({
                    url: "{{ route('clientes.check') }}",
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        nombre: nombre
                    },
                    success: function(response) {
                        if (response.exists) {
                            $('#nombre').addClass('is-invalid');
                            $('#nombreFeedback').text('Este nombre ya existe en la base de datos').show();
                            $('button[type="submit"]').prop('disabled', true);
                        } else {
                            $('#nombre').removeClass('is-invalid').addClass('is-valid');
                            $('#nombreFeedback').hide();
                            $('button[type="submit"]').prop('disabled', false);
                        }
                    }
                });
            }
        }, 500);
    });
});
</script>
@endpush

 @endsection
