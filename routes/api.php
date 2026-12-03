<?php

use App\Http\Controllers\Api\ApiController;
use App\Http\Controllers\Api\EquipoController;
use App\Http\Controllers\Api\GolController;
use App\Http\Controllers\Api\JugadorController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Aquí se registran las rutas de la API. RouteServiceProvider las carga
| y las asigna al grupo de middleware "api".
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/status', [ApiController::class, 'status']);

Route::apiResource('equipos', EquipoController::class)
     ->parameters(['equipos'=> 'equipo']);

  Route::apiResource('jugadores', JugadorController::class)
    ->parameters(['jugadores'=> 'jugador']);
Route::delete('/jugadores/{jugador}/foto', [JugadorController::class, 'destroyFoto']);

Route::apiResource('goles', GolController::class)
    ->parameters(['goles'=> 'gol']);
