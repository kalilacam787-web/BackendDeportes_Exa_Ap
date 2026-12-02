<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Gol;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GolController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(
            Gol::query()->with('jugador.equipo')->orderBy('id')->get()
        );
    }

    public function store(Request $request): JsonResponse
    {
        $datos = $request->validate([
            'minuto' => ['required', 'integer', 'min:0', 'max:120'],
            'fecha' => ['required', 'date'],
            'id_jugador' => ['required', 'integer', Rule::exists('jugadores', 'id')],
        ]);

        $gol = Gol::create($datos);

        return response()->json($gol->load('jugador.equipo'), 201);
    }

    public function show(Gol $gol): JsonResponse
    {
        return response()->json($gol->load('jugador.equipo'));
    }

    public function update(Request $request, Gol $gol): JsonResponse
    {
        $requerido = $request->isMethod('put') ? ['required'] : ['sometimes', 'required'];
        $datos = $request->validate([
            'minuto' => [...$requerido, 'integer', 'min:0', 'max:120'],
            'fecha' => [...$requerido, 'date'],
            'id_jugador' => [...$requerido, 'integer', Rule::exists('jugadores', 'id')],
        ]);

        $gol->update($datos);

        return response()->json($gol->fresh()->load('jugador.equipo'));
    }

    public function destroy(Gol $gol): JsonResponse
    {
        $gol->delete();

        return response()->json(null, 200);
    }
}
