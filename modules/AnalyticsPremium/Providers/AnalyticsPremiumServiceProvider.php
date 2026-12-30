<?php

namespace Modules\AnalyticsPremium\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\AnalyticsPremium\Http\Middleware\TrackPremiumAnalyticsMiddleware;
use Illuminate\Support\Facades\Route;

class AnalyticsPremiumServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__ . '/../routes/web.php');

        // Attach middleware after basic analytics collection
        $router = $this->app['router'];
        $router->pushMiddlewareToGroup('web', TrackPremiumAnalyticsMiddleware::class);

        $this->loadMigrationsFrom(__DIR__ . '/../Database/Migrations');
    }
}
