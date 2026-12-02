<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Controlador de hash predeterminado
    |--------------------------------------------------------------------------
    |
    | Esta opción define el algoritmo que se usa para generar hashes de
    | contraseñas. El valor inicial es bcrypt, pero puede modificarse.
    |
    | Opciones disponibles: "bcrypt", "argon", "argon2id"
    |
    */

    'driver' => 'bcrypt',

    /*
    |--------------------------------------------------------------------------
    | Opciones de Bcrypt
    |--------------------------------------------------------------------------
    |
    | Aquí se definen las opciones para generar hashes de contraseñas con
    | Bcrypt, incluido el tiempo empleado en procesar cada contraseña.
    |
    */

    'bcrypt' => [
        'rounds' => env('BCRYPT_ROUNDS', 12),
        'verify' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Opciones de Argon
    |--------------------------------------------------------------------------
    |
    | Aquí se definen las opciones para generar hashes de contraseñas con
    | Argon, incluido el tiempo empleado en procesar cada contraseña.
    |
    */

    'argon' => [
        'memory' => 65536,
        'threads' => 1,
        'time' => 4,
        'verify' => true,
    ],

];
