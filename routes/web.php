<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rutas web
|--------------------------------------------------------------------------
|
| Aquí se registran las rutas web. RouteServiceProvider las carga y
| las asigna al grupo de middleware "web".
|
*/

Route::get('/', function () {
    return view('concesionario');
});
