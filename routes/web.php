<?php

use App\Http\Controllers\PaginaController;
use App\Http\Controllers\TurnoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PaginaController::class, 'inicio'])->name('paginas.inicio');
Route::get('/servicios', [PaginaController::class, 'servicios'])->name('paginas.servicios');
Route::get('/contacto', [PaginaController::class, 'contacto'])->name('paginas.contacto');

Route::resource('turnos', TurnoController::class)->only([
    'index', 'create', 'store', 'destroy'
]);