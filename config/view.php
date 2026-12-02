<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Rutas de almacenamiento de vistas
    |--------------------------------------------------------------------------
    |
    | La mayoría de los sistemas de plantillas carga los archivos desde disco.
    | Aquí se indican las rutas que Laravel debe revisar para encontrar las vistas.
    |
    */

    'paths' => [
        resource_path('views'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Ruta de vistas compiladas
    |--------------------------------------------------------------------------
    |
    | Esta opción indica dónde se guardan las plantillas Blade compiladas.
    | Normalmente se encuentran en el directorio de almacenamiento.
    |
    */

    'compiled' => env(
        'VIEW_COMPILED_PATH',
        realpath(storage_path('framework/views'))
    ),

];
