<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmpleadoController;
use App\Http\Controllers\ProductoController;

Route::get('/', [EmpleadoController::class, 'index']);

// Rutas de productos (las que ya tenías)
Route::resource('productos', ProductoController::class);

// Rutas de empleados (nuevas)
Route::resource('empleados', EmpleadoController::class);

// Ruta adicional para aumentar salario
Route::post('empleados/{empleado}/aumentar-salario', [EmpleadoController::class, 'aumentarSalario'])
    ->name('empleados.aumentar-salario');