<?php

namespace Tests\Feature;

use App\Console\Commands\ImportDenue;
use App\Livewire\DenuePanel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Tests\TestCase;

class DenueMapTest extends TestCase
{
    use RefreshDatabase;

    public function test_map_uses_the_state_capital_only_for_missing_or_invalid_coordinates(): void
    {
        $this->travelTo(now()->setDate(2026, 11, 30));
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

        Livewire::actingAs(User::factory()->create())->test(DenuePanel::class)
            ->assertSee('Consultando el DENUE')->call('refreshMap')
            ->assertSee('Empresa de prueba 20')
            ->assertSee('Ubicación aproximada en Mexicali')
            ->assertDontSee('private-test-token');
        $this->artisan('denue:importar --if-due')->assertSuccessful();
        Http::assertSentCount(20);
        $places = ImportDenue::snapshot()['places'];
        $this->assertCount(20, $places);
        $this->assertSame('Aguascalientes', $places[0]['capital']);
        $this->assertSame('Mexicali', $places[1]['capital']);
        $this->assertSame(32.6245, $places[1]['latitude']);
        $this->assertNull($places[2]['capital']);
        $this->assertSame(-103.42, $places[2]['longitude']);

        $this->assertFalse(ImportDenue::isDue());
        $this->travel(1)->day();
        $this->assertTrue(ImportDenue::isDue());
        auth()->logout();
        $this->get('/')->assertDontSee('Empresa de prueba');
        $this->get('/dashboard')->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create())->get('/dashboard')->assertOk()
            ->assertDontSee('Empresa de prueba 20')
            ->assertDontSee('private-test-token');
    }

    public function test_another_visitor_waits_for_the_active_import_without_downloading_again(): void
    {
        Http::fake();
        Cache::store('database')->lock('denue.import', 120)->get(function (): void {
            Livewire::actingAs(User::factory()->create())->test(DenuePanel::class)
                ->call('refreshMap')->assertSee('Consultando el DENUE');
        });
        Http::assertNothingSent();
    }

    public function test_failed_import_preserves_the_previous_sample(): void
    {
        Cache::store('database')->forever('denue.snapshot', ['period' => 'previous']);
        config(['services.denue.token' => 'private-test-token']);
        Http::fake(['*' => Http::response([], 503)]);

        $this->artisan('denue:importar')->assertFailed();
        $this->assertSame('previous', ImportDenue::snapshot()['period']);
    }
}
