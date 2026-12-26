<?php

namespace App\Http\Controllers;

use Google\Auth\Credentials\ServiceAccountCredentials;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;
use Throwable;

class CompanyController extends Controller
{
    public function __invoke(Request $request): View
    {
        $page = max(1, $request->integer('page', 1));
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

        return view('dashboard', ['showCompanies' => true, 'domains' => $domains, 'page' => $page]);
    }
}
