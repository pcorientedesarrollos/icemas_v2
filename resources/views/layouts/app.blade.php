@extends('adminlte::page')

@section('title', 'ICEMAS')

@section('content_header')
@stop

@section('content')
    <div class="container-fluid">
        @yield('main-content')
    </div>
@stop

@section('css')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    {{-- Tailwind CSS --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{-- jQuery UI CSS compatible con AdminLTE --}}
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    {{-- SweetAlert2 Theme --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@sweetalert2/theme-bootstrap-4@5/bootstrap-4.min.css">
@stop

@section('js')
    {{-- jQuery UI (compatible con AdminLTE) --}}
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>

    {{-- SweetAlert2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js"></script>

    {{-- Configuración global de AJAX --}}
    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
    </script>

    {{-- Toast Messages --}}
    <script>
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

    {{-- SignaturePad JS --}}
    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>

    @stack('scripts')
@stop
