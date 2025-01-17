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
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap4.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap4.min.js"></script>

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
@push('scripts')
<script>
$(document).ready(function() {
    $('#datatable').DataTable({
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.11.5/i18n/Spanish.json"
        }
    });
});
</script>
@endpush
@stop
