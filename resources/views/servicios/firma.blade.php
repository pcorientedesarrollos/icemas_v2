@extends('layouts.app')

@section('content_header')
<h1 class="h3">Capturar Firma para el Servicio #{{ $servicio->id_servicio }}</h1>
@stop

@section('content')
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Firma Digital</h3>
        </div>
        <div class="card-body">
            <!-- Contenedor responsive -->
            <div class="signature-wrapper">
                <canvas id="signaturePad"></canvas>
            </div>
            <div class="text-center mt-3">
                <button id="clearSignature" class="btn btn-secondary mb-2 mb-md-0">
                    <i class="fas fa-eraser"></i> Limpiar
                </button>
                <button id="saveSignature" class="btn btn-primary mb-2 mb-md-0">
                    <i class="fas fa-save"></i> Guardar
                </button>
                <a href="{{ route('servicios.index') }}" class="btn btn-danger">
                    <i class="fas fa-times"></i> Cancelar
                </a>
            </div>
        </div>
    </div>
</div>
@stop

@push('css')
<style>
    .signature-wrapper {
        position: relative;
        width: 100%;
        max-width: 800px;
        margin: 0 auto;
        border: 2px solid #dee2e6;
        border-radius: 4px;
        background-color: #fff;
    }

    /* Mantener proporción 3:2 */
    .signature-wrapper::before {
        content: "";
        display: block;
        padding-top: 66.66%;
    }

    #signaturePad {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        touch-action: none;
    }

    /* Estilos responsivos para móviles */
    @media (max-width: 768px) {
        .signature-wrapper {
            max-width: 100%;
            margin: 0;
        }

        .signature-wrapper::before {
            padding-top: 75%; /* Proporción 4:3 para móviles */
        }

        .btn {
            width: 100%;
            margin-bottom: 0.5rem;
        }
    }

    /* Prevenir zoom en iOS */
    @media screen and (-webkit-min-device-pixel-ratio:0) {
        select,
        textarea,
        input,
        canvas {
            font-size: 16px;
        }
    }
</style>
@endpush

@push('js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const canvas = document.getElementById('signaturePad');
    const wrapper = canvas.parentElement;
    let signaturePad;

    function initializeSignaturePad() {
        // Obtener el tamaño actual del contenedor
        const rect = wrapper.getBoundingClientRect();
        const dpr = window.devicePixelRatio || 1;
        
        // Establecer dimensiones del canvas
        canvas.width = rect.width * dpr;
        canvas.height = rect.height * dpr;
        
        // Escalar el contexto
        const ctx = canvas.getContext('2d');
        ctx.scale(dpr, dpr);
        
        // Establecer CSS size
        canvas.style.width = `${rect.width}px`;
        canvas.style.height = `${rect.height}px`;

        // Inicializar SignaturePad
        signaturePad = new SignaturePad(canvas, {
            backgroundColor: 'rgb(255, 255, 255)',
            penColor: 'rgb(0, 0, 0)',
            minWidth: 1,
            maxWidth: 2.5,
            throttle: 16, // Aumentar performance en dispositivos móviles
            velocityFilterWeight: 0.7
        });
    }

    // Inicializar
    initializeSignaturePad();

    // Redimensionar cuando cambie el tamaño de la ventana
    let resizeTimeout;
    window.addEventListener('resize', function() {
        clearTimeout(resizeTimeout);
        resizeTimeout = setTimeout(initializeSignaturePad, 200);
    });

    // Manejar cambios de orientación en móviles
    window.addEventListener('orientationchange', function() {
        setTimeout(initializeSignaturePad, 200);
    });

    // Clear button
    document.getElementById('clearSignature').addEventListener('click', function() {
        signaturePad.clear();
    });

    // Save button
    document.getElementById('saveSignature').addEventListener('click', function() {
        if (signaturePad.isEmpty()) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Por favor, ingrese una firma'
            });
            return;
        }
        

        const data = signaturePad.toDataURL('image/png');
        
        fetch('{{ route("servicios.saveSignature", $servicio->id_servicio) }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ signature: data })
        })
        .then(response => response.json())
        .then(data => {
            Swal.fire({
                icon: 'success',
                title: 'Éxito',
                text: 'Firma guardada correctamente'
            }).then(() => {
                window.location.href = '{{ route("servicios.index") }}';
            });
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Error al guardar la firma'
            });
        });
    });
});
</script>
@endpush
