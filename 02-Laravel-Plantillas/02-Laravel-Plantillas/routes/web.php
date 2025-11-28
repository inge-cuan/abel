<?php

use Illuminate\Support\Facades\Route;

// Página principal con plantillas de ejemplo
Route::get('/', function () {
    return view('home');
})->name('home');
