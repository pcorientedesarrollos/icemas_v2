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
use App\Http\Controllers\Servicios\ServicioController;
use App\Http\Controllers\Servicios\FotoServicioController;

Auth::routes();

Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Auth::routes();

/* Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
 */
// Cliente routes
Route::get('clientes/{cliente}/branch', action: [ClienteController::class, 'getSucursales'])->name('clientes.branch');
Route::get('/clientes/check-nombre', [ClienteController::class, 'checkNombre']);
Route::resource('clientes', ClienteController::class);

// Sucursal routes
Route::get('clientes/{cliente}/sucursales', [SucursalController::class, 'showByCliente'])->name('clientes.sucursales');
Route::get('clientes/{cliente}/sucursales/create', [SucursalController::class, 'create'])->name('clientes.sucursales.create');
Route::get('sucursales/{sucursal}/servicios', [SucursalController::class, 'servicios'])->name('sucursales.servicios');
Route::get('sucursales/{sucursal}/equipos', [SucursalController::class, 'getEquipos'])->name('sucursales.equipos');
Route::resource('sucursales', SucursalController::class);

// Rutas para el modelo Equipo
Route::get('equipos/{equipo}/servicios', [EquipoController::class, 'servicios'])->name('equipos.servicios');
Route::resource('equipos', EquipoController::class);

// Rutas para el modelo TipoEquipo
Route::get('tipos-equipo/check-nombre', [TipoEquipoController::class, 'checkNombre'])->name('tipos-equipo.checkNombre');
Route::resource('tipos-equipo', TipoEquipoController::class);

// Rutas para el modelo Marca
Route::get('marcas/check-nombre', [MarcaController::class, 'checkNombre'])->name('marcas.checkNombre');
Route::resource('marcas', MarcaController::class);

// Rutas para el modelo FotoServicio
Route::get('servicios/{servicio}/fotos', [FotoServicioController::class, 'index'])->name('fotos_servicio.index');
Route::get('servicios/{servicio}/fotos/create', [FotoServicioController::class, 'create'])->name('fotos_servicio.create');
Route::post('servicios/{servicio}/fotos', [FotoServicioController::class, 'store'])->name('fotos_servicio.store');
Route::delete('fotos_servicio/{foto}', [FotoServicioController::class, 'destroy'])->name('fotos_servicio.destroy');

// Rutas para el modelo Servicios
Route::get('/servicios/pendientes', [ServicioController::class, 'pendientes'])->name('servicios.pendientes');
Route::get('/servicios/completados', [ServicioController::class, 'completados'])->name('servicios.completados');
Route::get('/servicios/cancelados', [ServicioController::class, 'cancelados'])->name('servicios.cancelados');
Route::get('/servicios/en-proceso', [ServicioController::class, 'enProceso'])->name('servicios.en-proceso');
Route::get('servicios/{servicio}/pdf', [ServicioController::class, 'generatePDF'])->name('servicios.pdf');
Route::resource('servicios', ServicioController::class);

//Rutas para el modelo EquipoSucursal
Route::resource('equipos-sucursales', EquipoSucursalController::class);

//Rutas para el modelo Tecnicos
Route::resource('tecnicos', TecnicoController::class);

//Rutas para el modelo TipoServicio
Route::resource('tipos-servicio', TipoServicioController::class);


