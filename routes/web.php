<?php

use App\Http\Controllers\OrdenController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Genera de una vez las 7 rutas del CRUD de ordenes de trabajo.
// ->parameters() corrige el parametro: Laravel singularizaba "ordenes" como
// "ordene" (regla inglesa) y no calzaba con el $orden del controlador.
Route::resource('ordenes', OrdenController::class)
    ->parameters(['ordenes' => 'orden']);
