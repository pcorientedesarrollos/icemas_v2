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

Auth::routes();

Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Auth::routes();

/* Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
 */
// Cliente routes
Route::get('clientes/{cliente}/branch', action: [ClienteController::class, 'getSucursales'])->name('clientes.branch');
Route::resource('clientes', ClienteController::class);

// Sucursal routes
Route::get('clientes/{cliente}/sucursales', [SucursalController::class, 'showByCliente'])->name('clientes.sucursales');
Route::get('clientes/{cliente}/sucursales/create', [SucursalController::class, 'create'])->name('clientes.sucursales.create');
Route::get('sucursales/{sucursal}/equipos', [SucursalController::class, 'getEquipos'])->name('sucursales.equipos');
Route::resource('sucursales', SucursalController::class);

// Rutas para el modelo Equipo
Route::resource('equipos', EquipoController::class);

// Rutas para el modelo TipoEquipo
Route::resource('tipos-equipo', TipoEquipoController::class);

// Rutas para el modelo Marca
Route::resource('marcas', MarcaController::class);

// Rutas para el modelo Servicios
Route::resource('servicios', ServicioController::class);

//Rutas para el modelo EquipoSucursal
Route::resource('equipos-sucursales', EquipoSucursalController::class);

//Rutas para el modelo Tecnicos
Route::resource('tecnicos', TecnicoController::class);

//Rutas para el modelo TipoServicio
Route::resource('tipos-servicio', TipoServicioController::class);

Route::post('/clientes/check', [App\Http\Controllers\Clientes\ClienteController::class, 'checkNombre'])->name('clientes.check');
