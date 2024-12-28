@extends('layouts.app')

 @section('main-content')

 <div class="container">
    <div class="row justify-content-center mt-5">
        <div class="col-md-8">
            <div class="card bg-warning shadow-lg border-0 rounded-lg">
                <div class="card-body text-center p-5">
                    <div class="mb-4">
                        <i class="fas fa-tools fa-5x fa-spin text-dark"></i>
                    </div>
                    <h1 class="display-4 font-weight-bold text-dark mb-4">
                        <i class="fas fa-exclamation-triangle"></i>
                        PÁGINA EN MANTENIMIENTO
                    </h1>
                    <p class="lead text-dark mb-4">
                        Estamos trabajando para mejorar nuestros servicios.
                        Por favor, vuelva más tarde.
                    </p>
                    <a href="{{ route('home') }}" class="btn btn-dark btn-lg">
                        <i class="fas fa-home"></i> Volver al Inicio
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
 @endsection
