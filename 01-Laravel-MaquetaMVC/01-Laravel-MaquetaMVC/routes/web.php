<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\InventarioController;
use App\Http\Controllers\FacturacionController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/productos', [ProductoController::class, 'index'])->name('productos');
Route::get('/pedidos', [PedidoController::class, 'index'])->name('pedidos');
Route::get('/clientes', [ClienteController::class, 'index'])->name('clientes');
Route::get('/inventario', [InventarioController::class, 'index'])->name('inventario');
Route::get('/facturacion', [FacturacionController::class, 'index'])->name('facturacion');