<?php

namespace App\Livewire;

use Google\Auth\Credentials\ServiceAccountCredentials;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Url;
use Livewire\Component;
use Throwable;

class CompanyDomains extends Component
{
    #[Url]
    public int $page = 1;

    #[Locked]
    public bool $ready = false;

    public function loadDomains(): void
    {
        $this->ready = true;
    }

    public function changePage(int $page): void
    {
        $this->page = max(1, $page);
    }

    public function render(): View
    {
        return view('livewire.company-domains', [
            'domains' => $this->ready ? $this->fetchDomains() : null,
        ]);
    }

    private function fetchDomains(): ?array
    {
        $page = max(1, $this->page);
        $url = config('services.analytics.url');
        $domains = null;

        try {
            if (parse_url($url, PHP_URL_SCHEME) === 'https') {
                $token = app(ServiceAccountCredentials::class)->fetchAuthToken()['id_token'] ?? null;

                if ($token) {
                    $domains = Http::withToken($token)->acceptJson()->withoutRedirecting()->timeout(20)
                        ->get($url.'/students/domains', ['page' => $page, 'per_page' => 10])
                        ->throw()->json();
                }
            }
        } catch (Throwable) {
            $domains = null;
        }

        return $domains;
    }
}
