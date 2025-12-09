<?php

use App\Http\Controllers\Equipos\EquipoSucursalController;
use App\Http\Controllers\Servicios\TipoServicioController;
use App\Http\Controllers\Tecnicos\TecnicoController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Clientes\ClienteController;
use App\Http\Controllers\Clientes\SucursalController;
use App\Http\Controllers\Equipos\EquipoController;
use App\Http\Controllers\Equipos\TipoEquipoController;
use App\Http\Controllers\Equipos\MarcaController;
use App\Http\Controllers\Reportes\ReporteController;
use App\Http\Controllers\Servicios\ServicioController;
use App\Http\Controllers\Servicios\FotoServicioController;
use App\Http\Controllers\UserController;

Auth::routes();

Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])
    ->middleware('auth')
    ->name('home');

/* Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
 */
// Cliente routes
Route::get('clientes/{cliente}/branch', action: [ClienteController::class, 'getSucursales'])
->middleware('auth')
->name('clientes.branch');
Route::get('/clientes/check-nombre', [ClienteController::class, 'checkNombre']);
Route::get('/clientes/autocomplete', [ClienteController::class, 'autocomplete'])
->name('clientes.autocomplete');
Route::resource('clientes', ClienteController::class)
->middleware('auth');

// Sucursal routes
Route::get('clientes/{cliente}/sucursales', [SucursalController::class, 'showByCliente'])
->middleware('auth')
->name('clientes.sucursales');
Route::get('clientes/{cliente}/sucursales/create', [SucursalController::class, 'create'])
->middleware('auth')
->name('clientes.sucursales.create');
Route::get('sucursales/{sucursal}/servicios', [SucursalController::class, 'servicios'])
->middleware('auth')
->name('sucursales.servicios');
Route::get('sucursales/{sucursal}/equipos', [SucursalController::class, 'getEquipos'])
->middleware('auth')
->name('sucursales.equipos');
Route::get('sucursales/por-cliente/{id}', [SucursalController::class, 'porCliente'])
->middleware('auth')
->name('sucursales.por-cliente');
Route::resource('sucursales', SucursalController::class)
->middleware('auth');

// Rutas para el modelo Equipo
Route::get('equipos/{equipo}/servicios', [EquipoController::class, 'servicios'])
->middleware('auth')
->name('equipos.servicios');
Route::get('equipos/{equipo}/servicios/create', [ServicioController::class, 'createFromEquipo'])
->middleware('auth')
->name('equipos.servicios.create');
Route::resource('equipos', EquipoController::class)
->middleware('auth');
Route::get('/equipos/{equipo}/servicios/pdf', [App\Http\Controllers\Equipos\EquipoServicioController::class, 'generarPdf'])->name('equipos.servicios.pdf');
Route::prefix('equipos')->group(function () {
    Route::get('/autocomplete/nombre', [EquipoController::class, 'autocompleteNombre'])
    ->name('equipos.autocomplete.nombre');
    Route::get('/autocomplete/marca', [EquipoController::class, 'autocompleteMarca'])
     ->name('equipos.autocomplete.marca');
    Route::get('/autocomplete/tipo', [EquipoController::class, 'autocompleteTipo'])
     ->name('equipos.autocomplete.tipo');
    Route::get('/autocomplete/cliente', [EquipoController::class, 'autocompleteCliente'])
     ->name('equipos.autocomplete.cliente');
    Route::get('/autocomplete/serie', [EquipoController::class, 'autocompleteSerie'])
     ->name('equipos.autocomplete.serie');
    Route::get('/equipos/por-sucursal/{id}', [App\Http\Controllers\Equipos\EquipoController::class, 'porSucursal'])->name('equipos.por-sucursal');
    Route::post('/equipos/store-ajax', [App\Http\Controllers\Equipos\EquipoController::class, 'storeAjax'])->name('equipos.store-ajax');

});

// Rutas para el modelo TipoEquipo
Route::get('tipos-equipo/check-nombre', [TipoEquipoController::class, 'checkNombre'])->name('tipos-equipo.checkNombre');
Route::resource('tipos-equipo', TipoEquipoController::class)
->middleware('auth');

