<?php

namespace Tests\Feature;

use App\ProspectosApi;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use RuntimeException;
use Tests\TestCase;

class ProspectosApiTest extends TestCase
{
    private const API_URL = 'https://prospectos.test';

    private const TOKEN_URL = 'https://oauth2.googleapis.com/token';

    protected function setUp(): void
    {
        parent::setUp();

        $opensslConfig = tmpfile();
        $keyOptions = [
            'config' => stream_get_meta_data($opensslConfig)['uri'],
            'private_key_type' => OPENSSL_KEYTYPE_RSA,
            'private_key_bits' => 2048,
        ];
        $key = openssl_pkey_new($keyOptions);
        openssl_pkey_export($key, $privateKey, null, $keyOptions);
        fclose($opensslConfig);

        config([
            'services.prospectos.url' => self::API_URL,
            'services.analytics.url' => 'https://analytics.test',
            'services.analytics.project_id' => 'example-project',
            'services.analytics.client_email' => 'service@example.test',
            'services.analytics.private_key' => $privateKey,
        ]);
    }

    public function test_it_requests_a_prospectos_identity_token_and_returns_json_from_each_endpoint(): void
    {
        $root = ['status' => 'ok'];
        $record = [
            'domain' => 'eeeisa.com.mx',
            'total_transactions' => 3,
            'total_revenue_usd' => '125.50',
            'pending_revenue_transactions' => 1,
            'purchases_by_product' => [
                [
                    'product_name' => 'Curso de ejemplo',
                    'total_purchases' => 1,
                    'total_transactions' => 2,
                    'revenue_usd' => '125.50',
                    'pending_revenue_transactions' => 0,
                ],
                [
                    'product_name' => 'Otro curso',
                    'total_purchases' => 1,
                    'total_transactions' => 1,
                    'revenue_usd' => null,
                    'pending_revenue_transactions' => 1,
                ],
            ],
        ];
        $page = [
            'data' => [
                [
                    'domain' => 'example.org',
                    'total_transactions' => 0,
                    'total_revenue_usd' => null,
                    'pending_revenue_transactions' => 0,
                    'purchases_by_product' => [],
                ],
                $record,
            ],
            'has_more' => true,
            'limit' => 2,
            'next_offset' => 2,
            'offset' => 0,
        ];
        $prospect = ['data' => $record];

        Http::preventStrayRequests()->fake([
            self::TOKEN_URL => Http::response(['id_token' => 'test-id-token']),
            self::API_URL.'/' => Http::response($root),
            self::API_URL.'/prospects?limit=2&offset=0' => Http::response($page),
            self::API_URL.'/prospects/eeeisa.com.mx' => Http::response($prospect),
        ]);

        $api = app(ProspectosApi::class);

        $this->assertSame($root, $api->root());
        $this->assertSame($page, $api->prospects());
        $this->assertSame($prospect, $api->prospect('eeeisa.com.mx'));

        Http::assertSent(function (Request $request): bool {
            if ($request->url() !== self::TOKEN_URL || $request->method() !== 'POST') {
                return false;
            }

            parse_str($request->body(), $form);
            $payload = explode('.', $form['assertion'])[1];
            $claims = json_decode(base64_decode(strtr($payload, '-_', '+/')), true);

            return $claims['target_audience'] === self::API_URL
                && $claims['iss'] === 'service@example.test';
        });

        foreach (['/', '/prospects?limit=2&offset=0', '/prospects/eeeisa.com.mx'] as $path) {
            Http::assertSent(fn (Request $request): bool => $request->method() === 'GET'
                && $request->url() === self::API_URL.$path
                && $request->hasHeader('Authorization', 'Bearer test-id-token'));
        }
    }

    public function test_an_access_token_alone_does_not_authorize_a_prospectos_request(): void
    {
        Http::preventStrayRequests()->fake([
            self::TOKEN_URL => Http::response(['access_token' => 'test-access-token']),
        ]);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Google did not return an identity token for the Prospectos API.');

        try {
            app(ProspectosApi::class)->root();
        } finally {
            Http::assertSentCount(1);
        }
    }

    public function test_a_forbidden_response_exposes_only_the_status_and_a_safe_message(): void
    {
        Http::preventStrayRequests()->fake([
            self::TOKEN_URL => Http::response(['id_token' => 'test-id-token']),
            self::API_URL.'/' => Http::response(['detail' => 'private response'], 403),
        ]);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionCode(403);
        $this->expectExceptionMessageMatches('/^The Prospectos API returned an unsuccessful response\.$/');

        app(ProspectosApi::class)->root();
    }
}
