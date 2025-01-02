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
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
@stop

@section('js')
    
@stop
