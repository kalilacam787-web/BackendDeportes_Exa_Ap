<?php

/*
|--------------------------------------------------------------------------
| Crear la aplicación
|--------------------------------------------------------------------------
|
| Primero se crea una instancia de la aplicación Laravel, que conecta sus
| componentes y actúa como contenedor IoC para enlazar sus distintas partes.
|
*/

$app = new Illuminate\Foundation\Application(
    $_ENV['APP_BASE_PATH'] ?? dirname(__DIR__)
);

/*
|--------------------------------------------------------------------------
| Vincular interfaces importantes
|--------------------------------------------------------------------------
|
| Se enlazan las interfaces necesarias en el contenedor para poder resolverlas
| cuando se necesiten. Los kernels atienden las solicitudes web y de consola.
|
*/

$app->singleton(
    Illuminate\Contracts\Http\Kernel::class,
    App\Http\Kernel::class
);

$app->singleton(
    Illuminate\Contracts\Console\Kernel::class,
    App\Console\Kernel::class
);

$app->singleton(
    Illuminate\Contracts\Debug\ExceptionHandler::class,
    App\Exceptions\Handler::class
);

/*
|--------------------------------------------------------------------------
| Devolver la aplicación
|--------------------------------------------------------------------------
|
| Este script devuelve la instancia de la aplicación al proceso que lo invoca,
| separando la creación de la instancia de su ejecución y del envío de respuestas.
|
*/

return $app;
