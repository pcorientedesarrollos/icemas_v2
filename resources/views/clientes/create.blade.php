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
        <a href="{{ route('clientes.index') }}" class="btn btn-secondary">Regresar</a>
    </form>
</div>
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script type="text/javascript">


        $('#nombre').on('input', function() {
            clearTimeout(timeoutId);
            const nombre = $(this).val();

            if(nombre.length > 2) {
                timeoutId = setTimeout(function() {
                    $.ajax({
                        url: "{{ route('clientes.check') }}",
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            nombre: nombre
                        },
                        success: function(response) {
                            if(response.exists) {
                                $('#nombre')
                                    .removeClass('is-valid')
                                    .addClass('is-invalid');
                                $('#nombreFeedback')
                                    .text('Este nombre ya existe')
                                    .show();
                                $('button[type="submit"]').prop('disabled', true);
                            } else {
                                $('#nombre')
                                    .removeClass('is-invalid')
                                    .addClass('is-valid');
                                $('#nombreFeedback').hide();
                                $('button[type="submit"]').prop('disabled', false);
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error('Error en la validación:', error);
                        }
                    });
                }, 500);
            }
        });
    
</script>
@endsection
