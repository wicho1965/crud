<?php

use App\Http\Controllers\AgendaController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\SeguimientoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AgendaController::class, 'index'])->name('agenda.index');

Route::resource('clientes', ClienteController::class);

Route::post('clientes/{cliente}/seguimientos', [SeguimientoController::class, 'store'])
    ->name('seguimientos.store');

Route::patch('seguimientos/{seguimiento}/toggle', [SeguimientoController::class, 'toggleEstado'])
    ->name('seguimientos.toggle');

Route::delete('seguimientos/{seguimiento}', [SeguimientoController::class, 'destroy'])
    ->name('seguimientos.destroy');

