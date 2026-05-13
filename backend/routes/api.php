<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\EntidadController;
use App\Http\Controllers\Api\LogController;
use App\Http\Controllers\Api\RegistroController;
use Illuminate\Support\Facades\Route;

Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
	Route::get('/me', [AuthController::class, 'me']);
	Route::apiResource('entidades', EntidadController::class);
	Route::apiResource('registros', RegistroController::class);
	Route::apiResource('logs', LogController::class);

	Route::post('registros/{registro}/inscripciones', [RegistroController::class, 'inscribirAlumno']);
	Route::delete('registros/{registro}/inscripciones', [RegistroController::class, 'bajaAlumno']);
	Route::post('/logout', [AuthController::class, 'logout']);
});
