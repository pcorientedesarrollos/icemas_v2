
<!-- // resources/views/home.blade.php
 -->@extends('layouts.app')

 @section('main-content')
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Bienvenido</h3>
            </div>
            <div class="card-body">
                @if (session('status'))
                    <div class="alert alert-success" role="alert">
                        {{ session('status') }}
                    </div>
                @endif

                <div class="container">
                    <div class="card-header">
                        <h3 class="card-title">SERVICIOS</h3>
                    </div>
                    <div class="row mb-4">
                        <!-- Card Servicios Pendientes -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <a href="{{ route('servicios.pendientes') }}" class="text-decoration-none">
                            <div class="card border-left-warning shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                                Pendientes</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                {{ $servicios->where('estado', 'Pendiente')->count() }}
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-clock fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            </a>
                        </div>

                         <!-- Card Servicios En Proceso -->
                         <div class="col-xl-3 col-md-6 mb-4">
                            <a href="{{ route('servicios.en-proceso') }}" class="text-decoration-none">
                            <div class="card border-left-info shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                                En Proceso</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                {{ $servicios->where('estado', 'En proceso')->count() }}
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-tools fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                        </div>

                        <!-- Card Servicios Completados -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <a href="{{ route('servicios.completados') }}" class="text-decoration-none">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Completados</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                {{ $servicios->where('estado', 'Completado')->count() }}
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            </a>
                        </div>

                        <!-- Card Servicios Cancelados -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <a href="{{ route('servicios.cancelados') }}" class="text-decoration-none">
                            <div class="card border-left-danger shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                                Cancelados</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                {{ $servicios->where('estado', 'Cancelado')->count() }}
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-ban fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        </a>
                    </div>

                    <!-- Tabla existente de servicios -->

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
