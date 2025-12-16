<?php

declare(strict_types=1);

namespace Modules\Courier\Providers;

use Illuminate\Support\ServiceProvider;

class CourierServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        $this->registerRoutes();
        $this->loadViews();
        $this->loadMigrations();
    }

    protected function registerRoutes(): void
    {
        if ($this->app->routesAreCached()) {
            return;
        }

        require base_path('routes/master_couriers.php');
        require base_path('routes/tenant_couriers.php');
        require base_path('routes/api_couriers.php');
    }

    protected function loadViews(): void
    {
        $this->loadViewsFrom(
            base_path('modules/Courier/Resources/views'),
            'courier'
        );
    }

    protected function loadMigrations(): void
    {
        $this->loadMigrationsFrom(
            base_path('modules/Courier/Database/migrations')
        );
    }
}
