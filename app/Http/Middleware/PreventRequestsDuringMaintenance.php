<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\PreventRequestsDuringMaintenance as Middleware;

class PreventRequestsDuringMaintenance extends Middleware
{
    /**
     * Direcciones URI que deben seguir disponibles durante el mantenimiento.
     *
     * @var array<int, string>
     */
    protected $except = [
        //
    ];
}
