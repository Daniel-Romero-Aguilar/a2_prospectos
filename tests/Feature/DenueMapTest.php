<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DenueMapTest extends TestCase
{
    use RefreshDatabase;

    public function test_map_uses_the_state_capital_only_for_missing_or_invalid_coordinates(): void
    {
        Storage::fake('local');
        config(['services.denue.token' => 'private-test-token']);
        $responses = Http::fakeSequence();
        for ($i = 1; $i <= 20; $i++) {
            $responses->push([[
                'Id' => $i,
                'Nombre' => "Empresa de prueba {$i}",
                'Latitud' => $i === 1 ? null : '22.14',
                'Longitud' => $i === 2 ? '0' : '-103.42',
            ]]);
        }

        $this->artisan('denue:importar')->assertSuccessful();
        Http::assertSentCount(20);
        $places = Storage::disk('local')->json('denue.json')['places'];
        $this->assertCount(20, $places);
        $this->assertSame('Aguascalientes', $places[0]['capital']);
        $this->assertSame('Mexicali', $places[1]['capital']);
        $this->assertSame(32.6245, $places[1]['latitude']);
        $this->assertNull($places[2]['capital']);
        $this->assertSame(-103.42, $places[2]['longitude']);

        $this->get('/')->assertDontSee('Empresa de prueba');
        $this->get('/dashboard')->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create())->get('/dashboard')->assertOk()
            ->assertSee('Empresa de prueba 20')
            ->assertSee('Ubicación aproximada en Mexicali')
            ->assertDontSee('private-test-token');
    }

    public function test_failed_import_preserves_the_previous_sample(): void
    {
        Storage::fake('local')->put('denue.json', 'previous');
        config(['services.denue.token' => 'private-test-token']);
        Http::fake(['*' => Http::response([], 503)]);

        $this->artisan('denue:importar')->assertFailed();
        $this->assertSame('previous', Storage::disk('local')->get('denue.json'));
    }
}
