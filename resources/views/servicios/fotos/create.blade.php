
@extends('layouts.app')

@section('main-content')

<h1>Subir Foto para el Servicio: {{ $servicio->nombre }}</h1>
<form action="{{ route('fotos_servicio.store', $servicio->id_servicio) }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="form-group">
        <label for="imagen">Imagen:</label>
        <input type="file" name="imagen" id="imagen" class="form-control" required>
        @error('imagen')
            <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>
    <button type="submit" class="btn btn-primary">Subir</button>
</form>

@endsection