<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ConsultasController;
// importamos el controlador para poder usarlo en las rutas



Route::get('/equipos', [ConsultasController::class, 'equipos']);
// cuando entren a /equipos ejecuta el método equipos()


Route::get('/partidos', [ConsultasController::class, 'partidos']);
// ejecuta el método partidos()


Route::get('/jugadores', [ConsultasController::class, 'jugadores']);
// ejecuta el método jugadores()