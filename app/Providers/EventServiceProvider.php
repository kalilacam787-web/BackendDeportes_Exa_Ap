<?php

namespace App\Providers;

use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Event;

class EventServiceProvider extends ServiceProvider
{
    /**
     * Relaciona los eventos de la aplicación con sus escuchas.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],
    ];

    /**
     * Registra los eventos de la aplicación.
     */
    public function boot(): void
    {
        //
    }

    /**
     * Indica si los eventos y sus escuchas deben detectarse automáticamente.
     */
    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
}
