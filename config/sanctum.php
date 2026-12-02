<?php

use Laravel\Sanctum\Sanctum;

return [

    /*
    |--------------------------------------------------------------------------
    | Dominios con estado
    |--------------------------------------------------------------------------
    |
    | Las solicitudes desde estos dominios o hosts recibirán cookies de
    | autenticación para la API. Incluye los dominios locales y de producción
    | que acceden a la API mediante una aplicación de una sola página.
    |
    */

    'stateful' => explode(',', env('SANCTUM_STATEFUL_DOMAINS', sprintf(
        '%s%s',
        'localhost,localhost:3000,127.0.0.1,127.0.0.1:8000,::1',
        Sanctum::currentApplicationUrlWithPort()
    ))),

    /*
    |--------------------------------------------------------------------------
    | Guards de Sanctum
    |--------------------------------------------------------------------------
    |
    | Esta lista contiene los guards que Sanctum verifica al autenticar una
    | solicitud. Si ninguno la autentica, se utiliza el token bearer recibido.
    |
    */

    'guard' => ['web'],

    /*
    |--------------------------------------------------------------------------
    | Minutos hasta el vencimiento
    |--------------------------------------------------------------------------
    |
    | Este valor determina cuántos minutos tarda un token en vencer. Tiene
    | prioridad sobre el atributo "expires_at", pero no afecta las sesiones propias.
    |
    */

    'expiration' => null,

    /*
    |--------------------------------------------------------------------------
    | Prefijo del token
    |--------------------------------------------------------------------------
    |
    | Sanctum puede añadir un prefijo a los tokens para aprovechar los sistemas
    | de análisis de seguridad de las plataformas de código abierto, que alertan
    | cuando se suben tokens a los repositorios.
    |
    | Consulta: https://docs.github.com/en/code-security/secret-scanning/about-secret-scanning
    |
    */

    'token_prefix' => env('SANCTUM_TOKEN_PREFIX', ''),

    /*
    |--------------------------------------------------------------------------
    | Middleware de Sanctum
    |--------------------------------------------------------------------------
    |
    | Al autenticar una aplicación propia de una sola página con Sanctum,
    | puede ser necesario personalizar el middleware que procesa la solicitud.
    | Modifica la lista siguiente según sea necesario.
    |
    */

    'middleware' => [
        'authenticate_session' => Laravel\Sanctum\Http\Middleware\AuthenticateSession::class,
        'encrypt_cookies' => App\Http\Middleware\EncryptCookies::class,
        'verify_csrf_token' => App\Http\Middleware\VerifyCsrfToken::class,
    ],

];
