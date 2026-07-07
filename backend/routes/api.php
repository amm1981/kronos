<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\RelojController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Rutas sin middleware para el emulador
Route::post('/reloj/marcar', [RelojController::class, 'marcar']);
Route::post('/reloj/generar-historial', [RelojController::class, 'generarHistorial']);
