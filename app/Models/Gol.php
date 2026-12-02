<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Gol extends Model
{
    use HasFactory;

    protected $table = 'goles';

    protected $fillable = ['minuto', 'fecha', 'id_jugador'];

    public function jugador(): BelongsTo
    {
        return $this->belongsTo(Jugador::class, 'id_jugador');
    }
}
