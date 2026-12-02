<?php

use Illuminate\Support\Str;

return [

    /*
    |--------------------------------------------------------------------------
    | Controlador de sesión predeterminado
    |--------------------------------------------------------------------------
    |
    | Esta opción define el controlador de sesión predeterminado. Se utiliza
    | el controlador nativo, aunque se puede elegir cualquiera de los siguientes.
    |
    | Disponibles: "file", "cookie", "database", "apc",
    | "memcached", "redis", "dynamodb", "array"
    |
    */

    'driver' => env('SESSION_DRIVER', 'file'),

    /*
    |--------------------------------------------------------------------------
    | Duración de la sesión
    |--------------------------------------------------------------------------
    |
    | Define cuántos minutos puede permanecer inactiva la sesión antes de
    | expirar. Activa la opción correspondiente para que expire al cerrar el navegador.
    |
    */

    'lifetime' => env('SESSION_LIFETIME', 120),

    'expire_on_close' => false,

    /*
    |--------------------------------------------------------------------------
    | Cifrado de la sesión
    |--------------------------------------------------------------------------
    |
    | Esta opción cifra los datos de sesión antes de guardarlos. Laravel
    | realiza el cifrado automáticamente y la sesión se usa de forma habitual.
    |
    */

    'encrypt' => false,

    /*
    |--------------------------------------------------------------------------
    | Ubicación de los archivos de sesión
    |--------------------------------------------------------------------------
    |
    | El controlador nativo necesita una ubicación para guardar los archivos
    | de sesión. El valor predeterminado puede cambiarse; solo aplica al controlador file.
    |
    */

    'files' => storage_path('framework/sessions'),

    /*
    |--------------------------------------------------------------------------
    | Conexión de base de datos para sesiones
    |--------------------------------------------------------------------------
    |
    | Con los controladores "database" o "redis", se puede indicar la conexión
    | que administrará las sesiones. Debe existir en la configuración de base de datos.
    |
    */

    'connection' => env('SESSION_CONNECTION'),

    /*
    |--------------------------------------------------------------------------
    | Tabla de sesiones
    |--------------------------------------------------------------------------
    |
    | Si se usa el controlador "database", aquí se indica la tabla que
    | almacenará las sesiones. El nombre predeterminado puede cambiarse.
    |
    */

    'table' => 'sessions',

    /*
    |--------------------------------------------------------------------------
    | Almacén de caché para sesiones
    |--------------------------------------------------------------------------
    |
    | Si el controlador de sesión usa caché, aquí se indica el almacén que
    | utilizará. Debe coincidir con uno de los almacenes configurados.
    |
    | Aplica a: "apc", "dynamodb", "memcached", "redis"
    |
    */

    'store' => env('SESSION_STORE'),

    /*
    |--------------------------------------------------------------------------
    | Frecuencia de limpieza de sesiones
    |--------------------------------------------------------------------------
    |
    | Algunos controladores deben limpiar manualmente las sesiones antiguas.
    | Estos valores indican la probabilidad de limpieza por solicitud; el valor inicial es 2 de 100.
    |
    */

    'lottery' => [2, 100],

    /*
    |--------------------------------------------------------------------------
    | Nombre de la cookie de sesión
    |--------------------------------------------------------------------------
    |
    | Aquí se cambia el nombre de la cookie que identifica una sesión por ID.
    | El framework utiliza este nombre al crear cada cookie de sesión.
    |
    */

    'cookie' => env(
        'SESSION_COOKIE',
        Str::slug(env('APP_NAME', 'laravel'), '_').'_session'
    ),

    /*
    |--------------------------------------------------------------------------
    | Ruta de la cookie de sesión
    |--------------------------------------------------------------------------
    |
    | La ruta determina dónde estará disponible la cookie de sesión.
    | Normalmente corresponde a la raíz de la aplicación.
    |
    */

    'path' => '/',

    /*
    |--------------------------------------------------------------------------
    | Dominio de la cookie de sesión
    |--------------------------------------------------------------------------
    |
    | Aquí se define el dominio de la cookie de sesión y los dominios en los
    | que estará disponible.
    |
    */

    'domain' => env('SESSION_DOMAIN'),

    /*
    |--------------------------------------------------------------------------
    | Cookies solo mediante HTTPS
    |--------------------------------------------------------------------------
    |
    | Si esta opción está activa, las cookies de sesión solo se envían al
    | servidor cuando el navegador utiliza una conexión HTTPS.
    |
    */

    'secure' => env('SESSION_SECURE_COOKIE'),

    /*
    |--------------------------------------------------------------------------
    | Acceso solo mediante HTTP
    |--------------------------------------------------------------------------
    |
    | Si está activa, JavaScript no puede acceder al valor de la cookie;
    | solo estará disponible mediante el protocolo HTTP.
    |
    */

    'http_only' => true,

    /*
    |--------------------------------------------------------------------------
    | Cookies del mismo sitio
    |--------------------------------------------------------------------------
    |
    | Esta opción determina el comportamiento de las cookies en solicitudes
    | entre sitios y ayuda a mitigar ataques CSRF. El valor inicial es "lax".
    |
    | Disponibles: "lax", "strict", "none", null
    |
    */

    'same_site' => 'lax',

    /*
    |--------------------------------------------------------------------------
    | Cookies particionadas
    |--------------------------------------------------------------------------
    |
    | Si está activa, la cookie se vincula al sitio de nivel superior en
    | contextos entre sitios. El navegador la acepta cuando es "secure" y
    | el atributo Same-Site está configurado como "none".
    |
    */

    'partitioned' => false,

];
