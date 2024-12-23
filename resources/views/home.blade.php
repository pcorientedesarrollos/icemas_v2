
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

                <p>Has iniciado sesión correctamente!</p>
            </div>
        </div>
    </div>
</div>
@endsection