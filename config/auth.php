<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Valores predeterminados de autenticación
    |--------------------------------------------------------------------------
    |
    | Esta opción define el guard de autenticación predeterminado y los
    | ajustes para restablecer contraseñas. Puede modificarlos según se requiera.
    |
    */

    'defaults' => [
        'guard' => 'web',
        'passwords' => 'users',
    ],

    /*
    |--------------------------------------------------------------------------
    | Guards de autenticación
    |--------------------------------------------------------------------------
    |
    | Aquí se pueden definir los guards de autenticación. La configuración
    | inicial utiliza sesiones y el proveedor de usuarios Eloquent.
    |
    | Cada controlador de autenticación tiene un proveedor de usuarios, que
    | determina cómo se obtienen los usuarios desde la base de datos u otro medio.
    |
    | Disponible: "session"
    |
    */

    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Proveedores de usuarios
    |--------------------------------------------------------------------------
    |
    | Cada controlador de autenticación tiene un proveedor de usuarios, que
    | determina cómo se obtienen los usuarios desde la base de datos u otro medio.
    |
    | Si hay varias tablas o modelos de usuarios, se pueden configurar distintas
    | fuentes y asignarlas a los guards de autenticación correspondientes.
    |
    | Disponibles: "database", "eloquent"
    |
    */

    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => App\Models\User::class,
        ],

        // 'users' => [
        //     'driver' => 'database',
        //     'table' => 'users',
        // ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Restablecimiento de contraseñas
    |--------------------------------------------------------------------------
    |
    | Se pueden definir varias configuraciones si la aplicación tiene varias
    | tablas o modelos de usuario y requiere ajustes distintos para cada tipo.
    |
    | El tiempo de expiración indica cuántos minutos es válido cada token.
    | Mantenerlo corto reduce el tiempo disponible para intentar adivinarlo.
    |
    | El límite indica cuántos segundos se debe esperar antes de generar otro
    | token y evita crear rápidamente una gran cantidad de tokens.
    |
    */

    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Tiempo límite de confirmación de contraseña
    |--------------------------------------------------------------------------
    |
    | Define cuántos segundos transcurren antes de que expire la confirmación
    | de contraseña y se solicite ingresarla de nuevo. El valor inicial es de tres horas.
    |
    */

    'password_timeout' => 10800,

];
