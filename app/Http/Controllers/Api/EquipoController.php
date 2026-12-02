<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Equipo;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EquipoController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(
            Equipo::query()->withCount('jugadores')->orderBy('id')->get()
        );
    }

    public function store(Request $request): JsonResponse
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:100', 'unique:equipos,nombre'],
        ]);

        $equipo = Equipo::create($datos);

        return response()->json($equipo, 201);
    }

    public function show(Equipo $equipo): JsonResponse
    {
        return response()->json($equipo->load('jugadores.goles'));
    }

    public function update(Request $request, Equipo $equipo): JsonResponse
    {
        $requerido = $request->isMethod('put') ? ['required'] : ['sometimes', 'required'];
        $datos = $request->validate([
            'nombre' => [
                ...$requerido,
                'string',
                'max:100',
                Rule::unique('equipos', 'nombre')->ignore($equipo->id),
            ],
        ]);

        $equipo->update($datos);

        return response()->json($equipo->fresh());
    }

    public function destroy(Equipo $equipo): JsonResponse
    {
        if ($equipo->jugadores()->exists()) {
            return response()->json([
                'message' => 'No se puede eliminar el equipo porque tiene jugadores asociados.',
            ], 400);
        }

        try {
            $equipo->delete();
        } catch (QueryException) {
            return response()->json([
                'message' => 'No se puede eliminar el equipo por restricciones de integridad referencial.',
            ], 400);
        }

        return response()->json(null, 200);
    }
}
