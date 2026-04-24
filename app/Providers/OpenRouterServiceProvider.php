<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use OpenAI;
use OpenAI\Client;

class OpenRouterServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(Client::class, function () {
            return OpenAI::factory()
                ->withApiKey(config('services.openrouter.api_key'))
                ->withBaseUri('https://openrouter.ai/api/v1')
                ->make();
        });
    }
}
