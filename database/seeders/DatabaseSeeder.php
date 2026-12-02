<?php

namespace Database\Seeders;

use App\Models\Equipo;
use App\Models\Gol;
use App\Models\Jugador;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $planteles = [
            [
                'equipo' => 'Cóndores FC',
                'jugadores' => [
                    ['cedula' => 'PRUEBA-1001', 'nombre' => 'Mateo', 'apellido' => 'Rojas', 'fecha_nacimiento' => '1998-04-12', 'dorsal' => 9, 'goles' => 2],
                    ['cedula' => 'PRUEBA-1002', 'nombre' => 'Daniela', 'apellido' => 'Vargas', 'fecha_nacimiento' => '2000-09-23', 'dorsal' => 10, 'goles' => 1],
                    ['cedula' => 'PRUEBA-1003', 'nombre' => 'Andrés', 'apellido' => 'Mora', 'fecha_nacimiento' => '1997-01-30', 'dorsal' => 5, 'goles' => 0],
                ],
            ],
            [
                'equipo' => 'Tigres del Norte',
                'jugadores' => [
                    ['cedula' => 'PRUEBA-2001', 'nombre' => 'Santiago', 'apellido' => 'León', 'fecha_nacimiento' => '1999-06-18', 'dorsal' => 7, 'goles' => 1],
                    ['cedula' => 'PRUEBA-2002', 'nombre' => 'Valentina', 'apellido' => 'Cruz', 'fecha_nacimiento' => '2001-02-11', 'dorsal' => 11, 'goles' => 2],
                    ['cedula' => 'PRUEBA-2003', 'nombre' => 'Tomás', 'apellido' => 'Pérez', 'fecha_nacimiento' => '1996-11-04', 'dorsal' => 1, 'goles' => 0],
                ],
            ],
            [
                'equipo' => 'Atlético Central',
                'jugadores' => [
                    ['cedula' => 'PRUEBA-3001', 'nombre' => 'Lucía', 'apellido' => 'Gómez', 'fecha_nacimiento' => '2000-07-14', 'dorsal' => 8, 'goles' => 1],
                    ['cedula' => 'PRUEBA-3002', 'nombre' => 'Nicolás', 'apellido' => 'Ruiz', 'fecha_nacimiento' => '1998-12-02', 'dorsal' => 4, 'goles' => 0],
                    ['cedula' => 'PRUEBA-3003', 'nombre' => 'Camila', 'apellido' => 'Díaz', 'fecha_nacimiento' => '2002-03-27', 'dorsal' => 13, 'goles' => 1],
                ],
            ],
        ];

        foreach ($planteles as $plantel) {
            $equipo = Equipo::firstOrCreate(['nombre' => $plantel['equipo']]);

            foreach ($plantel['jugadores'] as $datosJugador) {
                $cantidadGoles = $datosJugador['goles'];
                unset($datosJugador['goles']);

                $jugador = Jugador::firstOrCreate(
                    ['cedula' => $datosJugador['cedula']],
                    [...$datosJugador, 'equipo_id' => $equipo->id]
                );

                for ($numeroGol = 1; $numeroGol <= $cantidadGoles; $numeroGol++) {
                    Gol::firstOrCreate([
                        'id_jugador' => $jugador->id,
                        'fecha' => '2026-11-'.(14 + $numeroGol),
                        'minuto' => 15 + ($numeroGol * 20),
                    ]);
                }
            }
        }
    }
}
