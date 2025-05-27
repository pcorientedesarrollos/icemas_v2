@extends('layouts.app')

@section('main-content')
<div class="container">
    <h1>Subir Foto para el Servicio: {{ $servicio->nombre }}</h1>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Subir Imagen</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('fotos_servicio.store', $servicio->id_servicio) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label for="imagen">Imagen:</label>
                            <input type="file" name="imagen" id="imagen" class="form-control" accept="image/*" capture>
                            @error('imagen')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-primary">Subir</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Tomar Foto (En Pruebas No utilizar)</h5>
                </div>
                <div class="card-body">
                    <div class="text-center">
                        <video id="video" width="320" height="240" style="display: none;"></video>
                        <canvas id="canvas" width="320" height="240" style="display: none;"></canvas>
                        <img id="photo" src="" alt="Foto capturada" style="max-width: 100%; display: none;">
                        <input type="hidden" name="foto_capturada" id="foto_capturada">
                    </div>
                    <div class="btn-group mt-3 w-100">
                        <button id="startCamera" class="btn btn-info">
                            <i class="fas fa-camera"></i> Iniciar Cámara
                        </button>
                        <button id="takePhoto" class="btn btn-success" style="display: none;">
                            <i class="fas fa-camera-retro"></i> Capturar
                        </button>
                        <button id="retakePhoto" class="btn btn-warning" style="display: none;">
                            <i class="fas fa-redo"></i> Volver a Tomar
                        </button>
                        <button id="uploadCaptured" class="btn btn-primary" style="display: none;">
                            <i class="fas fa-upload"></i> Subir Foto
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Verificación de seguridad inicial
    async function checkCameraPermissions() {
        try {
            const result = await navigator.permissions.query({name:'camera'});
            console.log('Estado de permisos de cámara:', result.state);
            return result.state === 'granted';
        } catch (e) {
            console.error('Error al verificar permisos:', e);
            return false;
        }
    }

    // Verificar dispositivos disponibles
    async function checkAvailableDevices() {
        try {
            const devices = await navigator.mediaDevices.enumerateDevices();
            const videoDevices = devices.filter(device => device.kind === 'videoinput');
            console.log('Cámaras disponibles:', videoDevices.length);
            return videoDevices.length > 0;
        } catch (e) {
            console.error('Error al enumerar dispositivos:', e);
            return false;
        }
    }

    // Inicialización segura
    async function safeInit() {
        const hasPermissions = await checkCameraPermissions();
        const hasDevices = await checkAvailableDevices();

        if (!hasDevices) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'No se detectaron cámaras en el dispositivo'
            });
            return false;
        }

        if (!hasPermissions) {
            Swal.fire({
                icon: 'warning',
                title: 'Permisos necesarios',
                text: 'Se requiere acceso a la cámara para esta función'
            });
        }

        return true;
    }

    // Event listener para el botón de inicio
    document.getElementById('startCamera').addEventListener('click', async function(e) {
        e.preventDefault();
        if (await safeInit()) {
            initCamera();
        }
    });

    // ... resto del código existente ...
});
</script>
@endpush
@endsection
