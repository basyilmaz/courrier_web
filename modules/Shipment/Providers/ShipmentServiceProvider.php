<?php

declare(strict_types=1);

namespace Modules\Shipment\Providers;

use Illuminate\Support\ServiceProvider;

class ShipmentServiceProvider extends ServiceProvider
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

        require base_path('routes/tenant_shipments.php');
    }

    protected function loadViews(): void
    {
        $this->loadViewsFrom(
            base_path('modules/Shipment/Resources/views'),
            'shipment'
        );
    }

    protected function loadMigrations(): void
    {
        $this->loadMigrationsFrom(
            base_path('modules/Shipment/Database/migrations')
        );
    }
}
