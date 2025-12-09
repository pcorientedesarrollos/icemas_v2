
@extends('layouts.app')

@section('content_header')
<h1 class="h3">Capturar Firma del Técnico #{{ $tecnico->id_tecnico }}</h1>
@stop

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Firma Digital - {{ $tecnico->nombre }}</h3>
        </div>
        <div class="card-body">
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
                <a href="{{ route('tecnicos.index') }}" class="btn btn-danger">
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

    @media (max-width: 768px) {
        .signature-wrapper {
            max-width: 100%;
            margin: 0;
        }

        .btn {
            width: 100%;
            margin-bottom: 0.5rem;
        }
    }
</style>
@endpush

@push('js')
<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const canvas = document.getElementById('signaturePad');
    const wrapper = canvas.parentElement;
    let signaturePad;

    function initializeSignaturePad() {
        const rect = wrapper.getBoundingClientRect();
        const dpr = window.devicePixelRatio || 1;
        
        canvas.width = rect.width * dpr;
        canvas.height = rect.height * dpr;
        
        const ctx = canvas.getContext('2d');
        ctx.scale(dpr, dpr);
        
        canvas.style.width = `${rect.width}px`;
        canvas.style.height = `${rect.height}px`;

        signaturePad = new SignaturePad(canvas, {
            backgroundColor: 'rgb(255, 255, 255)',
            penColor: 'rgb(0, 0, 0)',
            minWidth: 1,
            maxWidth: 2.5,
            throttle: 16,
            velocityFilterWeight: 0.7
        });
    }

    initializeSignaturePad();

    let resizeTimeout;
    window.addEventListener('resize', function() {
        clearTimeout(resizeTimeout);
        resizeTimeout = setTimeout(initializeSignaturePad, 200);
    });

    window.addEventListener('orientationchange', function() {
        setTimeout(initializeSignaturePad, 200);
    });

    document.getElementById('clearSignature').addEventListener('click', function() {
        signaturePad.clear();
    });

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
        
        Swal.fire({
            title: 'Guardando firma...',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        fetch('{{ route("tecnicos.saveSignature", $tecnico->id_tecnico) }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ signature: data })
        })
        .then(response => {
            if (!response.ok) throw new Error('Error en la respuesta del servidor');
            return response.json();
        })
        .then(data => {
            if (data.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Éxito',
                    text: data.message
                }).then(() => {
                    window.location.href = '{{ route("tecnicos.index") }}';
                });
            } else {
                throw new Error(data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Error al guardar la firma: ' + error.message
            });
        });
    });
});
</script>
@endpush
