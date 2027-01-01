<?php

namespace App;

use Exception;
use Google\Auth\Credentials\ServiceAccountCredentials;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use RuntimeException;

class ProspectosApi
{
    public function root(): array
    {
        return $this->get('/');
    }

    public function prospects(int $limit = 2, int $offset = 0): array
    {
        return $this->get('/prospects', ['limit' => $limit, 'offset' => $offset]);
    }

    public function prospect(string $domain): array
    {
        return $this->get('/prospects/'.rawurlencode($domain));
    }

    /** @param array{limit?: int, offset?: int} $query */
    private function get(string $path, array $query = []): array
    {
        $url = config('services.prospectos.url');

        if (! is_string($url) || ! preg_match('~^https://[a-z0-9.-]+(?::[0-9]+)?$~iD', $url)) {
            throw new RuntimeException('Configure A2_PROSPECTOS_API_URL with the HTTPS service URL.');
        }

        $token = $this->identityToken($url);

        try {
            $response = $this->http()->withToken($token)->acceptJson()->get($url.$path, $query);
        } catch (ConnectionException) {
            throw new RuntimeException('Could not connect to the Prospectos API.');
        }

        if (! $response->successful()) {
            throw new RuntimeException('The Prospectos API returned an unsuccessful response.', $response->status());
        }

        $data = $response->json();

        if (! is_array($data)) {
            throw new RuntimeException('The Prospectos API did not return a JSON object or array.');
        }

        return $data;
    }

    private function identityToken(string $audience): string
    {
        $analytics = config('services.analytics');

        try {
            $credentials = new ServiceAccountCredentials(null, [
                'type' => 'service_account',
                'project_id' => $analytics['project_id'],
                'client_email' => $analytics['client_email'],
                'private_key' => $analytics['private_key'],
            ], null, $audience);

            $token = $credentials->fetchAuthToken(function (RequestInterface $request): ResponseInterface {
                return $this->http()->send($request->getMethod(), (string) $request->getUri(), [
                    'headers' => $request->getHeaders(),
                    'body' => (string) $request->getBody(),
                ])->toPsrResponse();
            })['id_token'] ?? null;
        } catch (Exception) {
            throw new RuntimeException('Could not obtain a Google identity token for the Prospectos API.');
        }

        if (! is_string($token) || $token === '') {
            throw new RuntimeException('Google did not return an identity token for the Prospectos API.');
        }

        return $token;
    }

    private function http(): PendingRequest
    {
        return Http::withoutRedirecting()->connectTimeout(5)->timeout(20);
    }
}
