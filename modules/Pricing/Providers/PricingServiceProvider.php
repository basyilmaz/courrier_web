<?php

declare(strict_types=1);

namespace Modules\Pricing\Providers;

use Illuminate\Support\ServiceProvider;

class PricingServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        $this->registerRoutes();
        $this->loadMigrations();
        $this->loadViews();
    }

    protected function registerRoutes(): void
    {
        if ($this->app->routesAreCached()) {
            return;
        }

        require base_path('routes/tenant_pricing.php');
        require base_path('routes/tenant_campaigns.php');
    }

    protected function loadMigrations(): void
    {
        $this->loadMigrationsFrom(
            base_path('modules/Pricing/Database/migrations')
        );
    }

    protected function loadViews(): void
    {
        $this->loadViewsFrom(
            base_path('modules/Pricing/Resources/views'),
            'pricing'
        );
    }
}
