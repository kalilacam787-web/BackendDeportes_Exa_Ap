<?php

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

/*
|--------------------------------------------------------------------------
| Comprobar si la aplicación está en mantenimiento
|--------------------------------------------------------------------------
|
| Si la aplicación está en mantenimiento o modo de demostración mediante el
| comando "down", se carga este archivo para mostrar el contenido preparado
| en lugar de iniciar el framework, lo que podría provocar una excepción.
|
*/

if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

/*
|--------------------------------------------------------------------------
| Registrar el cargador automático
|--------------------------------------------------------------------------
|
| Composer proporciona un cargador de clases generado automáticamente.
| Solo hay que incluirlo aquí para no tener que cargar las clases manualmente.
|
*/

require __DIR__.'/../vendor/autoload.php';

/*
|--------------------------------------------------------------------------
| Ejecutar la aplicación
|--------------------------------------------------------------------------
|
| Una vez creada la aplicación, el kernel HTTP procesa la solicitud entrante.
| Después, la respuesta se envía al navegador de la persona usuaria.
|
*/

$app = require_once __DIR__.'/../bootstrap/app.php';

$kernel = $app->make(Kernel::class);

$response = $kernel->handle(
    $request = Request::capture()
)->send();

$kernel->terminate($request, $response);
