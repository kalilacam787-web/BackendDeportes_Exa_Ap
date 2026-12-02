<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Nombre de la conexión de cola predeterminada
    |--------------------------------------------------------------------------
    |
    | La API de colas de Laravel ofrece varios servicios mediante una interfaz
    | común. Aquí se define la conexión predeterminada.
    |
    */

    'default' => env('QUEUE_CONNECTION', 'sync'),

    /*
    |--------------------------------------------------------------------------
    | Conexiones de cola
    |--------------------------------------------------------------------------
    |
    | Aquí se configura la conexión de cada servicio usado por la aplicación.
    | Laravel incluye valores iniciales y permite agregar otros servicios.
    |
    | Controladores: "sync", "database", "beanstalkd", "sqs", "redis", "null"
    |
    */

    'connections' => [

        'sync' => [
            'driver' => 'sync',
        ],

        'database' => [
            'driver' => 'database',
            'table' => 'jobs',
            'queue' => 'default',
            'retry_after' => 90,
            'after_commit' => false,
        ],

        'beanstalkd' => [
            'driver' => 'beanstalkd',
            'host' => 'localhost',
            'queue' => 'default',
            'retry_after' => 90,
            'block_for' => 0,
            'after_commit' => false,
        ],

        'sqs' => [
            'driver' => 'sqs',
            'key' => env('AWS_ACCESS_KEY_ID'),
            'secret' => env('AWS_SECRET_ACCESS_KEY'),
            'prefix' => env('SQS_PREFIX', 'https://sqs.us-east-1.amazonaws.com/your-account-id'),
            'queue' => env('SQS_QUEUE', 'default'),
            'suffix' => env('SQS_SUFFIX'),
            'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
            'after_commit' => false,
        ],

        'redis' => [
            'driver' => 'redis',
            'connection' => 'default',
            'queue' => env('REDIS_QUEUE', 'default'),
            'retry_after' => 90,
            'block_for' => null,
            'after_commit' => false,
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Agrupación de tareas
    |--------------------------------------------------------------------------
    |
    | Estas opciones definen la base de datos y la tabla donde se almacena la
    | información de las tareas agrupadas.
    |
    */

    'batching' => [
        'database' => env('DB_CONNECTION', 'mysql'),
        'table' => 'job_batches',
    ],

    /*
    |--------------------------------------------------------------------------
    | Tareas de cola fallidas
    |--------------------------------------------------------------------------
    |
    | Estas opciones determinan cómo se registran las tareas fallidas y en qué
    | base de datos y tabla se almacenan.
    |
    */

    'failed' => [
        'driver' => env('QUEUE_FAILED_DRIVER', 'database-uuids'),
        'database' => env('DB_CONNECTION', 'mysql'),
        'table' => 'failed_jobs',
    ],

];
