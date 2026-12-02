<?php

namespace App\Exceptions;

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * Lista de entradas que nunca se guardan en la sesión cuando falla la validación.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Registra las funciones de gestión de excepciones de la aplicación.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }

    public function render($request, Throwable $e)
    {
        if ($request->is('api/*')) {
            if ($e instanceof CloudinaryConfigurationException) {
                return response()->json([
                    'message' => 'El servicio de imágenes no está configurado. Completa CLOUDINARY_CLOUD_NAME, CLOUDINARY_API_KEY y CLOUDINARY_API_SECRET en el .env del backend.',
                ], 503);
            }

            if ($e instanceof ValidationException) {
                return parent::render($request, $e);
            }

            if ($e instanceof ModelNotFoundException) {
                return response()->json([
                    'message' => 'Registro no encontrado.',
                ], 404);
            }

            if ($e instanceof QueryException) {
                return response()->json([
                    'message' => 'No se pudo completar la operación por una restricción de datos.',
                ], 400);
            }

            return response()->json([
                'message' => 'Error interno del servidor.',
            ], 500);
        }

        return parent::render($request, $e);
    }
}
