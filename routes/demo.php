<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Demo Routes
|--------------------------------------------------------------------------
|
| Rutas de demostración para componentes Tailwind + Alpine.js
|
*/

Route::middleware('auth')->group(function () {
    // Vista de demostración de todos los componentes
    Route::get('/demo/components', function () {
        return view('demo.components');
    })->name('demo.components');

    // Vista de comparación: Solo Tailwind vs Tailwind+Alpine.js
    Route::get('/demo/comparison', function () {
        return view('demo.comparison');
    })->name('demo.comparison');

    // Dashboard moderno estilo Oaxaca Miel
    Route::get('/demo/dashboard', [\App\Http\Controllers\HomeController::class, 'index'])->name('demo.dashboard');
});
