<?php

use Illuminate\Support\Facades\Facade;
use Illuminate\Support\ServiceProvider;

return [

    /*
    |--------------------------------------------------------------------------
    | Nombre de la aplicación
    |--------------------------------------------------------------------------
    |
    | Este valor es el nombre de la aplicación. El framework lo usa en las
    | notificaciones y en otros lugares que necesiten mostrarlo.
    |
    */

    'name' => env('APP_NAME', 'Laravel'),

    /*
    |--------------------------------------------------------------------------
    | Entorno de la aplicación
    |--------------------------------------------------------------------------
    |
    | Este valor indica el entorno en el que se ejecuta la aplicación y puede
    | afectar la configuración de sus servicios. Se define en el archivo ".env".
    |
    */

    'env' => env('APP_ENV', 'production'),

    /*
    |--------------------------------------------------------------------------
    | Modo de depuración de la aplicación
    |--------------------------------------------------------------------------
    |
    | En modo de depuración se muestran mensajes de error detallados y sus
    | trazas. Si se desactiva, se muestra una página de error genérica.
    |
    */

    'debug' => (bool) env('APP_DEBUG', false),

    /*
    |--------------------------------------------------------------------------
    | URL de la aplicación
    |--------------------------------------------------------------------------
    |
    | La consola usa esta URL para generar direcciones al ejecutar Artisan.
    | Debe apuntar a la raíz de la aplicación.
    |
    */

    'url' => env('APP_URL', 'http://localhost'),

    'asset_url' => env('ASSET_URL'),

    /*
    |--------------------------------------------------------------------------
    | Zona horaria de la aplicación
    |--------------------------------------------------------------------------
    |
    | Aquí se define la zona horaria predeterminada de la aplicación para las
    | funciones de fecha y hora de PHP. El valor inicial es UTC.
    |
    */

    'timezone' => 'UTC',

    /*
    |--------------------------------------------------------------------------
    | Configuración regional de la aplicación
    |--------------------------------------------------------------------------
    |
    | El idioma de la aplicación determina la configuración regional que usa
    | el servicio de traducción. Se puede elegir cualquier idioma compatible.
    |
    */

    'locale' => 'en',

    /*
    |--------------------------------------------------------------------------
    | Idioma alternativo de la aplicación
    |--------------------------------------------------------------------------
    |
    | El idioma alternativo se usa cuando el idioma actual no está disponible.
    | Puede corresponder a cualquiera de los idiomas incluidos en la aplicación.
    |
    */

    'fallback_locale' => 'en',

    /*
    |--------------------------------------------------------------------------
    | Idioma de Faker
    |--------------------------------------------------------------------------
    |
    | Faker usa este idioma al generar datos de prueba para la base de datos,
    | como números de teléfono y direcciones localizadas.
    |
    */

    'faker_locale' => 'en_US',

    /*
    |--------------------------------------------------------------------------
    | Clave de cifrado
    |--------------------------------------------------------------------------
    |
    | Esta clave la utiliza el servicio de cifrado de Illuminate. Debe ser una
    | cadena aleatoria de 32 caracteres para proteger los datos cifrados.
    |
    */

    'key' => env('APP_KEY'),

    'cipher' => 'AES-256-CBC',

    /*
    |--------------------------------------------------------------------------
    | Controlador del modo de mantenimiento
    |--------------------------------------------------------------------------
    |
    | Estas opciones determinan cómo se administra el modo de mantenimiento
    | de Laravel. El controlador "cache" permite coordinar varios servidores.
    |
    | Controladores disponibles: "file", "cache"
    |
    */

    'maintenance' => [
        'driver' => 'file',
        // 'store' => 'redis',
    ],

    /*
    |--------------------------------------------------------------------------
    | Proveedores de servicios cargados automáticamente
    |--------------------------------------------------------------------------
    |
    | Estos proveedores de servicios se cargan automáticamente en cada
    | solicitud. Se pueden agregar otros para ampliar la aplicación.
    |
    */

    'providers' => ServiceProvider::defaultProviders()->merge([
        /*
         * Proveedores de servicios de paquetes...
         */

        /*
         * Proveedores de servicios de la aplicación...
         */
        App\Providers\AppServiceProvider::class,
        App\Providers\AuthServiceProvider::class,
        // App\Providers\BroadcastServiceProvider::class,
        App\Providers\EventServiceProvider::class,
        App\Providers\RouteServiceProvider::class,
    ])->toArray(),

    /*
    |--------------------------------------------------------------------------
    | Alias de clases
    |--------------------------------------------------------------------------
    |
    | Estos alias de clases se registran al iniciar la aplicación. Se pueden
    | agregar más; se cargan de forma diferida para no afectar el rendimiento.
    |
    */

    'aliases' => Facade::defaultAliases()->merge([
        // 'Example' => App\Facades\Example::class,
    ])->toArray(),

];
