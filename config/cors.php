<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Configuración para compartir recursos entre orígenes (CORS)
    |--------------------------------------------------------------------------
    |
    | Aquí se configura el intercambio de recursos entre orígenes y las
    | operaciones que pueden ejecutarse desde los navegadores.
    |
    | Más información: https://developer.mozilla.org/en-US/docs/Web/HTTP/CORS
    |
    */

    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    'allowed_methods' => ['*'],

    'allowed_origins' => ['*'],

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => false,

];
