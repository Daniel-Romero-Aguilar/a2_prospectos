<?php

namespace Tests\Feature;

use App\Livewire\DenuePanel;
use App\Livewire\ProspectCards;
use App\Models\User;
use App\ProspectosApi;
use Dom\Element;
use Dom\HTMLDocument;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Blade;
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

    public function test_the_card_shows_revenue_points_totals_and_a_collapsed_product_breakdown(): void
    {
        $prospect = [
            'domain' => 'primera.test',
            'score' => 87,
            'points_revenue' => 17,
            'total_revenue_usd' => '0.00',
            'total_transactions' => 3,
            'pending_revenue_transactions' => 1,
            'purchases_by_product' => [
                [
                    'product_name' => 'Curso de datos',
                    'total_purchases' => 2,
                    'total_transactions' => 2,
                    'revenue_usd' => '0.00',
                    'pending_revenue_transactions' => 0,
                ],
                [
                    'product_name' => 'Curso de diseño',
                    'total_purchases' => 1,
                    'total_transactions' => 1,
                    'revenue_usd' => null,
                    'pending_revenue_transactions' => 1,
                ],
            ],
        ];

        $html = Blade::render('<x-prospect-card :prospect="$prospect" />', compact('prospect'));
        $document = HTMLDocument::createFromString($html, LIBXML_NOERROR, 'UTF-8');
        $breakdown = $document->querySelector('details details');
        $this->assertNotNull($breakdown);

        $products = $breakdown->querySelectorAll('li');
        $productText = static fn (Element $product): string => preg_replace('/\s+/u', ' ', trim($product->textContent));

        $this->assertStringContainsString('0.00 USD · 3 transacciones · 1 con ingreso pendiente', $document->body->textContent);
        $this->assertStringContainsString('+17 pts', $document->body->textContent);
        $this->assertFalse($breakdown->hasAttribute('open'));
        $this->assertCount(2, $products);
        $this->assertSame('Curso de datos 0.00 USD 2 compras · 2 transacciones · 0 con ingresos pendientes', $productText($products->item(0)));
        $this->assertSame('Curso de diseño Sin datos 1 compra · 1 transacción · 1 con ingreso pendiente', $productText($products->item(1)));
    }

    public function test_each_researched_value_links_to_its_own_source(): void
    {
        $prospect = [
            'domain' => 'primera.test',
            'score' => 87,
            'company_name' => 'Primera empresa',
            'name_url' => 'https://fuentes.test/nombre',
            'industry' => 'Manufactura',
            'industry_url' => 'https://fuentes.test/industria',
            'description' => 'Fabricante de envases.',
            'description_url' => 'https://fuentes.test/descripcion',
            'email' => 'contacto@primera.test',
            'email_url' => 'https://fuentes.test/correo',
            'contact_name' => 'Laura Medina',
            'contact_name_url' => 'https://fuentes.test/persona',
            'contact_role' => 'Compras',
            'contact_role_url' => 'https://fuentes.test/cargo',
            'website' => 'https://primera.test',
            'website_url' => 'https://fuentes.test/sitio',
            'phone' => '998 123 4567',
            'phone_url' => 'https://fuentes.test/telefono',
        ];

        $html = Blade::render('<x-prospect-card :prospect="$prospect" />', compact('prospect'));
        $document = HTMLDocument::createFromString($html, LIBXML_NOERROR, 'UTF-8');
        $links = [];
        foreach ($document->getElementsByTagName('a') as $link) {
            $links[trim($link->textContent)] = $link->getAttribute('href');
        }

        $this->assertSame([
            'Primera empresa' => 'https://fuentes.test/nombre',
            'contacto@primera.test' => 'https://fuentes.test/correo',
            'Manufactura' => 'https://fuentes.test/industria',
            'Fabricante de envases.' => 'https://fuentes.test/descripcion',
            'Laura Medina' => 'https://fuentes.test/persona',
            'Compras' => 'https://fuentes.test/cargo',
            'https://primera.test' => 'https://fuentes.test/sitio',
            '998 123 4567' => 'https://fuentes.test/telefono',
        ], $links);
    }

    public function test_missing_or_non_web_sources_leave_the_value_visible_without_a_source_link(): void
    {
        $prospect = [
            'domain' => 'primera.test',
            'score' => 87,
            'company_name' => 'Primera empresa',
            'contact_name' => 'Laura Medina',
            'contact_name_url' => null,
            'contact_role' => 'Compras',
            'contact_role_url' => 'ftp://fuentes.test/cargo',
            'website' => 'https://primera.test',
            'website_url' => null,
        ];

        $html = Blade::render('<x-prospect-card :prospect="$prospect" />', compact('prospect'));
        $document = HTMLDocument::createFromString($html, LIBXML_NOERROR, 'UTF-8');
        $links = $document->getElementsByTagName('a');

        $this->assertStringContainsString('Laura Medina', $document->body->textContent);
        $this->assertStringContainsString('Compras', $document->body->textContent);
        $this->assertCount(1, $links);
        $this->assertSame('https://primera.test', $links->item(0)->getAttribute('href'));
    }
}
