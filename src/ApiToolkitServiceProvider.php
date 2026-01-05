<?php

namespace Sharey1332\ApiToolkit;

use Illuminate\Support\ServiceProvider;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Http\Request;

class ApiToolkitServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/api-toolkit.php', 'api-toolkit');

        $this->app->singleton('api-response', function () {
            return new Services\ApiResponseService();
        });
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__ . '/../config/api-toolkit.php' => config_path('api-toolkit.php'),
        ], 'api-toolkit-config');

        $this->loadRoutesFrom(__DIR__ . '/../routes/api.php');

        $this->configureRateLimiting();
    }

    protected function configureRateLimiting(): void
    {
        if (!config('api-toolkit.rate_limit.enabled', true)) {
            return;
        }

        RateLimiter::for('api-toolkit', function (Request $request) {
            return Limit::perMinute(config('api-toolkit.rate_limit.max_attempts', 60))
                ->by($request->user()?->id ?: $request->ip());
        });
    }
}
