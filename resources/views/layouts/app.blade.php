<!-- // resources/views/layouts/app.blade.php
 -->@extends('adminlte::page')

@section('title', 'ICEMAS')

@section('content_header')
    {{-- <h1>ICEMAS</h1> --}}
@stop

@section('content')
    <div class="container-fluid">
        @yield('main-content')
    </div>
@stop

@section('css')
<meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="stylesheet" href="/css/admin_custom.css">
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
@stop

@section('js')
{{-- Usamos mensages toast --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Posicionamos el mensaje toast
    @if(Session::has('toast_success'))
        Swal.fire({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            icon: 'success',
            title: '{{ Session::get("toast_success") }}'
        });
    @endif

    @if(Session::has('toast_error'))
        Swal.fire({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            icon: 'error',
            title: '{{ Session::get("toast_error") }}'
        });
    @endif
</script>
@stop
