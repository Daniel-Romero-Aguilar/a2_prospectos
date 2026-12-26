<?php

namespace Tests\Feature;

use App\Livewire\CompanyDomains;
use App\Models\User;
use Google\Auth\Credentials\ServiceAccountCredentials;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Tests\TestCase;

class CompanyDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_access_company_domains(): void
    {
        $this->get('/dashboard/empresas')->assertRedirect(route('login'));
    }

    public function test_company_table_requests_the_selected_page_with_a_server_side_token(): void
    {
        config(['services.analytics.url' => 'https://analytics.test']);
        $this->mock(ServiceAccountCredentials::class)->shouldReceive('fetchAuthToken')->twice()
            ->andReturn(['id_token' => 'test-id-token']);
        Http::fake(['analytics.test/*' => Http::response([
            'data' => [['domain' => 'example.org', 'students' => 1234]],
            'meta' => ['total' => 11, 'last_page' => 2, 'has_more' => false],
        ])]);

        $this->actingAs(User::factory()->create())->get('/dashboard/empresas')
            ->assertOk()->assertSeeLivewire(CompanyDomains::class)->assertSee('Cargando empresas');
        Http::assertNothingSent();

        Livewire::test(CompanyDomains::class)->call('loadDomains')->call('changePage', 2)
            ->assertSee('example.org')->assertSee('1,234')
            ->assertSee('Página 2 de 2')->assertSee('Anterior')->assertDontSee('Siguiente')
            ->assertDontSee('test-id-token');

        Http::assertSent(fn (Request $request): bool => $request->hasHeader('Authorization', 'Bearer test-id-token')
            && $request->url() === 'https://analytics.test/students/domains?page=2&per_page=10');
    }

    public function test_changing_page_size_restarts_pagination_and_only_allows_supported_sizes(): void
    {
        config(['services.analytics.url' => 'https://analytics.test']);
        $this->mock(ServiceAccountCredentials::class)->shouldReceive('fetchAuthToken')
            ->andReturn(['id_token' => 'test-id-token']);
        Http::fake(['analytics.test/*' => Http::response([
            'data' => [],
            'meta' => ['total' => 120, 'last_page' => 3, 'has_more' => true],
        ])]);

        Livewire::actingAs(User::factory()->create())->withQueryParams(['page' => 2, 'per_page' => 25])
            ->test(CompanyDomains::class)->call('loadDomains')->assertSee('Filas por página')
            ->set('perPage', 50)->assertSet('page', 1)
            ->call('changePage', 2)->assertSet('perPage', 50)
            ->set('perPage', 999)->assertSet('perPage', 10);

        $this->assertSame([
            'page=2&per_page=25',
            'page=1&per_page=50',
            'page=2&per_page=50',
            'page=1&per_page=10',
        ], Http::recorded()->map(fn (array $pair): string => parse_url($pair[0]->url(), PHP_URL_QUERY))->all());
    }

    public function test_cloud_failure_offers_a_retry_without_disclosing_the_response(): void
    {
        config(['services.analytics.url' => 'https://analytics.test']);
        $this->mock(ServiceAccountCredentials::class)->shouldReceive('fetchAuthToken')->once()
            ->andReturn(['id_token' => 'test-id-token']);
        Http::fake(['*' => Http::response('private error', 503)]);

        Livewire::actingAs(User::factory()->create())->test(CompanyDomains::class)
            ->call('loadDomains')->assertSee('Reintentar')->assertDontSee('private error');
        Http::assertSentCount(1);
    }

    public function test_missing_token_prevents_the_api_request(): void
    {
        config(['services.analytics.url' => 'https://analytics.test']);
        $this->mock(ServiceAccountCredentials::class)->shouldReceive('fetchAuthToken')->once()->andReturn([]);
        Http::fake();

        Livewire::actingAs(User::factory()->create())->test(CompanyDomains::class)
            ->call('loadDomains')->assertSee('Reintentar');
        Http::assertNothingSent();
    }
}
