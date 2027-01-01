<?php

namespace Tests\Feature;

use App\Livewire\DenuePanel;
use App\Livewire\ProspectCards;
use App\Models\User;
use App\ProspectosApi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use RuntimeException;
use Tests\TestCase;

class ProspectCardsTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_shows_the_prospect_list_and_hides_denue(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));

        $this->actingAs(User::factory()->create())->get(route('dashboard'))->assertOk()
            ->assertSee('Prospectos')
            ->assertSeeLivewire(ProspectCards::class)
            ->assertDontSeeLivewire(DenuePanel::class)
            ->assertDontSee('Empresas vinculadas');
    }

    public function test_cards_use_the_returned_scores_and_api_pagination(): void
    {
        $firstPage = [
            'data' => [[
                'domain' => 'primera.test',
                'company_name' => 'Primera empresa',
                'industry' => 'Manufactura',
                'total_students' => 12,
                'points_students' => 12,
                'active_students' => 0,
                'points_active_students' => 0,
                'last_email_at' => null,
                'last_progress_at' => null,
                'last_enrollment_at' => '2026-12-27T02:30:00+00:00',
                'points_last_enrollment' => 19,
                'score' => 87,
            ]],
            'has_more' => true,
            'next_offset' => 10,
        ];

        $this->mock(ProspectosApi::class, function ($mock) use ($firstPage): void {
            $mock->shouldReceive('prospects')->with(10, 0)->twice()->andReturn($firstPage);
            $mock->shouldReceive('prospects')->with(10, 10)->once()->andReturn([
                'data' => [['domain' => 'segunda.test', 'company_name' => 'Segunda empresa', 'score' => 42]],
                'has_more' => false,
                'next_offset' => null,
            ]);
        });

        Livewire::actingAs(User::factory()->create())->test(ProspectCards::class)
            ->assertSee('Cargando prospectos')
            ->call('loadProspects')
            ->assertSee('Primera empresa')
            ->assertSee('87')
            ->assertSee('12 estudiantes identificados')
            ->assertSee('+12 pts')
            ->assertSee('+0 pts')
            ->assertSee('26 dic. 2026')
            ->assertSee('Pendiente')
            ->assertSee('Página 1')
            ->call('nextPage')
            ->assertSee('Segunda empresa')
            ->assertDontSee('Primera empresa')
            ->assertSee('Página 2')
            ->assertSet('nextOffset', null)
            ->call('previousPage')
            ->assertSee('Primera empresa')
            ->assertSee('Página 1');
    }

    public function test_retry_recovers_from_an_api_failure_and_shows_an_empty_page(): void
    {
        $this->mock(ProspectosApi::class, function ($mock): void {
            $mock->shouldReceive('prospects')->with(10, 0)->once()
                ->andThrow(new RuntimeException('Private API error'));
            $mock->shouldReceive('prospects')->with(10, 0)->once()
                ->andReturn(['data' => [], 'has_more' => false, 'next_offset' => null]);
        });

        Livewire::actingAs(User::factory()->create())->test(ProspectCards::class)
            ->call('loadProspects')
            ->assertSee('Reintentar')
            ->assertDontSee('Private API error')
            ->call('loadProspects')
            ->assertSee('No hay prospectos en esta página')
            ->assertDontSee('Reintentar');
    }
}
