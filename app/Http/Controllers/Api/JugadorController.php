<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Jugador;
use App\Services\CloudinaryImageService;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class JugadorController extends Controller
{
    public function __construct(private readonly CloudinaryImageService $cloudinary)
    {
    }

    public function index(): JsonResponse
    {
        return response()->json(
            Jugador::query()->with(['equipo', 'goles'])->orderBy('id')->get()
        );
    }

    public function store(Request $request): JsonResponse
    {
        $datos = $request->validate([
            'cedula' => ['required', 'string', 'max:20', 'unique:jugadores,cedula'],
            'nombre' => ['required', 'string', 'max:100'],
            'apellido' => ['required', 'string', 'max:100'],
            'fecha_nacimiento' => ['required', 'date'],
            'dorsal' => ['required', 'integer', 'min:1', 'max:99'],
            'equipo_id' => ['required', 'integer', Rule::exists('equipos', 'id')],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $imagen = $request->file('foto');
        unset($datos['foto']);

        if ($imagen) {
            $subida = $this->cloudinary->upload($imagen);
            $datos['foto'] = $subida['url'];
            $datos['foto_public_id'] = $subida['public_id'];
        }

        $jugador = Jugador::create($datos);

        return response()->json($jugador->load(['equipo', 'goles']), 201);
    }

    public function show(Jugador $jugador): JsonResponse
    {
        return response()->json($jugador->load(['equipo', 'goles']));
    }

    public function update(Request $request, Jugador $jugador): JsonResponse
    {
        $requerido = $request->isMethod('put') ? ['required'] : ['sometimes', 'required'];
        $datos = $request->validate([
            'cedula' => [
                ...$requerido,
                'string',
                'max:20',
                Rule::unique('jugadores', 'cedula')->ignore($jugador->id),
            ],
            'nombre' => [...$requerido, 'string', 'max:100'],
            'apellido' => [...$requerido, 'string', 'max:100'],
            'fecha_nacimiento' => [...$requerido, 'date'],
            'dorsal' => [...$requerido, 'integer', 'min:1', 'max:99'],
            'equipo_id' => [...$requerido, 'integer', Rule::exists('equipos', 'id')],
            'foto' => ['sometimes', 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $imagen = $request->file('foto');
        unset($datos['foto']);

        $fotoAnterior = null;
        if ($imagen) {
            $subida = $this->cloudinary->upload($imagen);
            $fotoAnterior = $jugador->foto_public_id;
            $datos['foto'] = $subida['url'];
            $datos['foto_public_id'] = $subida['public_id'];
        } elseif ($request->exists('foto') && $request->input('foto') === null) {
            $fotoAnterior = $jugador->foto_public_id;
            $datos['foto'] = null;
            $datos['foto_public_id'] = null;
        }

        $jugador->update($datos);

        if ($fotoAnterior) {
            $this->cloudinary->delete($fotoAnterior);
        }

        return response()->json($jugador->fresh()->load(['equipo', 'goles']));
    }

    public function destroyFoto(Jugador $jugador): JsonResponse
    {
        if ($jugador->foto_public_id) {
            $this->cloudinary->delete($jugador->foto_public_id);
        }

        $jugador->update([
            'foto' => null,
            'foto_public_id' => null,
        ]);

        return response()->json($jugador->fresh()->load(['equipo', 'goles']));
    }

    public function destroy(Jugador $jugador): JsonResponse
    {
        if ($jugador->goles()->exists()) {
            return response()->json([
                'message' => 'No se puede eliminar el jugador porque tiene goles asociados.',
            ], 400);
        }

        try {
            if ($jugador->foto_public_id) {
                $this->cloudinary->delete($jugador->foto_public_id);
            }

            $jugador->delete();
        } catch (QueryException) {
            return response()->json([
                'message' => 'No se puede eliminar el jugador por restricciones de integridad referencial.',
            ], 400);
        }

        return response()->json(null, 200);
    }
}
