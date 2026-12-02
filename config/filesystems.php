<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Disco de archivos predeterminado
    |--------------------------------------------------------------------------
    |
    | Aquí se selecciona el disco de archivos que usará el framework.
    | La aplicación dispone de discos locales y de varios servicios en la nube.
    |
    */

    'default' => env('FILESYSTEM_DISK', 'local'),

    /*
    |--------------------------------------------------------------------------
    | Discos del sistema de archivos
    |--------------------------------------------------------------------------
    |
    | Aquí se pueden configurar los discos del sistema de archivos, incluso
    | varios con el mismo controlador. Cada controlador incluye valores de ejemplo.
    |
    | Controladores disponibles: "local", "ftp", "sftp", "s3"
    |
    */

    'disks' => [

        'local' => [
            'driver' => 'local',
            'root' => storage_path('app'),
            'throw' => false,
        ],

        'public' => [
            'driver' => 'local',
            'root' => storage_path('app/public'),
            'url' => env('APP_URL').'/storage',
            'visibility' => 'public',
            'throw' => false,
        ],

        's3' => [
            'driver' => 's3',
            'key' => env('AWS_ACCESS_KEY_ID'),
            'secret' => env('AWS_SECRET_ACCESS_KEY'),
            'region' => env('AWS_DEFAULT_REGION'),
            'bucket' => env('AWS_BUCKET'),
            'url' => env('AWS_URL'),
            'endpoint' => env('AWS_ENDPOINT'),
            'use_path_style_endpoint' => env('AWS_USE_PATH_STYLE_ENDPOINT', false),
            'throw' => false,
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Enlaces simbólicos
    |--------------------------------------------------------------------------
    |
    | Aquí se configuran los enlaces simbólicos que crea el comando Artisan
    | `storage:link`. Las claves indican las ubicaciones de los enlaces y
    | los valores, sus destinos.
    |
    */

    'links' => [
        public_path('storage') => storage_path('app/public'),
    ],

];
