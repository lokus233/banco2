<?php

use App\Http\Controllers\CuentaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('cuentas', CuentaController::class);
Route::post('cuentas/{cuenta}/agregar_movimiento',[CuentaController::class, 'agregar_movimiento'])
->name('cuentas.agregar_movimiento');
