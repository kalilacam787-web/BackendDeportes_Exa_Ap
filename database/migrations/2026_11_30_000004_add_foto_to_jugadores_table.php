<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jugadores', function (Blueprint $table) {
            if (! Schema::hasColumn('jugadores', 'foto')) {
                $table->string('foto', 255)->nullable();
            }

            if (! Schema::hasColumn('jugadores', 'foto_public_id')) {
                $table->string('foto_public_id', 255)->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('jugadores', function (Blueprint $table) {
            if (Schema::hasColumn('jugadores', 'foto_public_id')) {
                $table->dropColumn('foto_public_id');
            }

            if (Schema::hasColumn('jugadores', 'foto')) {
                $table->dropColumn('foto');
            }
        });
    }
};
