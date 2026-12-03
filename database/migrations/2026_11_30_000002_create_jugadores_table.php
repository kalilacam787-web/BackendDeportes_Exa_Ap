<?php

// Permite crear migraciones con Laravel.
use Illuminate\Database\Migrations\Migration;
// Define las columnas y restricciones de la tabla.
use Illuminate\Database\Schema\Blueprint;
// Ejecuta las operaciones sobre la base de datos.
use Illuminate\Support\Facades\Schema;

// Crea una migración anónima para administrar los jugadores.
return new class extends Migration
{
    public function up(): void
    {
        // Crea la tabla jugadores y define su estructura.
        Schema::create('jugadores', function (Blueprint $table) {
            // Genera el identificador principal.
            $table->id();
            // Guarda la cédula con maximo 10 caracteres.
            $table->string('cedula', 20)->unique();

            // Aqui guarda el nombre del jugador.
            $table->string('nombre', 100);

            // Aqui se guarda el apellido del jugador.
            $table->string('apellido', 100);

            // Esto guarda la fecha de nacimiento.
            $table->date('fecha_nacimiento');

            // Guarda el dorsal usando un número pequeño.
            $table->unsignedTinyInteger('dorsal');

            // Relaciona el jugador con su equipo.
            // Hace que no se pueda eliminar  equipos que todavía tenga jugadores.
           
            $table->foreignId('equipo_id')->constrained('equipos')->restrictOnDelete();

            // Agrega las fechas de creación y ctualizaciones
            $table->timestamps();
        });
    }

    public function down(): void
    {
        // Elimina la tabla jugadores si existe.
        Schema::dropIfExists('jugadores');
    }
};


