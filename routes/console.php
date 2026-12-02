<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

/*
|--------------------------------------------------------------------------
| Rutas de consola
|--------------------------------------------------------------------------
|
| En este archivo se pueden definir comandos de consola basados en Closure.
| Cada Closure se vincula a una instancia del comando para facilitar el uso
| de sus métodos de entrada y salida.
|
*/

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');
