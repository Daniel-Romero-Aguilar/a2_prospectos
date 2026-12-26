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
    private const PAGE_SIZES = [10, 25, 50, 100];

    #[Url]
    public int $page = 1;

    #[Url(as: 'per_page')]
    public int $perPage = 10;

    #[Locked]
    public bool $ready = false;

    public function updatedPerPage(): void
    {
        $this->page = 1;
    }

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
        if (! in_array($this->perPage, self::PAGE_SIZES, true)) {
            $this->perPage = 10;
        }

        return view('livewire.company-domains', [
            'pageSizes' => self::PAGE_SIZES,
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
                        ->get($url.'/students/domains', ['page' => $page, 'per_page' => $this->perPage])
                        ->throw()->json();
                }
            }
        } catch (Throwable) {
            $domains = null;
        }

        return $domains;
    }
}
