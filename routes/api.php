<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SalasController;
use App\Http\Controllers\ReservasController;

Route::apiResource('salas', SalasController::class);
Route::apiResource('reservas', ReservasController::class);