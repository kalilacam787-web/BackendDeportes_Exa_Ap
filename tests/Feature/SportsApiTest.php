<?php

namespace Tests\Feature;

use App\Models\Equipo;
use App\Services\CloudinaryImageService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class SportsApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_teams_players_and_goals_are_persisted_with_their_relationships(): void
    {
        $team = $this->postJson('/api/equipos', [
            'nombre' => 'Cóndores FC',
        ])->assertCreated()->json();

        $player = $this->postJson('/api/jugadores', [
            'cedula' => 'PLAYER-1001',
            'nombre' => 'Mateo',
            'apellido' => 'Rojas',
            'fecha_nacimiento' => '1998-04-12',
            'dorsal' => 9,
            'equipo_id' => $team['id'],
        ])->assertCreated()
            ->assertJsonPath('equipo.id', $team['id'])
            ->json();

        $goal = $this->postJson('/api/goles', [
            'minuto' => 35,
            'fecha' => '2026-11-15',
            'id_jugador' => $player['id'],
        ])->assertCreated()
            ->assertJsonPath('jugador.id', $player['id'])
            ->json();

        $this->getJson('/api/equipos')
            ->assertOk()
            ->assertJsonPath('0.jugadores_count', 1);
        $this->getJson('/api/jugadores')
            ->assertOk()
            ->assertJsonPath('0.goles.0.id', $goal['id']);
        $this->getJson('/api/goles')
            ->assertOk()
            ->assertJsonPath('0.jugador.equipo.id', $team['id']);

        $this->putJson("/api/jugadores/{$player['id']}", [
            'cedula' => 'PLAYER-1001',
            'nombre' => 'Mateo',
            'apellido' => 'Rojas',
            'fecha_nacimiento' => '1998-04-12',
            'dorsal' => 10,
            'equipo_id' => $team['id'],
        ])->assertOk()->assertJsonPath('dorsal', 10);

        $this->assertDatabaseHas('jugadores', [
            'id' => $player['id'],
            'dorsal' => 10,
            'equipo_id' => $team['id'],
        ]);
    }

    public function test_player_photo_can_be_uploaded_replaced_and_removed_from_database(): void
    {
        $team = Equipo::create(['nombre' => 'Atlético Central']);
        $cloudinary = $this->mock(CloudinaryImageService::class);
        $cloudinary->shouldReceive('upload')->twice()->andReturn(
            ['url' => 'https://res.cloudinary.com/demo/image/upload/player-1.png', 'public_id' => 'jugadores/player-1'],
            ['url' => 'https://res.cloudinary.com/demo/image/upload/player-2.png', 'public_id' => 'jugadores/player-2']
        );
        $cloudinary->shouldReceive('delete')->once()->with('jugadores/player-1');
        $cloudinary->shouldReceive('delete')->once()->with('jugadores/player-2');

        $playerData = [
            'cedula' => 'PLAYER-2001',
            'nombre' => 'Lucía',
            'apellido' => 'Gómez',
            'fecha_nacimiento' => '2000-07-14',
            'dorsal' => 8,
            'equipo_id' => $team->id,
        ];

        $player = $this->post('/api/jugadores', [
            ...$playerData,
            'foto' => $this->pngUpload('primera.png'),
        ], ['Accept' => 'application/json'])
            ->assertCreated()
            ->assertJsonPath('foto_public_id', 'jugadores/player-1')
            ->json();

        $this->assertDatabaseHas('jugadores', [
            'id' => $player['id'],
            'foto' => 'https://res.cloudinary.com/demo/image/upload/player-1.png',
            'foto_public_id' => 'jugadores/player-1',
        ]);

        $this->post("/api/jugadores/{$player['id']}", [
            ...$playerData,
            '_method' => 'PUT',
            'foto' => $this->pngUpload('segunda.png'),
        ], ['Accept' => 'application/json'])
            ->assertOk()
            ->assertJsonPath('foto_public_id', 'jugadores/player-2');

        $this->deleteJson("/api/jugadores/{$player['id']}/foto")
            ->assertOk()
            ->assertJsonPath('foto', null)
            ->assertJsonPath('foto_public_id', null);

        $this->assertDatabaseHas('jugadores', [
            'id' => $player['id'],
            'foto' => null,
            'foto_public_id' => null,
        ]);
    }

    public function test_api_rejects_players_with_missing_teams_or_invalid_photos(): void
    {
        $this->postJson('/api/jugadores', [
            'cedula' => 'PLAYER-3001',
            'nombre' => 'Nicolás',
            'apellido' => 'Ruiz',
            'fecha_nacimiento' => '1998-12-02',
            'dorsal' => 4,
            'equipo_id' => 999,
        ])->assertUnprocessable()->assertJsonValidationErrors('equipo_id');

        $team = Equipo::create(['nombre' => 'Tigres del Norte']);
        $this->post('/api/jugadores', [
            'cedula' => 'PLAYER-3002',
            'nombre' => 'Camila',
            'apellido' => 'Díaz',
            'fecha_nacimiento' => '2002-03-27',
            'dorsal' => 13,
            'equipo_id' => $team->id,
            'foto' => 'esto-no-es-una-imagen',
        ], ['Accept' => 'application/json'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('foto');
    }

    public function test_photo_upload_explains_when_cloudinary_credentials_are_missing(): void
    {
        config([
            'services.cloudinary.cloud_name' => null,
            'services.cloudinary.api_key' => null,
            'services.cloudinary.api_secret' => null,
        ]);
        $team = Equipo::create(['nombre' => 'Atlético Central']);

        $this->post('/api/jugadores', [
            'cedula' => 'PLAYER-4001',
            'nombre' => 'Camila',
            'apellido' => 'Díaz',
            'fecha_nacimiento' => '2002-03-27',
            'dorsal' => 13,
            'equipo_id' => $team->id,
            'foto' => $this->pngUpload('player.png'),
        ], ['Accept' => 'application/json'])
            ->assertStatus(503)
            ->assertJsonPath(
                'message',
                'El servicio de imágenes no está configurado. Completa CLOUDINARY_CLOUD_NAME, CLOUDINARY_API_KEY y CLOUDINARY_API_SECRET en el .env del backend.'
            );
    }

    public function test_cloudinary_upload_and_delete_use_signed_sports_folder_requests(): void
    {
        config([
            'services.cloudinary.cloud_name' => 'demo',
            'services.cloudinary.api_key' => 'test-key',
            'services.cloudinary.api_secret' => 'test-secret',
            'services.cloudinary.folder' => 'gestion-deportiva/jugadores',
        ]);
        Http::fakeSequence()
            ->push([
                'secure_url' => 'https://res.cloudinary.com/demo/image/upload/player.png',
                'public_id' => 'gestion-deportiva/jugadores/player',
            ])
            ->push(['result' => 'ok']);

        $cloudinary = app(CloudinaryImageService::class);
        $cloudinary->upload($this->pngUpload('player.png'));
        $cloudinary->delete('gestion-deportiva/jugadores/player');

        Http::assertSent(function ($request): bool {
            $data = collect($request->data())->pluck('contents', 'name')->all();

            return $request->url() === 'https://api.cloudinary.com/v1_1/demo/image/upload'
                && ($data['folder'] ?? null) === 'gestion-deportiva/jugadores'
                && ($data['api_key'] ?? null) === 'test-key'
                && isset($data['timestamp'])
                && ($data['signature'] ?? null) === sha1(
                    'folder=gestion-deportiva/jugadores&timestamp='.$data['timestamp'].'test-secret'
                );
        });
        Http::assertSent(function ($request): bool {
            $data = collect($request->data())->pluck('contents', 'name')->all();

            return $request->url() === 'https://api.cloudinary.com/v1_1/demo/image/destroy'
                && ($data['public_id'] ?? null) === 'gestion-deportiva/jugadores/player'
                && ($data['signature'] ?? null) === sha1(
                    'public_id=gestion-deportiva/jugadores/player&timestamp='.$data['timestamp'].'test-secret'
                );
        });
        Http::assertSentCount(2);
    }

    private function pngUpload(string $name): UploadedFile
    {
        return UploadedFile::fake()->createWithContent(
            $name,
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=')
        );
    }
}
