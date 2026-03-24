<?php

use App\Http\Controllers\EmpleadoController;

Route::resource('empleados', EmpleadoController::class);
Route::get('/reporte', [EmpleadoController::class, 'reporte'])->name('empleados.reporte');

