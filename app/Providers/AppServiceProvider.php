<?php

namespace App\Providers;

use Google\Auth\Credentials\ServiceAccountCredentials;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(ServiceAccountCredentials::class, function (): ServiceAccountCredentials {
            $analytics = config('services.analytics');

            return new ServiceAccountCredentials(null, [
                'type' => 'service_account',
                'project_id' => $analytics['project_id'],
                'client_email' => $analytics['client_email'],
                'private_key' => $analytics['private_key'],
            ], null, 'https://'.parse_url($analytics['url'], PHP_URL_HOST));
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
