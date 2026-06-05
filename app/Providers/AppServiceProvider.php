<?php

namespace App\Providers;

use App\Services\OpenRouterClient;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(OpenRouterClient::class, function ($app) {
            $config = $app['config']->get('services.openrouter');

            return new OpenRouterClient(
                apiKey: $config['key'] ?? null,
                baseUrl: $config['base_url'] ?? 'https://openrouter.ai/api/v1',
                defaultModel: $config['model'] ?? 'openai/gpt-oss-120b',
                timeoutSeconds: (int) ($config['timeout'] ?? 30),
                referer: $config['referer'] ?? null,
                appTitle: $config['app_title'] ?? null,
                caBundle: $config['ca_bundle'] ?? null,
            );
        });
    }

    public function boot(): void
    {
        //
    }
}