// Rutas para el modelo Marca
Route::post('/marcas', [MarcaController::class, 'store'])
->middleware('auth')
->name('marcas.store');
Route::get('marcas/check-nombre', [MarcaController::class, 'checkNombre'])
->middleware('auth')->name('marcas.checkNombre');
Route::resource('marcas', MarcaController::class)
->middleware('auth');

// Rutas para el modelo FotoServicio
Route::get('servicios/{servicio}/fotos', [FotoServicioController::class, 'index'])
->middleware('auth')
->name('fotos_servicio.index');
Route::get('servicios/{servicio}/fotos/create', [FotoServicioController::class, 'create'])
->middleware('auth')
->name('fotos_servicio.create');
Route::post('servicios/{servicio}/fotos', [FotoServicioController::class, 'store'])
->middleware('auth')
->name('fotos_servicio.store');
Route::delete('fotos_servicio/{foto}', [FotoServicioController::class, 'destroy'])
->middleware('auth')
->name('fotos_servicio.destroy');

// Rutas para el modelo Servicios
Route::get('/servicios/pendientes', [ServicioController::class, 'pendientes'])
->middleware('auth')
->name('servicios.pendientes');
Route::get('/servicios/completados', [ServicioController::class, 'completados'])
->middleware('auth')
->name('servicios.completados');
Route::get('/servicios/cancelados', [ServicioController::class, 'cancelados'])
->middleware('auth')
->name('servicios.cancelados');
Route::get('/servicios/en-proceso', [ServicioController::class, 'enProceso'])
->middleware('auth')
->name('servicios.en-proceso');
Route::get('servicios/{servicio}/pdf', [ServicioController::class, 'generatePDF'])
->middleware('auth')
->name('servicios.pdf');
Route::resource('servicios', ServicioController::class)
->middleware('auth');
Route::get('/servicios/{id}/firma', [ServicioController::class, 'showSignaturePad'])
    ->middleware('auth')
    ->name('servicios.firma');
Route::post('/servicios/{id}/save-signature', [ServicioController::class, 'saveSignature'])
    ->middleware(['auth', 'web'])
    ->name('servicios.saveSignature');
Route::prefix('servicios')->group(function () {
    // autocompletar
    Route::get('/autocomplete/id', [ServicioController::class, 'autocompleteId'])->name('servicios.autocomplete.id');
    Route::get('/autocomplete/cliente', [ServicioController::class, 'autocompleteCliente'])->name('servicios.autocomplete.cliente');
    Route::get('/autocomplete/equipo', [ServicioController::class, 'autocompleteEquipo'])->name('servicios.autocomplete.equipo');
    Route::get('/autocomplete/serie', [ServicioController::class, 'autocompleteSerie'])->name('servicios.autocomplete.serie');
    Route::get('/autocomplete/detalle', [ServicioController::class, 'autocompleteDetalle'])->name('servicios.autocomplete.detalle');
});


//Rutas para el modelo EquipoSucursal
Route::resource('equipos-sucursales', EquipoSucursalController::class)
->middleware('auth');

//Rutas para el modelo Tecnicos
Route::resource('tecnicos', TecnicoController::class)
->middleware('auth');
Route::get('/tecnicos/{id}/firma', [TecnicoController::class, 'showSignaturePad'])
    ->middleware('auth')
    ->name('tecnicos.firma');

Route::post('/tecnicos/{id}/save-signature', [TecnicoController::class, 'saveSignature'])
    ->middleware(['auth', 'web'])
    ->name('tecnicos.saveSignature');


//Rutas para el modelo TipoServicio
Route::resource('tipos-servicio', TipoServicioController::class)
->middleware('auth');

//Rutas users
Route::middleware(['auth'])->group(function () {
    Route::resource('users', UserController::class);

    // Rutas de reportes
    Route::get('reportes', [ReporteController::class, 'index'])
        ->name('reportes.index');
    Route::get('reportes/servicios-por-cliente', [ReporteController::class, 'serviciosPorCliente'])
        ->name('reportes.servicios-por-cliente');
});



// Rutas de demostración
require __DIR__.'/demo.php';
