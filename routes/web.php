<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProyectoController;

Route::get('/', function () {
    return redirect()->route('proyectos.index');
});

// Ruta para generar el PDF (debe ir antes del resource si hay conflicto de params, aunque aquí no afecta)
Route::get('proyectos/pdf', [ProyectoController::class, 'generarPDF'])->name('proyectos.pdf');

// Rutas Resource para el CRUD
Route::resource('proyectos', ProyectoController::class);
