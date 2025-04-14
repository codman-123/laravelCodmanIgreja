<?php

use App\Http\Controllers\Auth\ActividadeController;
use App\Http\Controllers\Auth\CursoController;
use App\Http\Controllers\Auth\SedeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('actividades',ActividadeController::class);
Route::resource('cursos',CursoController::class);
Route::resource('sedes',SedeController::class);